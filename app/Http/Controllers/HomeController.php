<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengumuman;

class HomeController extends Controller
{
    public function index()
    {
        return view('home.index');
    }

    public function informasi()
    {
        // Ambil pengumuman dari database yang aktif
        // Pengumuman akan ditampilkan selama is_active = true dan tanggal_mulai sudah tiba
        // (tanggal_selesai tidak lagi dipertimbangkan agar pengumuman tetap muncul)
        $announcements = Pengumuman::where('is_active', true)
            ->where('tanggal_mulai', '<=', now())
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('home.informasi', ['announcements' => $announcements]);
    }

    public function detailPengumuman($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        return view('home.detail-pengumuman', ['pengumuman' => $pengumuman]);
    }
}

