<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil produk dengan relasi kategori-nya (untuk menghindari N+1 problem)
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua kategori untuk ditampilkan di form
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_best_seller' => 'sometimes|boolean',
        ]);
    
        // 2. Siapkan data
        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name);
        $data['is_best_seller'] = $request->has('is_best_seller');
    
        // 3. Proses upload gambar
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }
    
        // 4. Buat produk
        Product::create($data);
    
        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();
        // Kirim data produk dan kategori ke view edit
        return view('admin.products.edit', compact('product', 'categories'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Gambar tidak wajib diisi saat update
            'is_best_seller' => 'sometimes|boolean',
        ]);
    
        // 2. Siapkan data
        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name);
        $data['is_best_seller'] = $request->has('is_best_seller');
    
        // 3. Cek dan proses gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }
    
        // 4. Update produk
        $product->update($data);
    
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Hapus gambar dari storage
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
    
        // Hapus record produk dari database
        $product->delete();
    
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
