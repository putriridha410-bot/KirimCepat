<?php

namespace Database\Seeders;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialKirimCepatSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Demo
        $admin = User::firstOrCreate(
            ['email' => 'admin@kirimcepat.id'],
            [
                'name' => 'Admin Operasional',
                'role' => 'admin',
                'phone' => '081234567890',
                'password' => Hash::make('admin12345'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Pelanggan Demo
        $customer = User::firstOrCreate(
            ['email' => 'rizky@kirimcepat.id'],
            [
                'name' => 'Rizky Pratama',
                'role' => 'user',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 3. Data Kurir Demo (Tabel couriers, bukan users)
        $courierArif = Courier::firstOrCreate(
            ['phone' => '081270011001'],
            [
                'name' => 'Arif Rahman',
                'service_area' => 'Surabaya',
                'status' => 'Di jalan',
            ]
        );

        $courierDewi = Courier::firstOrCreate(
            ['phone' => '081270011002'],
            [
                'name' => 'Dewi Anggraini',
                'service_area' => 'Malang',
                'status' => 'Di jalan',
            ]
        );

        $courierSatria = Courier::firstOrCreate(
            ['phone' => '081270011003'],
            [
                'name' => 'Satria Wibowo',
                'service_area' => 'Jember',
                'status' => 'Tersedia',
            ]
        );

        Courier::firstOrCreate(
            ['phone' => '081270011004'],
            [
                'name' => 'Rama Aditya',
                'service_area' => 'Sidoarjo',
                'status' => 'Tersedia',
            ]
        );

        Courier::firstOrCreate(
            ['phone' => '081270011005'],
            [
                'name' => 'Putri Anjani',
                'service_area' => 'Kediri',
                'status' => 'Tidak aktif',
            ]
        );

        // 4. Data Pengiriman Contoh Sesuai PDF Mockup
        // Paket 1: KC20261117000128 (DIANTAR)
        $shipment1 = Shipment::firstOrCreate(
            ['tracking_number' => 'KC20261117000128'],
            [
                'user_id' => $customer->id,
                'courier_id' => $courierDewi->id,
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28',
                'sender_city' => 'Surabaya',
                'recipient_name' => 'Nadia Putri',
                'recipient_phone' => '085723456789',
                'recipient_address' => 'Jl. Ijen No. 15, Klojen, 65111',
                'recipient_city' => 'Malang',
                'actual_weight' => 1.40,
                'length' => 30.00,
                'width' => 20.00,
                'height' => 20.00,
                'volumetric_weight' => 2.00,
                'chargeable_weight' => 2.00,
                'service_type' => 'Next Day',
                'shipping_cost' => 16000.00,
                'status' => Shipment::STATUS_DIANTAR,
                'pickup_schedule' => Carbon::parse('2026-11-17 10:00:00'),
                'estimated_delivery' => Carbon::parse('2026-11-18 17:00:00'),
                'created_at' => Carbon::parse('2026-11-17 08:15:00'),
                'updated_at' => Carbon::parse('2026-11-18 08:30:00'),
            ]
        );

        if ($shipment1->wasRecentlyCreated || $shipment1->logs()->count() === 0) {
            ShipmentLog::create([
                'shipment_id' => $shipment1->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => 'Surabaya',
                'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                'updated_by' => $admin->id,
                'created_at' => Carbon::parse('2026-11-17 08:15:00'),
            ]);
            ShipmentLog::create([
                'shipment_id' => $shipment1->id,
                'status' => Shipment::STATUS_DIJEMPUT,
                'location' => 'Surabaya',
                'description' => 'Paket dijemput di Surabaya oleh Arif Rahman.',
                'updated_by' => $admin->id,
                'created_at' => Carbon::parse('2026-11-17 10:20:00'),
            ]);
            ShipmentLog::create([
                'shipment_id' => $shipment1->id,
                'status' => Shipment::STATUS_TRANSIT,
                'location' => 'Hub Malang',
                'description' => 'Paket tiba di hub Malang dan siap dikirim.',
                'updated_by' => $admin->id,
                'created_at' => Carbon::parse('2026-11-17 18:45:00'),
            ]);
            ShipmentLog::create([
                'shipment_id' => $shipment1->id,
                'status' => Shipment::STATUS_DIANTAR,
                'location' => 'Malang',
                'description' => 'Dewi Anggraini sedang mengantar ke penerima.',
                'updated_by' => $admin->id,
                'created_at' => Carbon::parse('2026-11-18 08:30:00'),
            ]);
        }

        // Paket 2: KC20261118000132 (DIBUAT)
        $shipment2 = Shipment::firstOrCreate(
            ['tracking_number' => 'KC20261118000132'],
            [
                'user_id' => $customer->id,
                'courier_id' => null,
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28',
                'sender_city' => 'Surabaya',
                'recipient_name' => 'Dimas Saputra',
                'recipient_phone' => '081299887766',
                'recipient_address' => 'Jl. Pahlawan No. 4, Sidoarjo',
                'recipient_city' => 'Sidoarjo',
                'actual_weight' => 1.00,
                'length' => 15.00,
                'width' => 15.00,
                'height' => 10.00,
                'volumetric_weight' => 0.38,
                'chargeable_weight' => 1.00,
                'service_type' => 'Next Day',
                'shipping_cost' => 8000.00,
                'status' => Shipment::STATUS_DIBUAT,
                'pickup_schedule' => Carbon::parse('2026-11-18 13:00:00'),
                'created_at' => Carbon::parse('2026-11-18 09:00:00'),
            ]
        );

        if ($shipment2->wasRecentlyCreated || $shipment2->logs()->count() === 0) {
            ShipmentLog::create([
                'shipment_id' => $shipment2->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => 'Surabaya',
                'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                'updated_by' => $admin->id,
                'created_at' => Carbon::parse('2026-11-18 09:00:00'),
            ]);
        }
    }
}

