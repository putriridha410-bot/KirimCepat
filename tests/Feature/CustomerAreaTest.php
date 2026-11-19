<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\InitialKirimCepatSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAreaTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InitialKirimCepatSeeder::class);
        $this->customer = User::where('email', 'rizky@kirimcepat.id')->first();
    }

    public function test_guest_cannot_access_customer_dashboard(): void
    {
        $response = $this->get('/customer/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_customer_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Siap kirim hari ini');
        $response->assertSee('Paket aktif');
        $response->assertSee('Paket selesai');
        $response->assertSee('Buat pengiriman baru');
    }

    public function test_customer_can_access_shipments_history(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/shipments');
        $response->assertStatus(200);
        $response->assertSee('Riwayat pengiriman');
        $response->assertSee('Semua');
        $response->assertSee('Diterima', false);
    }

    public function test_customer_can_access_create_shipment_form(): void
    {
        $response = $this->actingAs($this->customer)->get('/customer/shipments/create');
        $response->assertStatus(200);
        $response->assertSee('Data pengiriman');
        $response->assertSee('Cek estimasi ongkir');
        $response->assertSee('Transparan sejak awal');
        $response->assertSee('Surabaya');
        $response->assertSee('Malang');
        $response->assertSee('Sidoarjo');
        $response->assertSee('<option value="Surabaya"', false);
        $response->assertSee('<option value="Malang"', false);
    }

    public function test_customer_can_create_new_shipment(): void
    {
        $response = $this->actingAs($this->customer)->post('/customer/shipments', [
            'sender_name' => 'Rizky Pratama',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Raya Darmo No. 28',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Test Penerima',
            'recipient_phone' => '081299887766',
            'recipient_address' => 'Jl. Ijen No. 10',
            'recipient_city' => 'Malang',
            'actual_weight' => 2.0,
            'length' => 25,
            'width' => 20,
            'height' => 15,
            'service_type' => 'Next Day',
        ]);

        $response->assertStatus(302);

        $newShipment = Shipment::where('recipient_name', 'Test Penerima')->latest()->first();
        $this->assertNotNull($newShipment);
        $this->assertStringStartsWith('KC', $newShipment->tracking_number);
        $this->assertEquals('DIBUAT', $newShipment->status);
        $this->assertEquals(1, $newShipment->logs()->count());
    }

    public function test_tracking_page_shows_full_journey(): void
    {
        $response = $this->get('/lacak?resi=KC20261117000128');
        $response->assertStatus(200);
        $response->assertSee('KC20261117000128');
        $response->assertSee('Riwayat perjalanan');
        $response->assertSee('Surabaya');
        $response->assertSee('Malang');
        $response->assertSee('DIANTAR');
    }
}
