<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class HomeController extends Controller {
    public function index(){
   $products = Product::all(); // ambil semua produk
    return view('home', compact('products'));

        if($user->isAdmin()){
            // Admin: tampil tabel produk kosong (admin bisa tambah/edit/delete)
            $products = Product::with('category')->get();
            return view('home.admin', compact('products'));
        } else {
            // Customer: list produk & keranjang singkat
            $products = Product::with('category')->where('stok','>',0)->get();
            $cartItems = $user->cartItems()->with('product')->get();
            return view('home.customer', compact('products','cartItems'));
        }
    }
}
