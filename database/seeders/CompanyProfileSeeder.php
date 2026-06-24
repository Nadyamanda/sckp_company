<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name'    => 'PT. Sumber Cemerlang Kencana Permai',
                'vision'  => 'Menjadi perusahaan jasa konstruksi dan telekomunikasi terkemuka di Indonesia yang mengutamakan kualitas, inovasi, dan kepuasan pelanggan.',
                'mission' => 'Memberikan layanan konstruksi dan instalasi jaringan Fiber Optik yang handal, mengembangkan sumber daya manusia yang profesional, serta berkontribusi dalam pembangunan infrastruktur telekomunikasi nasional.',
                'history' => 'PT. Sumber Cemerlang Kencana Permai (SCKP) berdiri sejak tahun 1989. Selama lebih dari tiga dekade, SCKP telah berperan aktif dalam pembangunan infrastruktur telekomunikasi di berbagai wilayah Indonesia, khususnya di bidang konstruksi dan instalasi jaringan Fiber Optik.',
                'address' => 'Jakarta, Indonesia',
            ]
        );
    }
}