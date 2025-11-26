@extends('layout.app')

@section('title', 'Produk')

@section('content')

<style>
.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:20px;
}

.card-product{
    background:#fff;
    border-radius:14px;
    padding:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    transition:0.2s;
}
.card-product:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 20px rgba(0,0,0,0.12);
}

.card-product img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

.p-name{
    font-size:18px;
    font-weight:700;
    margin:10px 0 6px;
    color:#2c3e50;
}
.p-category{
    font-size:14px;
    color:#7f8c8d;
    margin-bottom:6px;
}
.p-price{
    font-size:16px;
    font-weight:700;
    color:#27ae60;
}
.p-stock{
    font-size:14px;
    color:#555;
    margin-bottom:10px;
}

.btn-detail{
    display:inline-block;
    padding:10px 14px;
    background:linear-gradient(135deg,#3498db,#2980b9);
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}
.btn-detail:hover{ opacity:0.9; }
</style>



<h1 style="font-size:26px;font-weight:700;margin-bottom:18px;color:#34495e;">
    Produk Kami
</h1>

<div class="product-grid">
    @foreach($products as $product)
    <div class="card-product">

        {{-- Gambar produk --}}
        @if($product->gambar)
            <img src="{{ asset('storage/' . $product->gambar) }}">
        @else
            <img src="https://via.placeholder.com/250x180?text=No+Image">
        @endif

        <div class="p-name">{{ $product->nama }}</div>
        <div class="p-category">{{ $product->category->nama ?? '-' }}</div>

        <div class="p-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
        <div class="p-stock">Stok: {{ $product->stok }}</div>

        <a href="{{ route('customer.detail', $product->id) }}" class="btn-detail">Detail</a>
    </div>
    @endforeach
</div>

@endsection
