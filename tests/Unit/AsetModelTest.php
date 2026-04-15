<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Aset;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Kondisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AsetModelTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $kategori;
    protected $ruangan;
    protected $kondisi;
    protected $barang;

    public function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->kategori = Kategori::create(['nama_kategori' => 'Test Category', 'keterangan' => 'Test']);
        $this->ruangan = Ruangan::create(['nama_ruangan' => 'Test Room']);
        $this->kondisi = Kondisi::create(['nama_kondisi' => 'Baik']);
        $this->barang = Barang::create([
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Test Item',
            'kategori_id' => $this->kategori->id,
            'min_stock' => 5,
            'max_stock' => 100
        ]);
    }

    /**
     * Test creating an aset
     */
    public function test_can_create_aset(): void
    {
        $aset = Aset::create([
            'kode_aset' => 'AST001',
            'barang_id' => $this->barang->id,
            'ruangan_id' => $this->ruangan->id,
            'kondisi_id' => $this->kondisi->id,
            'jumlah' => 5,
            'status' => 'active'
        ]);

        $this->assertIsNotNull($aset->id);
        $this->assertEquals('AST001', $aset->kode_aset);
        $this->assertEquals('active', $aset->status);
    }

    /**
     * Test aset relationships
     */
    public function test_aset_has_relationships(): void
    {
        $aset = Aset::create([
            'kode_aset' => 'AST002',
            'barang_id' => $this->barang->id,
            'ruangan_id' => $this->ruangan->id,
            'kondisi_id' => $this->kondisi->id,
            'jumlah' => 3,
            'status' => 'active'
        ]);

        $this->assertNotNull($aset->barang);
        $this->assertNotNull($aset->ruangan);
        $this->assertNotNull($aset->kondisi);
        $this->assertEquals('Test Item', $aset->barang->nama_barang);
    }

    /**
     * Test updating aset
     */
    public function test_can_update_aset(): void
    {
        $aset = Aset::create([
            'kode_aset' => 'AST003',
            'barang_id' => $this->barang->id,
            'ruangan_id' => $this->ruangan->id,
            'kondisi_id' => $this->kondisi->id,
            'jumlah' => 2,
            'status' => 'active'
        ]);

        $aset->update(['jumlah' => 5, 'status' => 'maintenance']);

        $this->assertEquals(5, $aset->jumlah);
        $this->assertEquals('maintenance', $aset->status);
    }

    /**
     * Test deleting an aset
     */
    public function test_can_delete_aset(): void
    {
        $aset = Aset::create([
            'kode_aset' => 'AST004',
            'barang_id' => $this->barang->id,
            'ruangan_id' => $this->ruangan->id,
            'kondisi_id' => $this->kondisi->id,
            'jumlah' => 1,
            'status' => 'active'
        ]);

        $id = $aset->id;
        $aset->delete();

        $this->assertNull(Aset::find($id));
    }

    /**
     * Test validation: kode_aset is required
     */
    public function test_kode_aset_is_required(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Aset::create([
            'barang_id' => $this->barang->id,
            'ruangan_id' => $this->ruangan->id,
            'kondisi_id' => $this->kondisi->id,
            'jumlah' => 1,
            'status' => 'active'
        ]);
    }
}
