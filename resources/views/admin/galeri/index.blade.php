@extends('layouts.app')
@section('content')
@include('kamar.form-style')

<div class="kamar-page">

    <div class="kamar-head">
        <h1>Galeri Fasilitas</h1>
        <p>Foto area umum kos (dapur, parkir, teras, dan sebagainya) yang tampil di halaman utama.</p>
    </div>

    @if (session('success'))
        <div style="margin-bottom:16px;padding:12px 16px;border-radius:12px;background:#dff3e8;color:#17663d;font-weight:600;font-size:.92rem">
            {{ session('success') }}
        </div>
    @endif

    <div class="kamar-card">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="field @if($errors->has('foto') || $errors->has('foto.*')) has-error @endif">
                <label for="foto">Foto</label>
                <input type="file" id="foto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple required>
                <div class="hint">Maksimal 10 foto sekali unggah, masing-masing 3 MB (JPG, PNG, WebP).</div>
                @error('foto') <div class="error">{{ $message }}</div> @enderror
                @if ($errors->has('foto.*')) <div class="error">{{ $errors->first('foto.*') }}</div> @endif
            </div>

            <div class="field @error('judul') has-error @enderror">
                <label for="judul">Keterangan (opsional)</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" maxlength="80">
                <div class="hint">Contoh: Dapur bersama. Keterangan ini dipakai untuk semua foto yang diunggah sekaligus.</div>
                @error('judul') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Unggah foto</button>
            </div>
        </form>
    </div>

    <div class="kamar-card" style="margin-top:20px">
        <h2 style="font-size:1.05rem;margin-bottom:14px">Foto saat ini ({{ $fotos->count() }})</h2>

        <style>
            .foto-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:14px; }
            .foto-item { border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff; }
            .foto-item img { width:100%; height:110px; object-fit:cover; display:block; }
            .foto-cap { padding:8px 10px 0; font-size:.8rem; color:#64748b; min-height:26px; }
            .foto-aksi { padding:8px; }
            .foto-aksi button { width:100%; padding:6px; border:1px solid #fecaca; background:#f8fafc; color:#b91c1c; border-radius:8px; font:inherit; font-size:.8rem; cursor:pointer; }
            .foto-aksi button:hover { background:#fef2f2; }
        </style>

        @if ($fotos->isEmpty())
            <p style="color:#64748b">Belum ada foto. Unggah foto pertama lewat formulir di atas.</p>
        @else
            <div class="foto-grid">
                @foreach ($fotos as $f)
                    <div class="foto-item">
                        <img src="{{ $f->url }}" alt="{{ $f->judul ?: 'Foto galeri' }}" loading="lazy">
                        <div class="foto-cap">{{ $f->judul }}</div>
                        <div class="foto-aksi">
                            <form action="{{ route('admin.galeri.destroy', $f) }}" method="POST"
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection