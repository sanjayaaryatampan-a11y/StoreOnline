@extends('layout.app')

@section('content')

<style>
/* GRID PRODUK */
.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:22px;
    margin-top:20px;
}

/* CARD PRODUK */
.card-product{
    background:#fff;
    border-radius:14px;
    padding:14px;
    box-shadow:0 6px 18px rgba(0,0,0,0.10);
    transition:0.25s;
}
.card-product:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 24px rgba(0,0,0,0.15);
}

/* GAMBAR */
.card-product img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

/* TEXT */
.p-name{
    font-size:18px;
    font-weight:700;
    margin:10px 0 4px;
    color:#2c3e50;
}
.p-category{
    font-size:14px;
    color:#7f8c8d;
    margin-bottom:6px;
}
.p-price{
    font-size:17px;
    font-weight:700;
    color:#1ABC9C;
    margin-bottom:4px;
}
.p-stock{
    font-size:14px;
    color:#555;
    margin-bottom:8px;
}

/* BUTTON DETAIL */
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
.btn-detail:hover{
    opacity:0.9;
}
</style>

<h1 style="font-size:26px;font-weight:700;">Produk Terbaru</h1>

<div class="product-grid">

    @foreach($products as $product)
        <div class="card-product">

            {{-- GAMBAR --}}
            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}">
            @else
                <img src="storage/app/public/sepatu olahraga.jpeg">
            @endif

            <div class="p-name">{{ $product->nama }}</div>
            <div class="p-category">{{ $product->category->nama ?? 'Tanpa Kategori' }}</div>
            <div class="p-price">Rp {{ number_format($product->harga,0,',','.') }}</div>
            <div class="p-stock">Stok: {{ $product->stok }}</div>

            <a href="{{ route('products.show', $product->id) }}" class="btn-detail">Detail</a>
        </div>
    @endforeach

</div>

@endsection
