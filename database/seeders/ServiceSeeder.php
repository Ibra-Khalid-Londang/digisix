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
                'service_key' => 'Sistem Digital & Otomatisasi',
                'title'       => 'Windows Server & Otomatisasi',
                'description' => 'Konfigurasi server (ADDS, DHCP, DNS), manajemen CLI, dan pembuatan skrip otomatisasi (RPA) untuk efisiensi pekerjaan.',
            ],
            [
                'service_key' => 'Pembuatan Website',
                'title'       => 'Pembuatan Website',
                'description' => 'Pengembangan antarmuka website yang responsif, modern, dan fungsional dari nol.',
            ],
            [
                'service_key' => 'Pembuatan Aplikasi',
                'title'       => 'Pembuatan Aplikasi',
                'description' => 'Perancangan dan pengembangan aplikasi mobile yang siap digunakan untuk perangkat Android dan iOS.',
            ],
            [
                'service_key' => 'Desain UI/UX & Web',
                'title'       => 'Desain UI/UX',
                'description' => 'Merancang pengalaman pengguna (UX) dan antarmuka visual (UI) yang nyaman dan estetis untuk produk digital.',
            ],
            [
                'service_key' => 'Penulisan Makalah & Artikel',
                'title'       => 'Penulisan Akademis & SEO',
                'description' => 'Penyusunan makalah ilmiah berstandar tinggi (IMRaD) serta penulisan artikel untuk kebutuhan website.',
            ],
            [
                'service_key' => 'Terjemahan Bahasa',
                'title'       => 'Lokalisasi Bahasa',
                'description' => 'Layanan terjemahan konten untuk memastikan produk digital Anda dapat dipahami oleh audiens global.',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}