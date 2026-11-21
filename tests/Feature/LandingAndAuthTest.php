<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingAndAuthTest extends TestCase
{
    public function test_homepage_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('KirimCepat');
        $response->assertSee('Ekspedisi andalan Jawa Timur');
        $response->assertSee('Cek Ongkir');
        $response->assertSee('Same Day');
    }

    public function test_api_check_rate_calculates_correctly(): void
    {
        $response = $this->postJson('/api/cek-ongkir', [
            'origin' => 'Surabaya',
            'destination' => 'Malang',
            'weight' => 2.0,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'origin' => 'Surabaya',
            'destination' => 'Malang',
        ]);
        $response->assertJsonStructure([
            'success',
            'origin',
            'destination',
            'weight',
            'rates' => [
                '*' => [
                    'name',
                    'estimate_days',
                    'total_cost',
                    'formatted_cost',
                ],
            ],
        ]);
    }

    public function test_customer_login_page_renders(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat datang kembali');
        $response->assertSee('Masuk ke dashboard');
    }

    public function test_register_page_renders(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Buat akun KirimCepat');
        $response->assertSee('Nomor telepon');
    }

    public function test_admin_login_page_renders(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('AKSES ADMINISTRATOR');
        $response->assertSee('admin@kirimcepat.id');
    }
}
