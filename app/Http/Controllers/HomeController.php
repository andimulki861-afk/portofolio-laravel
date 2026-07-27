<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $profile = [
            'name'    => 'Andi Mulki',
            'role'    => 'Backend Developer · Laravel Specialist',
            'tagline' => 'Merancang sistem yang rapi, terstruktur, dan siap produksi — dari database sampai deployment.',
            'email'   => 'halo@andimulki.dev',
            'github'  => 'https://github.com/andimulki',
            'linkedin'=> 'https://linkedin.com/in/andimulki',
            'location'=> 'Makassar, Indonesia',
        ];

        $terminalLines = [
            '$ whoami',
            'andi_mulki',
            '',
            '$ php artisan about',
            'Framework .......... Laravel 12',
            'Peran ............... Backend Developer',
            'Status ............... Terbuka untuk kolaborasi',
        ];

        $stack = [
            ['label' => 'Bahasa & Framework', 'items' => ['PHP 8', 'Laravel 12', 'Livewire', 'Alpine.js']],
            ['label' => 'Basis Data', 'items' => ['MySQL', 'PostgreSQL', 'Redis']],
            ['label' => 'Infrastruktur', 'items' => ['Docker', 'Nginx', 'Git', 'CI/CD']],
            ['label' => 'API & Integrasi', 'items' => ['REST API', 'Sanctum', 'Queue & Jobs', 'Webhook']],
        ];

        $projects = [
            [
                'code' => 'SPEC-01',
                'title' => 'Sistem Manajemen Inventori',
                'desc' => 'Aplikasi pelacakan stok multi-gudang dengan laporan otomatis dan notifikasi stok menipis.',
                'tags' => ['Laravel', 'Livewire', 'MySQL'],
            ],
            [
                'code' => 'SPEC-02',
                'title' => 'Platform Booking Layanan',
                'desc' => 'Sistem reservasi dengan kalender real-time, pembayaran online, dan dashboard admin.',
                'tags' => ['Laravel', 'Vue', 'Midtrans API'],
            ],
            [
                'code' => 'SPEC-03',
                'title' => 'REST API untuk Aplikasi Mobile',
                'desc' => 'API terautentikasi (Sanctum) yang melayani aplikasi Android dengan caching Redis.',
                'tags' => ['Laravel', 'Sanctum', 'Redis'],
            ],
        ];

        return view('home', compact('profile', 'terminalLines', 'stack', 'projects'));
    }
}
