<x-app-layout>
    {{-- Hero Section --}}
    <section class="bg-white dark:bg-gray-900">
        <div class="container mx-auto px-6 py-20 text-center">
            <div class="mx-auto max-w-lg">
                {{-- Menggunakan font Poppins --}}
                <h1 class="text-4xl font-poppins font-bold text-stone-800 dark:text-white md:text-5xl">Warung Makan Sederhana</h1>
                <p class="mt-6 text-gray-600 dark:text-gray-300">Nikmati aneka masakan rumahan dengan cita rasa istimewa, dibuat dari bahan-bahan segar pilihan.</p>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-6 py-12">
    {{-- FORM PENCARIAN --}}
    <form action="{{ route('home') }}" method="GET" class="mb-12 max-w-lg mx-auto">
        <div class="flex items-center border-2 border-brand-primary rounded-full overflow-hidden">
            <input type="text" name="search" placeholder="Cari masakan favoritmu..." class="w-full px-6 py-3 border-none focus:ring-0" value="{{ request('search') }}">
            <button type="submit" class="bg-brand-primary text-white px-6 py-3 hover:bg-opacity-90 transition-colors">
                Cari
            </button>
        </div>
    </form>

    {{-- Menampilkan hasil pencarian jika ada --}}
    @if (request('search'))
        <h2 class="text-3xl font-poppins font-bold text-stone-800 mb-8">
            Hasil pencarian untuk: "<span class="text-brand-accent">{{ request('search') }}</span>"
        </h2>
    @endif

    <div class="container mx-auto px-6 py-12">
        {{-- Best Seller Section --}}
    @if (!request()->filled('search'))
        <h2 class="text-3xl font-poppins font-bold text-stone-800 mb-8">Menu Terlaris Kami</h2>
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($bestSellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif

        {{-- All Products Section --}}
        <h2 class="text-3xl font-poppins font-bold text-stone-800 mt-16 mb-8">Semua Menu</h2>
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        {{-- Pagination Links --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>

</x-app-layout>