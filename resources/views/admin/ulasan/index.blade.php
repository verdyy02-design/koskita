@extends('layouts.app')
@section('content')
@include('css.ui-style')

<style>
    .ui-table.table-wide {
        min-width: 1000px;
    }

    .ulasan-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .ulasan-actions form {
        margin: 0;
    }

    .ulasan-comment {
        min-width: 220px;
        max-width: 320px;
        white-space: normal;
        line-height: 1.6;
    }

    .ulasan-rating {
        color: #f59e0b;
        font-weight: 700;
        white-space: nowrap;
    }

    .ulasan-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-menunggu {
        background: #fef3c7;
        color: #92400e;
    }

    .status-disetujui {
        background: #dcfce7;
        color: #166534;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="ui-page" style="--w: 1200px;">

    <div class="ui-head">
        <div>
            <h1>Manajemen Ulasan</h1>
            <p>Kelola ulasan penghuni dan karyawan KosKita.</p>
        </div>

        <span class="tag">
            Total {{ $ulasans->total() }} ulasan
        </span>
    </div>

    <div class="ui-panel" style="padding: 22px; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 18px;">
            <div style="font-size: 42px; color: #f59e0b;">
                ★
            </div>

            <div>
                <p style="margin: 0; color: var(--ink-soft); font-size: 14px;">
                    Rata-rata Rating KosKita
                </p>

                <h2 style="margin: 4px 0; font-size: 32px; color: var(--ink);">
                    {{ number_format($rataRataRating, 1) }} / 5
                </h2>

                <small style="color: var(--ink-soft);">
                    Berdasarkan ulasan yang telah disetujui
                </small>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="ui-panel">
        <div class="ui-scroll">

            <table class="ui-table table-wide">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Jenis</th>
                        <th>Nama Karyawan</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ulasans as $ulasan)
                        <tr>
                            <td class="col-no">
                                {{ $ulasans->firstItem() + $loop->index }}
                            </td>

                            <td class="col-strong">
                                {{ $ulasan->user->name ?? 'Pengguna' }}
                            </td>

                            <td>
                                {{ $ulasan->jenis === 'karyawan' ? 'Karyawan' : 'Penghuni' }}
                            </td>

                            <td>
                                {{ $ulasan->nama_karyawan ?? '-' }}
                            </td>

                            <td class="ulasan-rating">
                                {{ str_repeat('★', $ulasan->rating) }}
                                {{ $ulasan->rating }}/5
                            </td>

                            <td>
                                <div class="ulasan-comment">
                                    {{ $ulasan->komentar }}
                                </div>
                            </td>

                            <td>
                                <span class="ulasan-status status-{{ $ulasan->status }}">
                                    {{ ucfirst($ulasan->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="ulasan-actions">

                                    @if($ulasan->status !== 'disetujui')
                                        <form action="{{ route('admin.ulasan.status', $ulasan->id) }}"
                                              method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit" class="btn btn-sm">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if($ulasan->status !== 'ditolak')
                                        <form action="{{ route('admin.ulasan.status', $ulasan->id) }}"
                                              method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit" class="btn btn-ghost btn-sm">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.ulasan.destroy', $ulasan->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-ghost btn-sm"
                                                style="color: #dc2626;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="ui-empty">
                                    <strong>Belum ada ulasan</strong>
                                    Ulasan yang dikirim pengguna akan muncul di sini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        @if($ulasans->hasPages())
            <div class="pager">
                <div class="pager-info">
                    Menampilkan <strong>{{ $ulasans->firstItem() }}</strong>
                    sampai <strong>{{ $ulasans->lastItem() }}</strong>
                    dari <strong>{{ $ulasans->total() }}</strong> ulasan
                </div>

                <div class="pager-nav">
                    {{ $ulasans->links() }}
                </div>
            </div>
        @endif

    </div>
</div>

@endsection