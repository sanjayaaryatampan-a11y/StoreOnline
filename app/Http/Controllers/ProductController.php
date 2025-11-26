<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
public function __construct()
{
    $this->middleware('auth');
    $this->middleware(function($request, $next){
        if(auth()->user()->role !== 'admin'){
            abort(403,'Hanya admin yang bisa mengakses halaman ini');
        }
        return $next($request);
    })->except(['index','show']); // index/show bisa diakses customer
}


    // Index
    public function index(){
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    // Create form
public function create()
{
    $categories = Category::all();          // penting
    $products   = Product::with('category')->get(); // untuk tabel

    return view('products.create', compact('categories', 'products'));
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'category_id' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    // upload gambar
    $gambarPath = null;
    if($request->hasFile('gambar')){
        $gambarPath = $request->file('gambar')->store('products', 'public');
    }

    Product::create([
        'nama' => $request->nama,
        'category_id' => $request->category_id,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'stok' => $request->stok,
        'gambar' => $gambarPath
    ]);

    return redirect()->route('products.create')->with('success', 'Produk berhasil ditambahkan!');
}



    // Show detail
    public function show(Product $product){
        return view('products.show', compact('product'));
    }

    // Edit form
    public function edit(Product $product){
        return view('products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, Product $product){
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if($request->file('gambar')){
            if($product->gambar && Storage::exists('public/'.$product->gambar)){
                Storage::delete('public/'.$product->gambar);
            }
            $product->gambar = $request->file('gambar')->store('products','public');
        }

        $product->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()->route('products.index')->with('success','Produk berhasil diupdate');
    }

    // Delete product
    public function destroy(Product $product){
        if($product->gambar && Storage::exists('public/'.$product->gambar)){
            Storage::delete('public/'.$product->gambar);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success','Produk berhasil dihapus');
    }
}
