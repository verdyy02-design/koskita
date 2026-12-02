@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
@include('css.ui-style')

<div class="ui-page">

    <div class="ui-head">
        <div>
            <h1>Notifikasi</h1>
            <p>Informasi aktivitas dan pembayaran KosKita.</p>
        </div>
    </div>

    <div class="ui-panel">

        <div class="notification-header">
            <h3>Semua Notifikasi</h3>

            <div class="notification-actions">

                <div class="notification-filter">
                    <a href="{{ route('admin.notifikasi') }}"
                       class="{{ !request('filter') ? 'active' : '' }}">
                        Semua
                    </a>

                    <a href="{{ route('admin.notifikasi', ['filter' => 'belum_dibaca']) }}"
                       class="{{ request('filter') === 'belum_dibaca' ? 'active' : '' }}">
                        Belum Dibaca
                    </a>

                    <a href="{{ route('admin.notifikasi', ['filter' => 'sudah_dibaca']) }}"
                       class="{{ request('filter') === 'sudah_dibaca' ? 'active' : '' }}">
                        Sudah Dibaca
                    </a>
                </div>

                @if(auth()->user()->unreadNotifications()->exists())
                    <form action="{{ route('admin.notifikasi.baca-semua') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm notification-read-all">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif

            </div>
        </div>

        <div class="notification-list">

            @forelse($notifications as $notification)

                <div class="notification-item {{ !$notification->read_at ? 'unread' : '' }}">

                    <div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                        <strong>
                            {{ $notification->data['judul'] ?? 'Notifikasi KosKita' }}
                        </strong>

                        @if(!$notification->read_at)
                            <span class="badge badge-info">Belum dibaca</span>
                        @else
                            <span class="badge badge-slate">Sudah dibaca</span>
                        @endif
                    </div>

                    <p style="margin:10px 0;">
                        {{ $notification->data['pesan'] ?? '-' }}
                    </p>

                    <div class="notification-meta">

                        @if(!empty($notification->data['bulan']))
                            <div>
                                Periode:
                                <strong>{{ $notification->data['bulan'] }}</strong>
                            </div>
                        @endif

                        @if(!empty($notification->data['jumlah']))
                            <div>
                                Nominal:
                                <strong>
                                    Rp{{ number_format($notification->data['jumlah'], 0, ',', '.') }}
                                </strong>
                            </div>
                        @endif

                    </div>

                    @if(!empty($notification->data['pembayaran_id']))
                        <div style="margin-top:15px;">
                            <a href="{{ route('admin.notifikasi.buka', $notification->id) }}"
                                class="btn btn-primary btn-sm">
                                Lihat Pembayaran →
                            </a>
                        </div>
                    @endif

                    @if(!empty($notification->data['ulasan_id']))
                        <div style="margin-top:15px;">
                           <a href="{{ route('admin.notifikasi.buka', $notification->id) }}"
                                class="btn btn-primary btn-sm">
                                Lihat Ulasan →
                            </a>
                        </div>
                    @endif

                    <div class="notification-time">
                        {{ $notification->created_at->format('d-m-Y H:i') }}
                    </div>

                </div>

            @empty

                <div class="ui-empty">
                    <strong>Belum Ada Notifikasi</strong>
                    <p>Notifikasi pembayaran dan aktivitas akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

        @if($notifications->hasPages())
            <div style="padding:20px 28px; border-top:1px solid var(--line);">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
