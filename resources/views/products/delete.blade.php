<form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
</form>

{{-- Style Tombol Hapus --}}
<style>
    .btn-delete{
        background:#e74c3c;
        color:#fff;
        border:none;
        padding:8px 12px;
        border-radius:6px;
        cursor:pointer;
        transition:0.2s;
        font-size:14px;
    }
    .btn-delete:hover{
        background:#c0392b;
    }
</style>
