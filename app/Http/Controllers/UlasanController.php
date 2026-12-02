<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\User;
use App\Notifications\NewReviewNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:penghuni,karyawan',
            'nama_karyawan' => 'nullable|required_if:jenis,karyawan|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:1000',
        ], [
            'jenis.required' => 'Silakan pilih jenis ulasan.',
            'nama_karyawan.required_if' => 'Nama karyawan wajib diisi.',
            'rating.required' => 'Silakan berikan rating.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Komentar wajib diisi.',
            'komentar.min' => 'Komentar minimal 5 karakter.',
        ]);

        // Simpan ulasan
        $ulasan = Ulasan::create([
            'user_id' => auth()->id(),
            'jenis' => $validated['jenis'],
            'nama_karyawan' => $validated['nama_karyawan'] ?? null,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
            'status' => 'menunggu',
        ]);

        // Kirim notifikasi kepada seluruh admin
        $admins = User::where('role', 'admin')->get();

        Notification::send(
            $admins,
            new NewReviewNotification($ulasan)
        );

        return back()->with(
            'success',
            'Terima kasih! Ulasan kamu berhasil dikirim dan menunggu persetujuan admin.'
        );
    }
}
