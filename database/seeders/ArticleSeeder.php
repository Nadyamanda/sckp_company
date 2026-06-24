<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => 'Pembangunan Jaringan Fiber Optik',
            'category' => 'Konstruksi',
            'content' => 'SCKP berhasil membangun jaringan fiber optik di berbagai wilayah Indonesia.',
            'image' => null
        ]);

        Article::create([
            'title' => 'Pengembangan Infrastruktur Telekomunikasi',
            'category' => 'Teknologi',
            'content' => 'SCKP terus mengembangkan infrastruktur telekomunikasi modern.',
            'image' => null
        ]);
    }
}