<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'nama'    => 'Ibra Khalid Londang',
                'role'    => 'System Administrator & RPA Specialist',
                'layanan' => 'Sistem Digital & Otomatisasi',
                'bio'     => 'Spesialis dalam manajemen Active Directory menggunakan PowerShell dan membangun alur kerja otomatisasi dengan UiPath. Juga memiliki pengalaman dalam penerapan prinsip SOLID menggunakan Java.',
                'foto'    => 'images/team/ibra.jpg',
            ],
            [
                'nama'    => 'Nazril Kanahaya Akbar',
                'role'    => 'Web Developer',
                'layanan' => 'Pembuatan Website',
                'bio'     => 'Membangun website responsif dan fungsional dari nol. Menguasai HTML, CSS, JavaScript, dan integrasi frontend yang modern.',
                'foto'    => 'images/team/nazril.jpeg',
            ],
            [
                'nama'    => 'Mizaul Arpan',
                'role'    => 'Mobile App Developer',
                'layanan' => 'Pembuatan Aplikasi',
                'bio'     => 'Fokus pada pengembangan aplikasi mobile untuk Android dan iOS. Mengubah ide kompleks menjadi aplikasi genggam yang siap pakai.',
                'foto'    => 'images/team/mizaul.jpeg',
            ],
            [
                'nama'    => 'Rayza Izzaty',
                'role'    => 'UI/UX & Digital Designer',
                'layanan' => 'Desain UI/UX & Web',
                'bio'     => 'Menggabungkan pemahaman tren fashion terkini dengan desain antarmuka digital untuk menciptakan user experience yang estetis dan nyaman.',
                'foto'    => 'images/team/rayza.jpeg',
            ],
            [
                'nama'    => 'Safrina',
                'role'    => 'Academic Content Specialist',
                'layanan' => 'Penulisan Makalah & Artikel',
                'bio'     => 'Ahli dalam menyusun makalah ilmiah berstandar tinggi, khususnya menggunakan kerangka IMRaD, serta artikel SEO.',
                'foto'    => 'images/team/safrina.jpeg',
            ],
            [
                'nama'    => 'Safira Naila',
                'role'    => 'Localization Expert',
                'layanan' => 'Terjemahan Bahasa',
                'bio'     => 'Aktif mendalami kajian bahasa asing. Membantu melokalisasi konten aplikasi dan website agar dapat diakses oleh audiens global tanpa kendala bahasa.',
                'foto'    => 'images/team/safira.jpeg',
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create($member);
        }
    }
}