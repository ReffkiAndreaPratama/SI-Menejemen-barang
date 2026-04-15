<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\RiwayatMutasi;
use App\Helpers\ActivityLogger;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::orderBy('id', 'desc')->get();
        $users = \App\Models\User::all();
        return view('assets.index', compact('assets', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'ruangan' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_perolehan' => 'required|date',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        do {
            $count = Asset::count() + 1;
            $kode_barang = 'AST-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        } while (Asset::where('kode_barang', $kode_barang)->exists());

        $data = $validated;
        $data['kode_barang'] = $kode_barang;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $nama_foto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('foto_aset'), $nama_foto);
            $data['foto'] = $nama_foto;
        }

        $newAsset = Asset::create($data);
        
        $newAsset->total_masuk = $data['jumlah'];
        $newAsset->save();

        if (auth()->check()) {
            RiwayatMutasi::create([
                'asset_id' => $newAsset->id,
                'user_id' => auth()->id(),
                'aksi' => 'Dibuat',
                'keterangan' => 'Barang baru ditambahkan ke sistem.',
            ]);
            
            ActivityLogger::logAsset('Create', 'Menambahkan aset baru: ' . $newAsset->nama_barang . ' (' . $kode_barang . ')', $newAsset);
        }

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil ditambahkan. Kode: ' . $data['kode_barang']);
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => 'required|unique:assets,kode_barang,' . $asset->id,
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'ruangan' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_perolehan' => 'required|date',
            'keterangan' => 'nullable|string',
            'status' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $validated;

        if ($request->hasFile('foto')) {
            if ($asset->foto && file_exists(public_path('foto_aset/' . $asset->foto))) {
                unlink(public_path('foto_aset/' . $asset->foto));
            }
            $foto = $request->file('foto');
            $nama_foto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('foto_aset'), $nama_foto);
            $data['foto'] = $nama_foto;
        }

        $oldRuangan = $asset->ruangan;
        $asset->update($data);

        if (auth()->check()) {
            if ($oldRuangan !== $asset->ruangan) {
                RiwayatMutasi::create([
                    'asset_id' => $asset->id,
                    'user_id' => auth()->id(),
                    'aksi' => 'Dipindah Ruangan',
                    'keterangan' => 'Dipindahkan dari ruangan ' . $oldRuangan . ' ke ' . $asset->ruangan,
                ]);
            } else {
                RiwayatMutasi::create([
                    'asset_id' => $asset->id,
                    'user_id' => auth()->id(),
                    'aksi' => 'Diedit',
                    'keterangan' => 'Detail barang diperbarui',
                ]);
            }
            
            ActivityLogger::logAsset('Update', 'Mengupdate aset: ' . $asset->nama_barang . ' (' . $asset->kode_barang . ')', $asset);
        }

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        
        $assetName = $asset->nama_barang;
        $kodeBarang = $asset->kode_barang;
        
        $asset->delete();

        if (auth()->check()) {
            RiwayatMutasi::create([
                'asset_id' => $asset->id,
                'user_id' => auth()->id(),
                'aksi' => 'Dihapus',
                'keterangan' => 'Barang dihapus dari daftar aktif (Soft Delete)',
            ]);
            
            ActivityLogger::logAsset('Delete', 'Menghapus aset: ' . $assetName . ' (' . $kodeBarang . ')', $asset);
        }

        return redirect()->route('assets.index')->with('success', 'Data aset berhasil dihapus.');
    }

    public function detail($id)
    {
        $asset = Asset::with(['riwayatMutasi.user'])->findOrFail($id);
        return view('assets.detail', compact('asset'));
    }
}

