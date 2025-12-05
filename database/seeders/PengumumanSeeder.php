<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;

class PengumumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $today = now();

        Pengumuman::create([
            'judul' => 'Pengumuman Penting',
            'isi' => 'Ini adalah pengumuman penting dari Madrasah. Semua siswa dan orang tua wajib membaca informasi ini dengan cermat.',
            'kategori' => 'pengumuman',
            'is_active' => true,
            'created_by' => 1,
            'tanggal_mulai' => $today,
            'tanggal_selesai' => $today->copy()->addDays(7)
        ]);

        Pengumuman::create([
            'judul' => 'Berita: Acara Gathering Santri',
            'isi' => 'Gathering santri tahun ini akan diadakan pada bulan depan. Acara ini merupakan momentum penting untuk mempererat hubungan antar santri dan pembimbing.',
            'kategori' => 'berita',
            'is_active' => true,
            'created_by' => 1,
            'tanggal_mulai' => $today->copy()->addDays(1),
            'tanggal_selesai' => null
        ]);

        Pengumuman::create([
            'judul' => 'Informasi: Pembayaran SPP Semester Ganjil',
            'isi' => 'Pembayaran SPP untuk semester ganjil tahun akademik 2025/2026 dibuka mulai tanggal 1 hingga 30 Juli 2025. Silakan melakukan pembayaran melalui rekening yang telah ditentukan.',
            'kategori' => 'info',
            'is_active' => true,
            'created_by' => 1,
            'tanggal_mulai' => $today->copy()->subDays(5),
            'tanggal_selesai' => $today->copy()->addDays(10)
        ]);
    }
}
