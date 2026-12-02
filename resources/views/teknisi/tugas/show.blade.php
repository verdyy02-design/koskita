@extends('layouts.teknisi')
@section('title', 'Detail Tugas')
@section('content')
@include('css.ui-style')

<div class="ui-page" style="--w: 1000px;">

    <div class="ui-head">
        <div>
            <h1 class="page-title">Detail Tugas Keluhan</h1>
            <p class="page-subtitle">
                Informasi lengkap keluhan yang ditugaskan kepada Anda.
            </p>
        </div>

        <a href="{{ route('teknisi.tugas.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="ui-alert ui-alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="ui-panel" style="padding:25px;">

        <h3 style="margin-bottom:20px;">Informasi Keluhan</h3>

        <table class="ui-table">
            <tbody>
                <tr>
                    <th style="width:200px;">Nama Penghuni</th>
                    <td>{{ $keluhan->penghuni->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor Kamar</th>
                    <td>{{ $keluhan->kamar->nomor_kamar ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Judul Keluhan</th>
                    <td>{{ $keluhan->judul }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $keluhan->kategori }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td style="white-space:pre-wrap;">{{ $keluhan->deskripsi }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($keluhan->status) }}</td>
                </tr>
                <tr>
                    <th>Tanggal Keluhan</th>
                    <td>{{ $keluhan->created_at->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Tanggal Selesai</th>
                    <td>
                        {{ $keluhan->tanggal_selesai
                            ? \Carbon\Carbon::parse($keluhan->tanggal_selesai)->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top:25px;">
            <h3 style="margin-bottom:15px;">Perbarui Status Tugas</h3>

            <form action="{{ route('teknisi.tugas.status', $keluhan->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <select name="status" class="form-control" required>
                    <option value="diproses"
                        {{ $keluhan->status == 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="selesai"
                        {{ $keluhan->status == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                <button type="submit"
                        class="btn btn-primary"
                        style="margin-top:12px;">
                    Simpan Perubahan Status
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
