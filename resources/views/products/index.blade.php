@extends('layout.app')

@section('title', 'Daftar Produk')

@section('content')

<h2 style="margin-bottom: 20px; color:#2c3e50;">Daftar Produk</h2>

<a href="{{ route('products.create') }}"
   style="background:#2ecc71; padding:10px 15px; color:#fff; border-radius:6px; text-decoration:none;">
    + Tambah Produk
</a>

<table style="width:100%; margin-top:20px; border-collapse:collapse;">
    <thead>
        <tr style="background:#3498db; color:white;">
            <th style="padding:10px; border:1px solid #ddd;">Gambar</th>
            <th style="padding:10px; border:1px solid #ddd;">Nama</th>
            <th style="padding:10px; border:1px solid #ddd;">Harga</th>
            <th style="padding:10px; border:1px solid #ddd;">Stok</th>
            <th style="padding:10px; border:1px solid #ddd;">Kategori</th>
            <th style="padding:10px; border:1px solid #ddd;">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($products as $product)
        <tr style="background:white;">
            <td style="padding:10px; border:1px solid #ddd; text-align:center;">
                @if($product->gambar)
                    <img src="{{ asset('storage/gambar/' . $product->gambar) }}"
                         width="70" height="70"
                         style="object-fit:cover; border-radius:5px;">
                @else
                    <span style="color:#7f8c8d;">Tidak ada gambar</span>
                @endif
            </td>

            <td style="padding:10px; border:1px solid #ddd;">
                {{ $product->nama }}
            </td>

            <td style="padding:10px; border:1px solid #ddd;">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </td>

            <td style="padding:10px; border:1px solid #ddd;">
                {{ $product->stok }}
            </td>

            <td style="padding:10px; border:1px solid #ddd;">
                {{ $product->category->nama ?? '-' }}
            </td>

            <td style="padding:10px; border:1px solid #ddd;">
                <a href="{{ route('products.edit', $product->id) }}"
                   style="background:#f1c40f; padding:6px 10px; color:#fff; border-radius:5px; text-decoration:none;">Edit</a>

                <form action="{{ route('products.destroy', $product->id) }}"
                      method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button style="background:#e74c3c; padding:6px 10px; color:#fff; border:none; border-radius:5px; cursor:pointer;">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="6" style="padding:20px; text-align:center; color:#7f8c8d;">
                Belum ada produk.
            </td>
        </tr>
        @endforelse
    </tbody>

</table>

@endsection
