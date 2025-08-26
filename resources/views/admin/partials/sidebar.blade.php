<div class="p-4 bg-stone-900">
    <h2 class="text-xl font-poppins font-bold">Admin Warung</h2>
</div>

<nav class="mt-5 text-sm font-medium">
    {{-- Logika untuk link aktif: jika route saat ini adalah 'admin.dashboard', tambahkan class 'bg-stone-700' --}}
    <a href="{{ route('admin.dashboard') }}" 
       class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.dashboard') ? 'bg-stone-700' : '' }}">
        Dashboard
    </a>
    <a href="{{ route('admin.categories.index') }}" 
       class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.categories.*') ? 'bg-stone-700' : '' }}">
        Kategori
    </a>
    <a href="{{ route('admin.products.index') }}" 
       class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.products.*') ? 'bg-stone-700' : '' }}">
        Produk
    </a>
    <a href="{{ route('admin.orders.index') }}" 
       class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.orders.*') ? 'bg-stone-700' : '' }}">
        Pesanan
    </a>
    <a href="{{ route('admin.reports.index') }}" 
        class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.reports.*') ? 'bg-stone-700' : '' }}">
        Laporan Keuangan
    </a>

     <a href="{{ route('admin.users.index') }}" 
        class="block py-2.5 px-4 rounded transition duration-200 hover:bg-stone-700 {{ request()->routeIs('admin.users.*') ? 'bg-stone-700' : '' }}">
        Users
    </a>

    <div class="absolute bottom-0 w-full">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left block py-2.5 px-4 rounded-none transition duration-200 hover:bg-red-700 hover:text-white">
                Logout
            </button>
        </form>
    </div>
</nav>