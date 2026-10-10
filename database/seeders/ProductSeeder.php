<?php

namespace Database\Seeders;

use App\Models\DigitalProduct;
use App\Models\PhysicalProduct;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Digital Products
        DigitalProduct::firstOrCreate(
            ['code' => 'TSEL10'],
            [
                'name' => 'Telkomsel 10.000',
                'description' => 'Pulsa reguler Telkomsel 10.000',
                'price' => 11500,
                'provider_price' => 10500,
                'status' => 'active',
            ]
        );

        DigitalProduct::firstOrCreate(
            ['code' => 'TSEL50'],
            [
                'name' => 'Telkomsel 50.000',
                'description' => 'Pulsa reguler Telkomsel 50.000',
                'price' => 51000,
                'provider_price' => 50000,
                'status' => 'active',
            ]
        );

        DigitalProduct::firstOrCreate(
            ['code' => 'DANA50'],
            [
                'name' => 'Saldo DANA 50.000',
                'description' => 'Topup Saldo DANA 50.000',
                'price' => 51500,
                'provider_price' => 50500,
                'status' => 'active',
            ]
        );

        DigitalProduct::firstOrCreate(
            ['code' => 'OVO25'],
            [
                'name' => 'Saldo OVO 25.000',
                'description' => 'Topup Saldo OVO 25.000',
                'price' => 26500,
                'provider_price' => 25500,
                'status' => 'active',
            ]
        );

        DigitalProduct::firstOrCreate(
            ['code' => 'PLN100'],
            [
                'name' => 'Token Listrik 100.000',
                'description' => 'Token PLN Prabayar 100.000',
                'price' => 102000,
                'provider_price' => 100000,
                'status' => 'active',
            ]
        );

        // Seed Physical Products
        PhysicalProduct::firstOrCreate(
            ['name' => 'Gas Elpiji 3kg (Melon)'],
            [
                'description' => 'Gas elpiji hijau 3kg bersubsidi untuk kebutuhan dapur keluarga.',
                'price' => 22000,
                'stock' => 50,
            ]
        );

        PhysicalProduct::firstOrCreate(
            ['name' => 'Galon Aqua Asli (Isi Ulang)'],
            [
                'description' => 'Isi ulang galon Aqua asli dengan segel resmi.',
                'price' => 20000,
                'stock' => 45,
            ]
        );

        PhysicalProduct::firstOrCreate(
            ['name' => 'Beras Pandan Wangi 5kg'],
            [
                'description' => 'Beras kualitas premium, pulen dan wangi alami.',
                'price' => 75000,
                'stock' => 20,
            ]
        );

        PhysicalProduct::firstOrCreate(
            ['name' => 'Minyak Goreng Bimoli 2L'],
            [
                'description' => 'Minyak goreng kelapa sawit premium pouch 2 Liter.',
                'price' => 38000,
                'stock' => 30,
            ]
        );
    }
}
