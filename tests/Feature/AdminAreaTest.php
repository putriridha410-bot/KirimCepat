<?php

namespace Tests\Feature;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\InitialKirimCepatSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $customer;

    protected Courier $courier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(InitialKirimCepatSeeder::class);

        $this->admin = User::where('role', 'admin')->first();
        $this->customer = User::where('role', 'user')->first();
        $this->courier = Courier::where('status', 'Tersedia')->first();
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Semua pengiriman, dalam kendali.');
        $response->assertSee('Pengiriman hari ini');
    }

    public function test_admin_can_access_shipments_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/shipments');
        $response->assertStatus(200);
        $response->assertSee('Semua pengiriman');
        $response->assertSee('Ekspor CSV');
    }

    public function test_admin_can_access_reports_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports');
        $response->assertStatus(200);
        $response->assertSee('Laporan pengiriman');
        $response->assertSee('Pengiriman terus bergerak');
    }

    public function test_admin_can_access_couriers_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/couriers');
        $response->assertStatus(200);
        $response->assertSee('Manajemen kurir');
        $response->assertSee('Daftar armada kurir');
    }

    public function test_admin_can_update_status_sequentially(): void
    {
        $shipment = Shipment::create([
            'user_id' => $this->customer->id,
            'tracking_number' => Shipment::generateTrackingNumber(),
            'sender_name' => 'Pengirim Test',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Test No. 1',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Penerima Test',
            'recipient_phone' => '081234567899',
            'recipient_address' => 'Jl. Test No. 2',
            'recipient_city' => 'Malang',
            'actual_weight' => 2.0,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'volumetric_weight' => 0.17,
            'chargeable_weight' => 2.0,
            'service_type' => 'REGULER',
            'shipping_cost' => 16000,
            'status' => Shipment::STATUS_DIBUAT,
        ]);

        // Transisi legal: DIBUAT -> DIJEMPUT
        $response = $this->actingAs($this->admin)->post("/admin/shipments/{$shipment->id}/status", [
            'status' => Shipment::STATUS_DIJEMPUT,
            'location' => 'Surabaya Barat',
            'description' => 'Paket telah dijemput kurir.',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(Shipment::STATUS_DIJEMPUT, $shipment->fresh()->status);
    }

    public function test_admin_cannot_skip_status_stages(): void
    {
        $shipment = Shipment::create([
            'user_id' => $this->customer->id,
            'tracking_number' => Shipment::generateTrackingNumber(),
            'sender_name' => 'Pengirim Test',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Test No. 1',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Penerima Test',
            'recipient_phone' => '081234567899',
            'recipient_address' => 'Jl. Test No. 2',
            'recipient_city' => 'Malang',
            'actual_weight' => 1.0,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'volumetric_weight' => 0.17,
            'chargeable_weight' => 1.0,
            'service_type' => 'REGULER',
            'shipping_cost' => 8000,
            'status' => Shipment::STATUS_DIBUAT,
        ]);

        // Melompati urutan: DIBUAT langsung ke TRANSIT atau DITERIMA
        $response = $this->actingAs($this->admin)->post("/admin/shipments/{$shipment->id}/status", [
            'status' => Shipment::STATUS_DITERIMA,
            'location' => 'Malang',
            'description' => 'Langsung diterima.',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(Shipment::STATUS_DIBUAT, $shipment->fresh()->status);
    }

    public function test_admin_cannot_transition_to_diantar_without_courier(): void
    {
        $shipment = Shipment::create([
            'user_id' => $this->customer->id,
            'courier_id' => null, // Belum ada kurir
            'tracking_number' => Shipment::generateTrackingNumber(),
            'sender_name' => 'Pengirim Test',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Test No. 1',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Penerima Test',
            'recipient_phone' => '081234567899',
            'recipient_address' => 'Jl. Test No. 2',
            'recipient_city' => 'Malang',
            'actual_weight' => 1.0,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'volumetric_weight' => 0.17,
            'chargeable_weight' => 1.0,
            'service_type' => 'REGULER',
            'shipping_cost' => 8000,
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        // Mencoba ubah ke DIANTAR tanpa kurir
        $response = $this->actingAs($this->admin)->post("/admin/shipments/{$shipment->id}/status", [
            'status' => Shipment::STATUS_DIANTAR,
            'location' => 'Hub Malang',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(Shipment::STATUS_TRANSIT, $shipment->fresh()->status);
    }

    public function test_admin_can_assign_courier_to_shipment(): void
    {
        $shipment = Shipment::create([
            'user_id' => $this->customer->id,
            'courier_id' => null,
            'tracking_number' => Shipment::generateTrackingNumber(),
            'sender_name' => 'Pengirim Test',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Test No. 1',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Penerima Test',
            'recipient_phone' => '081234567899',
            'recipient_address' => 'Jl. Test No. 2',
            'recipient_city' => 'Malang',
            'actual_weight' => 1.0,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'volumetric_weight' => 0.17,
            'chargeable_weight' => 1.0,
            'service_type' => 'REGULER',
            'shipping_cost' => 8000,
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/shipments/{$shipment->id}/assign-courier", [
            'courier_id' => $this->courier->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals($this->courier->id, $shipment->fresh()->courier_id);

        // Setelah ditugaskan kurir, ubah status ke DIANTAR harus berhasil
        $statusResp = $this->actingAs($this->admin)->post("/admin/shipments/{$shipment->id}/status", [
            'status' => Shipment::STATUS_DIANTAR,
            'location' => 'Hub Malang',
        ]);
        $statusResp->assertSessionHas('success');
        $this->assertEquals(Shipment::STATUS_DIANTAR, $shipment->fresh()->status);
    }

    public function test_admin_can_add_new_courier(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/couriers', [
            'name' => 'Rahmat Hidayat',
            'phone' => '081255566677',
            'service_area' => 'Sidoarjo & Mojokerto',
            'status' => 'Tersedia',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('couriers', [
            'name' => 'Rahmat Hidayat',
            'phone' => '081255566677',
        ]);
    }

    public function test_admin_can_export_report_csv(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports/export');
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }
}
