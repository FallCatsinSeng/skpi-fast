<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'nama_layanan' => 'Pembuatan Website Company Profile',
                'deskripsi' => 'Website profesional untuk perusahaan menggunakan Laravel dan Tailwind CSS.',
                'harga_mulai' => 2500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Pembuatan Aplikasi Mobile Android',
                'deskripsi' => 'Aplikasi native Android berbasis Java untuk kebutuhan bisnis yang kompleks.',
                'harga_mulai' => 5000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Pembuatan Sistem Kasir (POS)',
                'deskripsi' => 'Sistem pencatatan inventori dan kasir lengkap dengan fitur cetak struk.',
                'harga_mulai' => 1500000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
