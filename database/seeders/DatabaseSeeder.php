<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Admin LensaCamp',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $equipments = [
            [
                'code' => 'CAM-01',
                'name' => 'Sony Alpha A7 IV Mirrorless Body',
                'category' => 'Kamera',
                'price_per_day' => 250000,
                'stock' => 4,
            ],
            [
                'code' => 'CAM-02',
                'name' => 'Canon EOS R6 Mark II Full-Frame',
                'category' => 'Kamera',
                'price_per_day' => 275000,
                'stock' => 3,
            ],
            [
                'code' => 'CAM-03',
                'name' => 'Fujifilm X-T5 Silver Retro Edition',
                'category' => 'Kamera',
                'price_per_day' => 200000,
                'stock' => 5,
            ],
            [
                'code' => 'CAM-04',
                'name' => 'DJI Mavic 3 Classic Cine Drone',
                'category' => 'Kamera',
                'price_per_day' => 350000,
                'stock' => 2,
            ],
            [
                'code' => 'LNS-01',
                'name' => 'Sony FE 24-70mm f/2.8 GM II',
                'category' => 'Lensa',
                'price_per_day' => 150000,
                'stock' => 4,
            ],
            [
                'code' => 'LNS-02',
                'name' => 'Sigma 35mm f/1.4 DG DN Art',
                'category' => 'Lensa',
                'price_per_day' => 110000,
                'stock' => 6,
            ],
            [
                'code' => 'LNS-03',
                'name' => 'Canon RF 70-200mm f/2.8L IS USM',
                'category' => 'Lensa',
                'price_per_day' => 180000,
                'stock' => 2,
            ],
            [
                'code' => 'CMP-01',
                'name' => 'Tenda Eiger Guardian 4P Double Layer',
                'category' => 'Tenda & Camping',
                'price_per_day' => 85000,
                'stock' => 7,
            ],
            [
                'code' => 'CMP-02',
                'name' => 'Tenda Naturehike Cloud Up 2 Ultralight',
                'category' => 'Tenda & Camping',
                'price_per_day' => 65000,
                'stock' => 8,
            ],
            [
                'code' => 'CMP-03',
                'name' => 'Carrier Osprey Atmos AG 65L',
                'category' => 'Tenda & Camping',
                'price_per_day' => 55000,
                'stock' => 6,
            ],
            [
                'code' => 'AKS-01',
                'name' => 'Paket Masak & Kompor Portable Ultralight',
                'category' => 'Aksesoris Outdoor',
                'price_per_day' => 35000,
                'stock' => 10,
            ],
            [
                'code' => 'AKS-02',
                'name' => 'DJI Ronin RS 3 Pro Gimbal Stabilizer',
                'category' => 'Aksesoris Outdoor',
                'price_per_day' => 140000,
                'stock' => 3,
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::updateOrCreate(
                ['code' => $equipment['code']],
                $equipment,
            );
        }
    }
}
