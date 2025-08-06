<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Tampilkan semua produk + pencarian & filter (dengan pagination)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category');

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();

        // Query produk + relasi kategori
        $query = Product::with('category');

        // Filter pencarian nama produk atau warna
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                  ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Ambil data terbaru dengan pagination
        $products = $query->orderByDesc('created_at')
                          ->paginate(10)
                          ->withQueryString();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'warna'       => 'required|string|max:50',
            'ukuran'      => 'required|in:M,L,XL',
            'harga'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('products', 'public')
            : null;

        Product::create([
            'nama_produk' => $request->nama_produk,
            'warna'       => $request->warna,
            'ukuran'      => $request->ukuran,
            'harga'       => $request->harga,
            'category_id' => $request->category_id,
            'foto'        => $fotoPath,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Form edit produk
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update produk
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'warna'       => 'required|string|max:50',
            'ukuran'      => 'required|in:M,L,XL',
            'harga'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        $fotoPath = $product->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('products', 'public');
        }

        $product->update([
            'nama_produk' => $request->nama_produk,
            'warna'       => $request->warna,
            'ukuran'      => $request->ukuran,
            'harga'       => $request->harga,
            'category_id' => $request->category_id,
            'foto'        => $fotoPath,
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Hapus produk
     */
    public function destroy(Product $product)
    {
        if ($product->foto && Storage::disk('public')->exists($product->foto)) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}
