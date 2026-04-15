<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Metrics
        $totalAset = Asset::count();
        $asetBaik = Asset::where('kondisi', 'Baik')->count();
        $asetRusak = Asset::where('kondisi', '!=', 'Baik')->count();
        $totalRuangan = Asset::distinct('ruangan')->count('ruangan');

        // 2. Data for Charts
        // Kondisi Distribution (Pie Chart)
        $kondisiDistribusi = Asset::select('kondisi', DB::raw('count(*) as total'))
            ->groupBy('kondisi')
            ->get();
            
        // Kategori Distribution (Bar Chart)
        $kategoriDistribusi = Asset::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // 3. Recent Additions (List/Table)
        $recentAssets = Asset::orderBy('id', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalAset', 
            'asetBaik', 
            'asetRusak', 
            'totalRuangan',
            'kondisiDistribusi',
            'kategoriDistribusi',
            'recentAssets'
        ));
    }
}
