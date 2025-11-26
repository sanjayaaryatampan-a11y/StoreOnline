@extends('layout.app')

@section('content')
<style>
    .cart-container {
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .cart-title {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 20px;
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    table th, table td {
        padding: 14px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }
    table th {
        background: #f7f7f7;
        font-weight: bold;
    }
    .product-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
    .btn-danger {
        background: #dc3545;
        color: #fff;
        padding: 7px 12px;
        border-radius: 6px;
        text-decoration: none;
    }
    .btn-danger:hover {
        background: #b52a35;
    }
    .btn-primary {
        background: #007bff;
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px;
    }
    .btn-primary:hover {
        background: #0063cc;
    }
    .btn-success {
        background: #28a745;
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px;
    }
    .btn-success:hover {
        background: #1e7f35;
    }
    .total-box {
        text-align: right;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 20px;
    }
    .btn-group {
        display: flex;
        justify-content: space-between;
    }
</style>

<div class="cart-container">
    <h2 class="cart-title">Keranjang Belanja</h2>

    @if(count($cart) == 0)
        <p style="text-align:center; font-size:18px;">Keranjang masih kosong.</p>
    @else

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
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
                    <img src="{{ asset('storage/'.$item['gambar']) }}" class="product-img">
                </td>
                <td>{{ $item['nama'] }}</td>
                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td>{{ $item['qty'] }}</td>
                <td>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                        @csrf
                        <button class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        Total: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="btn-group">
        <a href="{{ route('customer.home') }}" class="btn-primary">← Lanjut Belanja</a>
        <a href="{{ route('checkout') }}" class="btn-success">Checkout</a>
    </div>

    @endif
</div>

@endsection
