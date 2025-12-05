<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\GambarPengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.admin');
        // Moderator can only view and edit, admin can do everything
        $this->middleware('role:admin')->only(['create', 'store', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pengumuman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'kategori' => 'required|in:berita,pengumuman,info',
            'is_active' => 'boolean',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Remove gambar from validated data
        unset($validated['gambar']);
        
        $validated['created_by'] = auth('admin')->id();
        
        $pengumuman = Pengumuman::create($validated);

        // Handle multiple image uploads
        if ($request->hasFile('gambar')) {
            $urutan = 0;
            foreach ($request->file('gambar') as $file) {
                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pengumuman'), $filename);
                
                GambarPengumuman::create([
                    'pengumuman_id' => $pengumuman->id,
                    'gambar' => 'uploads/pengumuman/' . $filename,
                    'urutan' => $urutan++,
                ]);
            }
        }

        return redirect()->route('admin.pengumuman.index')
                        ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'kategori' => 'required|in:berita,pengumuman,info',
            'is_active' => 'boolean',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Remove gambar from validated data
        unset($validated['gambar']);

        $pengumuman->update($validated);

        // Handle multiple image uploads
        if ($request->hasFile('gambar')) {
            // Delete old images if replacing
            if ($request->has('delete_old_images') && $request->delete_old_images) {
                foreach ($pengumuman->gambar_pengumuman as $oldImage) {
                    if (file_exists(public_path($oldImage->gambar))) {
                        unlink(public_path($oldImage->gambar));
                    }
                    $oldImage->delete();
                }
                $urutan = 0;
            } else {
                $urutan = $pengumuman->gambar_pengumuman()->count();
            }

            foreach ($request->file('gambar') as $file) {
                $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/pengumuman'), $filename);
                
                GambarPengumuman::create([
                    'pengumuman_id' => $pengumuman->id,
                    'gambar' => 'uploads/pengumuman/' . $filename,
                    'urutan' => $urutan++,
                ]);
            }
        }

        return redirect()->route('admin.pengumuman.index')
                        ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        // Delete all images
        foreach ($pengumuman->gambar_pengumuman as $image) {
            if (file_exists(public_path($image->gambar))) {
                unlink(public_path($image->gambar));
            }
            $image->delete();
        }
        
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')
                        ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
