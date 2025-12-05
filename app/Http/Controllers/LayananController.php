<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function listLayanan()
    {
        $layanan = Layanan::where('is_active', true)->orderBy('created_at', 'asc')->get();
        return view('layanan.list', ['layanan' => $layanan]);
    }

    public function detailLayanan($id)
    {
        $layanan = Layanan::where('is_active', true)->findOrFail($id);
        return view('layanan.detail', ['layanan' => $layanan]);
    }

    public function formLayanan($id)
    {
        $layanan = Layanan::where('is_active', true)->findOrFail($id);
        return view('layanan.form', ['layanan' => $layanan]);
    }

    public function submitPermohonan(Request $request, $id)
    {
        $layanan = Layanan::where('is_active', true)->findOrFail($id);
        
        // Validasi umum
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'institusi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'dokumen' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        // Simpan file jika ada
        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/permohonan'), $fileName);
            $validated['dokumen'] = 'uploads/permohonan/' . $fileName;
        }

        // Untuk sekarang, simpan di session
        session()->flash('success', 'Permohonan untuk ' . $layanan->nama . ' telah berhasil dikirim! Tim kami akan memproses dalam waktu 7-14 hari kerja.');

        return redirect()->route('informasi');
    }
}

