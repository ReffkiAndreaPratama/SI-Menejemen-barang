<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Aset;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use App\Models\Kondisi;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $kategori;
    protected $ruangan;
    protected $kondisi;
    protected $barang;

    public function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->kategori = Kategori::create(['nama_kategori' => 'Test', 'keterangan' => 'Test']);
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
     * Test can access audit trail page
     */
    public function test_admin_can_access_audit_trail(): void
    {
        $response = $this->actingAs($this->admin)->get('/audit-trail');
        $response->assertStatus(200);
        $response->assertViewIs('audit-trail.index');
    }

    /**
     * Test creating activity log entry
     */
    public function test_can_create_activity_log(): void
    {
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => ['kode_aset' => 'AST001'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0'
        ]);

        $this->assertIsNotNull($log->id);
        $this->assertEquals('created', $log->action);
        $this->assertEquals('Aset', $log->model);
    }

    /**
     * Test activity log filtering by action
     */
    public function test_can_filter_by_action(): void
    {
        ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => [],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla'
        ]);

        ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'updated',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => [],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla'
        ]);

        $created = ActivityLog::where('action', 'created')->count();
        $updated = ActivityLog::where('action', 'updated')->count();

        $this->assertEquals(1, $created);
        $this->assertEquals(1, $updated);
    }

    /**
     * Test activity log stores user information
     */
    public function test_activity_log_stores_user_info(): void
    {
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => [],
            'ip_address' => '192.168.1.1',
            'user_agent' => 'Chrome'
        ]);

        $this->assertEquals($this->admin->id, $log->user_id);
        $this->assertEquals('192.168.1.1', $log->ip_address);
        $this->assertEquals('Chrome', $log->user_agent);
    }

    /**
     * Test recent() scope
     */
    public function test_recent_scope_returns_recent_logs(): void
    {
        $oldLog = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'created',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => [],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla',
            'created_at' => now()->subDays(10)
        ]);

        $newLog = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'updated',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => [],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla',
            'created_at' => now()
        ]);

        $recent = ActivityLog::recent()->first();
        
        $this->assertEquals($newLog->id, $recent->id);
    }

    /**
     * Test can view audit trail detail
     */
    public function test_can_view_audit_detail(): void
    {
        $log = ActivityLog::create([
            'user_id' => $this->admin->id,
            'action' => 'updated',
            'model' => 'Aset',
            'model_id' => 1,
            'changes' => ['status' => ['old' => 'active', 'new' => 'maintenance']],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla'
        ]);

        $response = $this->actingAs($this->admin)->get("/audit-trail/{$log->id}");
        $response->assertStatus(200);
        $response->assertViewIs('audit-trail.detail');
    }
}
