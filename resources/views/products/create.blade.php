@extends('layout.app')

@section('title', 'Tambah Produk')

@section('content')

<style>
    .page-title{
        font-size:24px;
        font-weight:bold;
        margin-bottom:20px;
        color:#2c3e50;
    }

    .card{
        background:white;
        padding:25px;
        border-radius:10px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
        margin-bottom:30px;
    }

    label{
        font-weight:600;
        margin-top:10px;
        display:block;
        margin-bottom:5px;
    }

    input, textarea, select{
        width:100%;
        padding:12px;
        border-radius:6px;
        border:1px solid #ccc;
        margin-bottom:15px;
        font-size:15px;
    }

    button{
        background:#3498db;
        color:white;
        padding:12px 18px;
        border:none;
        border-radius:6px;
        font-size:16px;
        cursor:pointer;
        transition:0.2s;
    }
    button:hover{
        background:#2980b9;
    }

    /* Tabel Produk */
    table{
        width:100%;
        border-collapse:collapse;
        background:white;
        border-radius:10px;
        overflow:hidden;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    th, td{
        padding:14px;
        border-bottom:1px solid #eee;
        text-align:left;
    }
    th{
        background:#3498db;
        color:white;
        font-weight:600;
        font-size:15px;
    }

    tr:hover{
        background:#f7faff;
    }

    .img-preview{
        width:60px;
        height:60px;
        object-fit:cover;
        border-radius:8px;
        border:1px solid #ddd;
    }

.btn-back{
    display:inline-block;
    padding:8px 14px;
    background:#555;
    color:white;
    text-decoration:none;
    border-radius:6px;
    margin-bottom:15px;
    font-size:14px;
}
.btn-back:hover{
    background:#333;
}
</style>


</style>

<h1 class="page-title">Tambah Produk</h1>
<a href="{{ route('products.index') }}" class="btn-back">← Kembali</a>


<div class="card">
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk</label>
        <input name="nama" value="{{ old('nama') }}" required>

        <label>Kategori</label>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->nama }}</option>
            @endforeach
        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>

        <label>Harga</label>
        <input name="harga" type="number" value="{{ old('harga',0) }}" required>

        <label>Stok</label>
        <input name="stok" type="number" value="{{ old('stok',1) }}" required>

        <label>Gambar Produk</label>
        <input type="file" name="gambar">

        <button type="submit">Simpan Produk</button>
    </form>
</div>

{{-- ============================
    TABEL PRODUK DI BAWAH FORM
============================= --}}
<h2 class="page-title">Daftar Produk</h2>

<table>
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
            <tr>
                <td>
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="img-preview">
                    @else
                        -
                    @endif
                </td>

                <td>{{ $product->nama }}</td>
                <td>{{ $product->category->nama ?? '-' }}</td>
                <td>Rp {{ number_format($product->harga,0,',','.') }}</td>
                <td>{{ $product->stok }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
