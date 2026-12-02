@extends('layouts.app')

@section('content')

@include('kamar.form-style')

<div class="kamar-page">

    <div class="kamar-head">
        <h1>Edit Kamar</h1>
        <p>Perbarui data kamar {{ $kamar->nomor_kamar }}.</p>
    </div>

    <div class="kamar-card">
        <form action="{{ route('kamar.update', $kamar->id) }}"
            method="POST"
            enctype="multipart/form-data">
        <div class="field @if($errors->has('foto') || $errors->has('foto.*')) has-error @endif">
            <label for="foto">Tambah foto</label>
            <input type="file" id="foto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple>
            <div class="hint">Total maksimal 8 foto per kamar, masing-masing 3 MB (JPG, PNG, WebP).</div>
            @error('foto') <div class="error">{{ $message }}</div> @enderror
            @if ($errors->has('foto.*')) <div class="error">{{ $errors->first('foto.*') }}</div> @endif
        </div>    
        @csrf
            @method('PUT')

            <div class="field @error('nomor_kamar') has-error @enderror">
                <label for="nomor_kamar">Nomor kamar</label>
                <input type="text" id="nomor_kamar" name="nomor_kamar"
                       value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
                @error('nomor_kamar') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field @error('harga') has-error @enderror">
                <label for="harga">Harga</label>
                <div class="input-prefix">
                    <span>Rp</span>
                    <input type="number" id="harga" name="harga" min="0"
                           value="{{ old('harga', $kamar->harga) }}" required>
                </div>
                @error('harga') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field @error('fasilitas') has-error @enderror">
                <label for="fasilitas">Fasilitas</label>
                <textarea id="fasilitas" name="fasilitas">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                <div class="hint">Contoh: AC, kamar mandi dalam, WiFi.</div>
                @error('fasilitas') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field @error('status') has-error @enderror">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @foreach(['kosong' => 'Kosong', 'terisi' => 'Terisi', 'perbaikan' => 'Perbaikan'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $kamar->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
        @if ($kamar->fotos->isNotEmpty())
        <div class="kamar-card" style="margin-top:20px">
            <h2 style="font-size:1.05rem;margin-bottom:14px">Foto saat ini ({{ $kamar->fotos->count() }})</h2>

            <style>
                .foto-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:14px; }
                .foto-item { position:relative; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; background:#fff; }
                .foto-item img { width:100%; height:110px; object-fit:cover; display:block; }
                .foto-sampul { position:absolute; top:8px; left:8px; background:#2563eb; color:#fff; font-size:.72rem; font-weight:700; padding:2px 10px; border-radius:999px; }
                .foto-aksi { display:flex; flex-direction:column; gap:6px; padding:8px; }
                .foto-aksi button { width:100%; padding:6px; border:1px solid #cbd5e1; background:#f8fafc; border-radius:8px; font:inherit; font-size:.8rem; cursor:pointer; }
                .foto-aksi button:hover { background:#eff6ff; }
                .foto-aksi button.bahaya { color:#b91c1c; border-color:#fecaca; }
                .foto-aksi button.bahaya:hover { background:#fef2f2; }
            </style>

            <div class="foto-grid">
                @foreach ($kamar->fotos as $f)
                    <div class="foto-item">
                        <img src="{{ $f->url }}" alt="Foto kamar {{ $kamar->nomor_kamar }}" loading="lazy">
                        @if ($f->is_sampul)<span class="foto-sampul">Sampul</span>@endif

                        <div class="foto-aksi">
                            @unless ($f->is_sampul)
                                <form action="{{ route('kamar.foto.sampul', [$kamar, $f]) }}" method="POST">
                                    @csrf
                                    <button type="submit">Jadikan sampul</button>
                                </form>
                            @endunless

                            <form action="{{ route('kamar.foto.hapus', [$kamar, $f]) }}" method="POST"
                                onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bahaya">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

</div>

@endsection
