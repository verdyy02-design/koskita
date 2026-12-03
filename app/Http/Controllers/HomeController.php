<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Kamar;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $harga  = $request->query('harga', 'semua');   // semua, murah, sedang, mahal
        $status = $request->query('status', 'kosong'); // kosong, semua
        $urut   = $request->query('urut', 'termurah'); // termurah, termahal

        $kamars = Kamar::query()
            ->with('fotos')
            ->where('status', '!=', 'perbaikan')
            ->when($status !== 'semua', fn ($x) => $x->where('status', 'kosong'))
            ->when($q !== '', fn ($x) => $x->where(function ($w) use ($q) {
                $w->where('nomor_kamar', 'like', "%{$q}%")
                  ->orWhere('fasilitas', 'like', "%{$q}%");
            }))
            ->when($harga === 'murah', fn ($x) => $x->where('harga', '<', 1000000))
            ->when($harga === 'sedang', fn ($x) => $x->whereBetween('harga', [1000000, 2000000]))
            ->when($harga === 'mahal', fn ($x) => $x->where('harga', '>', 2000000))
            ->orderBy('harga', $urut === 'termahal' ? 'desc' : 'asc')
            ->get();

        $jumlahKosong  = Kamar::where('status', 'kosong')->count();
        $hargaTermurah = Kamar::where('status', 'kosong')->min('harga');

        $galeri = Galeri::latest()->limit(8)->get();
        $ulasans = Ulasan::with('user')
            ->where('status', 'disetujui')
            ->latest()
            ->limit(6)
            ->get();

        $rataRataRating = Ulasan::where('status', 'disetujui')
            ->avg('rating');

        $rataRataRating = round($rataRataRating ?? 0, 1);

        $jumlahUlasan = Ulasan::where('status', 'disetujui')->count();

        return view('home', compact(
            'kamars',
            'q',
            'harga',
            'status',
            'urut',
            'jumlahKosong',
            'hargaTermurah',
            'galeri',
            'ulasans',
            'rataRataRating',
            'jumlahUlasan'
        ));
    }

    public function detail(Kamar $kamar)
    {
        // Kamar yang sedang diperbaiki tidak ditampilkan ke publik
        abort_if($kamar->status === 'perbaikan', 404);

        // Ambil foto kamar
        $kamar->load('fotos');

        // Rekomendasi kamar lainnya
        $lainnya = Kamar::with('fotos')
            ->where('status', 'kosong')
            ->where('id', '!=', $kamar->id)
            ->orderBy('harga')
            ->limit(3)
            ->get();

        return view('kamar-detail', compact(
            'kamar',
            'lainnya'
        ));
    }
}