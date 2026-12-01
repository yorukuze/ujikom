<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest('created_at')->latest('id')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]);

        $data['kode_produk'] = $data['kode_produk'] ?? '';
        $data['nama_produk'] = $data['nama_produk'] ?? '';
        $data['kategori'] = $data['kategori'] ?? 'Lainnya';
        $data['harga'] = max(0, (int) ($data['harga'] ?? 0));
        $data['stok'] = max(0, (int) ($data['stok'] ?? 0));

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return redirect()->route('products.edit', $product);
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->only([
            'kode_produk',
            'nama_produk',
            'kategori',
            'harga',
            'stok',
            'deskripsi',
        ]);

        $data['kode_produk'] = $data['kode_produk'] ?? '';
        $data['nama_produk'] = $data['nama_produk'] ?? '';
        $data['kategori'] = $data['kategori'] ?? 'Lainnya';
        $data['harga'] = max(0, (int) ($data['harga'] ?? 0));
        $data['stok'] = max(0, (int) ($data['stok'] ?? 0));

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
