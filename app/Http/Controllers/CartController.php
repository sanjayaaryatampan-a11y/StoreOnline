<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
public function index()
{
    // Ambil cart dari session
    $cart = session('cart', []); // ← JANGAN HAPUS BAGIAN [] INI!

    // Hitung total
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['harga'] * $item['qty'];
    }

    return view('customer.cart', compact('cart', 'total'));
}


    public function store(Request $request, Product $product){
        $user = Auth::user();

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
            'product_id' => $product->id
        ],[
            'jumlah' => 1
        ]);

        if(!$cart->wasRecentlyCreated){
            $cart->increment('jumlah');
        }

        return back()->with('success','Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, Cart $cart){
        $request->validate(['jumlah'=>'required|integer|min:1']);
        $cart->update(['jumlah'=>$request->jumlah]);
        return back()->with('success','Jumlah diupdate');
    }

public function destroy($id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        unset($cart[$id]); // hapus item dari keranjang
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang');
}
    // menambahkan produk ke keranjang
public function add(Request $request, $id)
{
    $product = Product::find($id);
    if(!$product) return redirect()->back()->with('error', 'Produk tidak ditemukan');

    $cart = session()->get('cart', []);

    if(isset($cart[$id])){
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            "id" => $product->id,
            "nama" => $product->nama,
            "harga" => $product->harga,
            "gambar" => $product->gambar,
            "qty" => 1
        ];
    }

    session()->put('cart', $cart);

    // Flash message sukses
    return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
}


}
