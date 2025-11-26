@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<style>
/* ---------- small local styles for edit page ---------- */
.page-title{
    font-size:24px;
    font-weight:700;
    margin-bottom:12px;
    color:#2c3e50;
}

.btn-back{
    display:inline-block;
    padding:8px 14px;
    background:#6c757d;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:18px;
    font-size:14px;
}
.btn-back:hover{background:#5a6268;}

.card{
    background:#fff;
    padding:22px;
    border-radius:10px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    margin-bottom:24px;
}

label{display:block;margin-bottom:6px;font-weight:600;color:#34495e;}
input, textarea, select{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #d0d7de;
    margin-bottom:14px;
    font-size:15px;
}
.input-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:720px){ .input-row{grid-template-columns:1fr;} }

.img-current{
    width:110px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #e1e4e8;
}

/* action buttons */
.btn-primary{
    background:linear-gradient(135deg,#3498db,#2980b9);
    color:#fff;padding:11px 16px;border-radius:8px;border:none;font-weight:700;cursor:pointer;
}
.btn-primary:hover{opacity:0.95;}
.btn-danger{
    background:#e74c3c;color:#fff;padding:11px 16px;border-radius:8px;border:none;cursor:pointer;
}

/* small helper */
.field-note{font-size:13px;color:#7f8c8d;margin-top:-8px;margin-bottom:12px;}
.error-box{background:#ffefef;color:#c0392b;padding:10px;border-radius:6px;margin-bottom:12px;}
</style>

<a href="{{ route('products.index') }}" class="btn-back">← Kembali</a>

<h1 class="page-title">Edit Produk</h1>

<div class="card">
    @if($errors->any())
        <div class="error-box">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nama">Nama Produk</label>
        <input id="nama" name="nama" value="{{ old('nama', $product->nama) }}" required>

        <div class="input-row">
            <div>
                <label for="category">Kategori</label>
                <select id="category" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="harga">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" value="{{ old('harga', $product->harga) }}" required>
            </div>
        </div>

        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>

        <div class="input-row">
            <div>
                <label for="stok">Stok</label>
                <input id="stok" name="stok" type="number" value="{{ old('stok', $product->stok) }}" required>
            </div>

            <div>
                <label>Gambar Saat Ini</label>
                <div>
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="Gambar" class="img-current">
                    @else
                        <div style="width:110px;height:110px;display:flex;align-items:center;justify-content:center;border-radius:8px;border:1px solid #e1e4e8;color:#7f8c8d;">
                            No Image
                        </div>
                    @endif
                </div>
                <div class="field-note">Jika ingin mengganti gambar, pilih file baru di bawah.</div>
            </div>
        </div>

        <label for="gambar">Upload Gambar Baru (opsional)</label>
        <input id="gambar" type="file" name="gambar" accept="image/*">

        <div style="display:flex;gap:10px;margin-top:12px;">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>

            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Hapus Produk</button>
            </form>
        </div>
    </form>
</div>

{{-- optional: preview small table of other products (or keep empty) --}}
@if(isset($products) && $products->count())
    <h2 style="margin-bottom:10px;color:#2c3e50;">Produk Lainnya</h2>
    <div style="overflow:auto;background:#fff;padding:14px;border-radius:10px;box-shadow:0 6px 18px rgba(0,0,0,0.04);">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f5f8fb;">
                    <th style="text-align:left;padding:10px;">Gambar</th>
                    <th style="text-align:left;padding:10px;">Nama</th>
                    <th style="text-align:left;padding:10px;">Harga</th>
                    <th style="text-align:left;padding:10px;">Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $p)
                <tr>
                    <td style="padding:10px;">
                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                        @else - @endif
                    </td>
                    <td style="padding:10px;">{{ $p->nama }}</td>
                    <td style="padding:10px;">Rp {{ number_format($p->harga,0,',','.') }}</td>
                    <td style="padding:10px;">{{ $p->stok }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
