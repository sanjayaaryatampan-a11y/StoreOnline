@extends('layout.app')
@section('content')
<div class="card">
    <h3>Selamat datang, {{ auth()->user()->nama }}</h3>
    <p>Lihat produk dan tambahkan ke keranjang.</p>
</div>

<div class="card">
    <h4>Daftar Produk</h4>
    <div style="display:flex;flex-wrap:wrap;gap:12px">
        @foreach($products as $p)
        <div class="card" style="width:220px">
            @if($p->gambar)
                <img src="{{ asset('storage/'.$p->gambar) }}" class="product">
            @endif
            <b>{{ $p->nama }}</b><br>
            Rp {{ number_format($p->harga) }}<br>
            Stok: {{ $p->stok }}<br><br>
            <form action="{{ route('cart.store',$p->id) }}" method="POST">
                @csrf
                <button class="btn btn-primary" type="submit">Tambah ke Keranjang</button>
            </form>
        </div>
        @endforeach
    </div>
</div>

<div class="card">
    <h4>Keranjang</h4>
    @if($cartItems->isEmpty())
        <i>Keranjang kosong</i>
    @else
        <table>
            <tr><th>Produk</th><th>Jumlah</th><th>Aksi</th></tr>
            @foreach($cartItems as $item)
            <tr>
                <td>{{ $item->product->nama }}</td>
                <td>
                    <form action="{{ route('cart.update',$item) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" style="width:60px">
                        <button class="btn btn-primary" type="submit">Update</button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('cart.destroy',$item) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    @endif
</div>
@endsection
