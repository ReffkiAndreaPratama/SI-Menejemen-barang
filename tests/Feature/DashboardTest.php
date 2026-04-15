<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Aset;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $staff;

    public function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
    }

    /**
     * Test authenticated user can access dashboard
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    /**
     * Test unauthenticated user cannot access dashboard
     */
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test dashboard has required statistics
     */
    public function test_dashboard_displays_statistics(): void
    {
        // Create test data
        $kategori = Kategori::create(['nama_kategori' => 'Test', 'keterangan' => 'Test']);
        $ruangan = Ruangan::create(['nama_ruangan' => 'Test Room']);
        $kondisi = Kondisi::create(['nama_kondisi' => 'Baik']);
        $barang = Barang::create([
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Test Item',
            'kategori_id' => $kategori->id,
            'min_stock' => 5,
            'max_stock' => 100
        ]);
        
        Aset::create([
            'kode_aset' => 'AST001',
            'barang_id' => $barang->id,
            'ruangan_id' => $ruangan->id,
            'kondisi_id' => $kondisi->id,
            'jumlah' => 5,
            'status' => 'active'
        ]);

        $response = $this->actingAs($this->admin)->get('/dashboard');
        
        // Check if response contains statistics data
        $response->assertViewHas('totalAset');
        $response->assertViewHas('totalBarang');
        $response->assertViewHas('statusBreakdown');
    }

    /**
     * Test staff role can access dashboard
     */
    public function test_staff_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->staff)->get('/dashboard');
        $response->assertStatus(200);
    }
}
