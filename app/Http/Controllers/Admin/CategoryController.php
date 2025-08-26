<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua kategori, urutkan dari yang terbaru, dan gunakan pagination
        $categories = Category::latest()->paginate(10);
    
        // Tampilkan view dan kirim data categories ke dalamnya
        return view('admin.categories.index', compact('categories'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);
    
        // Buat kategori baru
        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);
    
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.categories.index')->with('success', 'Kategori baru berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        // Tampilkan view edit dan kirim data kategori yang ingin diedit
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // Validasi input
        $validated = $request->validate([
            // Rule unique diabaikan untuk ID kategori saat ini
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);
    
        // Update data kategori
        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);
    
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
{
    // Hapus kategori dari database
    $category->delete();

    // Redirect ke halaman index dengan pesan sukses
    return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
}
}
