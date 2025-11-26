@extends('layout.app')

@section('content')
<style>
    .cart-container {
        max-width: 900px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }

    .cart-title {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-table th, .cart-table td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    .product-img {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #eee;
    }

    .btn-remove {
        background: #e74c3c;
        color: white;
        padding: 6px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-back {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #3498db;
        color: white;
        border-radius: 8px;
        text-decoration: none;
    }

    .total-box {
        text-align: right;
        margin-top: 20px;
        font-size: 20px;
        font-weight: bold;
    }
</style>

@if(session('success'))
    <p style="color:green; text-align:center;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red; text-align:center;">{{ session('error') }}</p>
@endif

<div class="cart-container">
    <h2 class="cart-title">Keranjang Belanja</h2>

    @if(empty($cart))
        <p style="text-align:center; padding:20px;">Keranjang Anda masih kosong.</p>
        <div style="text-align:center;">
            <a class="btn-back" href="{{ route('home') }}">Kembali ke Beranda</a>
        </div>

    @else
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cart as $item)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $item['gambar']) }}" class="product-img">
                        <br>{{ $item['nama'] }}
                    </td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['qty'] }}</td>
                    <td>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.destroy', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-remove">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </div>

        <a class="btn-back" href="{{ route('home') }}">Lanjut Belanja</a>
    @endif
</div>

@endsection
