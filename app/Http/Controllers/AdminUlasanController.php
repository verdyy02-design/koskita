<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class AdminUlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with('user')
            ->latest()
            ->paginate(10);

        $rataRataRating = Ulasan::where('status', 'disetujui')
            ->avg('rating');

        $rataRataRating = round($rataRataRating ?? 0, 1);

        // Menghitung ulasan yang masih menunggu
        $ulasanMenunggu = Ulasan::where('status', 'menunggu')
            ->count();

        return view('admin.ulasan.index', compact(
            'ulasans',
            'rataRataRating',
            'ulasanMenunggu'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $ulasan = Ulasan::findOrFail($id);

        $ulasan->update([
            'status' => $request->status,
        ]);

        return back()->with(
            'success',
            'Status ulasan berhasil diperbarui.'
        );
    }

    // Menghapus ulasan
    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        return back()->with(
            'success',
            'Ulasan berhasil dihapus.'
        );
    }
}
