@extends('layout.app')
@section('content')
<div class="card">
    <h3>Dashboard Admin</h3>
    <p>Di sini admin bisa menambah/edit/hapus produk.</p>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
</div>

<div class="card">
    <h4>Daftar Produk</h4>
    <table>
        <tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        @foreach($products as $p)
        <tr>
            <td>
                @if($p->gambar)
                    <img src="{{ asset('storage/'.$p->gambar) }}" class="product">
                @endif
            </td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->category->nama ?? '-' }}</td>
            <td>Rp {{ number_format($p->harga) }}</td>
            <td>{{ $p->stok }}</td>
            <td>
                <a href="{{ route('products.edit',$p) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('products.destroy',$p) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit" onclick="return confirm('Hapus produk?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
