@extends('layouts.admin')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Edit Produk</h2>
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nama Produk --}}
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Nama Produk</label>
                <input type="text" name="name" id="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('name', $product->name) }}" required>
            </div>

            {{-- Kategori --}}
            <div class="mb-4">
                <label for="category_id" class="block text-gray-700 font-bold mb-2">Kategori</label>
                <select name="category_id" id="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-bold mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Harga & Stok --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="price" class="block text-gray-700 font-bold mb-2">Harga</label>
                    <input type="number" name="price" id="price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('price', $product->price) }}" required>
                </div>
                <div>
                    <label for="stock" class="block text-gray-700 font-bold mb-2">Stok</label>
                    <input type="number" name="stock" id="stock" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" value="{{ old('stock', $product->stock) }}" required>
                </div>
            </div>

            {{-- Gambar --}}
            <div class="mb-4">
                <label for="image" class="block text-gray-700 font-bold mb-2">Gambar Produk (Kosongkan jika tidak ingin ganti)</label>
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-24 w-24 object-cover">
                </div>
                <input type="file" name="image" id="image" class="shadow border rounded w-full py-2 px-3 text-gray-700">
            </div>

            {{-- Best Seller --}}
            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_best_seller" value="1" class="form-checkbox" {{ $product->is_best_seller ? 'checked' : '' }}>
                    <span class="ml-2">Jadikan Best Seller</span>
                </label>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Perbarui
                </button>
                <a href="{{ route('admin.products.index') }}" class="text-blue-500 hover:text-blue-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection