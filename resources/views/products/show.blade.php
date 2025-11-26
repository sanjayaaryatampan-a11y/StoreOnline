@extends('layout.app')

@section('content')

<style>
.detail-container{
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.09);
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.detail-image{
    width: 360px;
    height: 360px;
    object-fit: cover;
    border-radius: 12px;
    border: 2px solid #e1e1e1;
}

.detail-info{
    flex: 1;
}

.detail-info h2{
    font-size: 28px;
    margin-bottom: 8px;
    color: #2c3e50;
    font-weight: 700;
}

.detail-info .price{
    font-size: 22px;
    font-weight: bold;
    color: #27ae60;
    margin: 10px 0;
}

.detail-info .stok{
    margin: 8px 0;
    font-size: 16px;
}

.detail-info p{
    line-height: 1.6;
    color: #555;
}

.btn-back{
    display:inline-block;
    padding:10px 16px;
    background:#3498db;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    margin-bottom:20px;
    transition:0.2s;
}

.btn-back:hover{
    background:#2980b9;
}

.btn-cart{
    display:inline-block;
    padding:12px 16px;
    background:#e67e22;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    margin-top:20px;
    transition:0.2s;
}

.btn-cart:hover{
    background:#d35400;
}
</style>

<a href="{{ route('home') }}" class="btn-back">← Kembali ke Beranda</a>

@if(session('success'))
    <div style="background:#27ae60; color:white; padding:12px 20px; border-radius:8px; margin-bottom:20px; text-align:center;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#e74c3c; color:white; padding:12px 20px; border-radius:8px; margin-bottom:20px; text-align:center;">
        {{ session('error') }}
    </div>
@endif

<div class="detail-container">

    <img src="{{ asset('storage/' . $product->gambar) }}" class="detail-image" alt="{{ $product->nama }}">

    <div class="detail-info">
        <h2>{{ $product->nama }}</h2>

        <div class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>

        <div class="stok">
            <strong>Stok:</strong> {{ $product->stok }}
        </div>

        <p>
            <strong>Kategori:</strong>
            {{ $product->category->nama ?? 'Tanpa kategori' }}
        </p>

        <p style="margin-top: 15px;">
            {{ $product->deskripsi }}
        </p>

        @auth
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button class="btn-cart" type="submit">Tambah ke Keranjang</button>
            </form>
        @endauth
    </div>

</div>

@endsection
