<?php

namespace App\Http\Controllers;

use App\Support\Gambar;
use App\Models\Galeri;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGaleriController extends Controller
{
    public function index()
    {
        $fotos = Galeri::latest()->get();

        return view('admin.galeri.index', compact('fotos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto'   => 'required|array|min:1|max:10',
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
            'judul'  => 'nullable|string|max:80',
        ], [
            'foto.required'   => 'Pilih minimal satu foto.',
            'foto.max'        => 'Maksimal 10 foto sekali unggah.',
            'foto.*.image'    => 'File harus berupa gambar.',
            'foto.*.mimes'    => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.*.max' => 'Ukuran tiap foto maksimal 8 MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 8 MB.',
        ]);

        foreach ($request->file('foto') as $file) {
            Galeri::create([
                'judul' => $request->judul,
                'path'  => Gambar::simpan($file, 'galeri'),
            ]);
        }

        ActivityLogger::log(
            'Menambahkan Foto Galeri',
            'Admin menambahkan ' . count($request->file('foto')) . ' foto ke galeri fasilitas'
        );

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->path);
        $galeri->delete();

        ActivityLogger::log('Menghapus Foto Galeri', 'Admin menghapus satu foto galeri fasilitas');

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}