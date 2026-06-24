<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'        => 'Konstruksi & Instalasi',
                'description' => 'Pembangunan dan instalasi jaringan telekomunikasi kabel Fiber Optik di berbagai wilayah Indonesia.',
                'icon'        => '🏗️',
            ],
            [
                'name'        => 'Penyedia Teknis',
                'description' => 'Menyediakan tenaga teknis profesional dan berpengalaman untuk mendukung berbagai proyek konstruksi.',
                'icon'        => '👷',
            ],
            [
                'name'        => 'Pembangunan Utilitas',
                'description' => 'Pembangunan infrastruktur utilitas untuk mendukung jaringan telekomunikasi yang handal.',
                'icon'        => '🔌',
            ],
            [
                'name'        => 'Pengadaan Material',
                'description' => 'Penyediaan material dan peralatan berkualitas tinggi untuk kebutuhan proyek konstruksi telekomunikasi.',
                'icon'        => '📦',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}