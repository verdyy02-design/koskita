<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\KamarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLogger;
use App\Support\Gambar;

class KamarController extends Controller
{
    private const MAKS_FOTO = 8;

    public function index()
    {
        $kamars = Kamar::latest()->get();

        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar',
            'harga' => 'required|numeric',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:kosong,terisi,perbaikan',
            'foto' => 'nullable|array|max:' . self::MAKS_FOTO,
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:8192',
        ], $this->pesanFoto());

        $kamar = Kamar::create($request->only(['nomor_kamar', 'harga', 'fasilitas', 'status']));
        $this->simpanFoto($request, $kamar);

        ActivityLogger::log(
            'Menambahkan Kamar',
            'Admin menambahkan kamar nomor ' . $request->nomor_kamar
        );

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function edit(Kamar $kamar)
    {
        $kamar->load('fotos');

        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamar,nomor_kamar,' . $kamar->id,
            'harga' => 'required|numeric',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:kosong,terisi,perbaikan',
            'foto' => 'nullable|array|max:' . self::MAKS_FOTO,
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ], $this->pesanFoto());

        $kamar->update($request->only(['nomor_kamar', 'harga', 'fasilitas', 'status']));
        $this->simpanFoto($request, $kamar);

        ActivityLogger::log(
            'Mengubah Data Kamar',
            'Admin memperbarui data kamar nomor ' . $kamar->nomor_kamar
        );

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy(Kamar $kamar)
    {
        $nomorKamar = $kamar->nomor_kamar;

        foreach ($kamar->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        $kamar->delete();

        ActivityLogger::log(
            'Menghapus Kamar',
            'Admin menghapus kamar nomor ' . $nomorKamar
        );

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Kamar berhasil dihapus!');
    }

    public function hapusFoto(Kamar $kamar, KamarFoto $foto)
    {
        abort_if($foto->kamar_id !== $kamar->id, 404);

        Storage::disk('public')->delete($foto->path);
        $foto->delete();

        ActivityLogger::log(
            'Menghapus Foto Kamar',
            'Admin menghapus satu foto kamar nomor ' . $kamar->nomor_kamar
        );

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function sampulFoto(Kamar $kamar, KamarFoto $foto)
    {
        abort_if($foto->kamar_id !== $kamar->id, 404);

        KamarFoto::where('kamar_id', $kamar->id)->update(['is_sampul' => false]);
        $foto->update(['is_sampul' => true]);

        return back()->with('success', 'Foto sampul diperbarui.');
    }
    

    private function simpanFoto(Request $request, Kamar $kamar): void
    {
        if (! $request->hasFile('foto')) {
            return;
        }

        $sudahAda = $kamar->fotos()->exists();
        $sisa = max(self::MAKS_FOTO - $kamar->fotos()->count(), 0);

        foreach (array_slice($request->file('foto'), 0, $sisa) as $i => $file) {
            $path = Gambar::simpan($file, 'kamar');

            $kamar->fotos()->create([
                'path' => $path,
                'is_sampul' => ! $sudahAda && $i === 0,
            ]);
        }
    }

    private function pesanFoto(): array
    {
        return [
            'foto.max' => 'Maksimal ' . self::MAKS_FOTO . ' foto sekali unggah.',
            'foto.*.image' => 'File harus berupa gambar.',
            'foto.*.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.*.max' => 'Ukuran tiap foto maksimal 8 MB.',
            'foto.*.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 8 MB.',
        ];
    }
}