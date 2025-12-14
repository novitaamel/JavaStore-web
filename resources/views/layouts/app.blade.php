<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Java Store' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>

<body class="bg-[#e8f0e8] font-sans">

    <header class="flex justify-between items-center px-10 py-6 bg-[#e8f0e8]">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" class="w-30 rounded-full">
        </div>

        <nav class="font-['Poppins'] flex space-x-10 text-gray-700 font-medium">

            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-green-700 font-bold' : 'hover:text-green-700' }}">
               Home
            </a>

            <a href="{{ route('produk.index') }}"
               class="{{ request()->routeIs('produk.*') ? 'text-green-700 font-bold' : 'hover:text-green-700' }}">
               Produk
            </a>

            <a href="{{ route('pemesanan') }}"
               class="{{ request()->routeIs('pemesanan') ? 'text-green-700 font-bold' : 'hover:text-green-700' }}">
               Cara Pemesanan
            </a>

            <a href="{{ route('tentang') }}"
               class="{{ request()->routeIs('tentang') ? 'text-green-700 font-bold' : 'hover:text-green-700' }}">
               Tentang Kami
            </a>
        </nav>

    @if(!session('is_admin'))
        <a href="{{ route('login') }}"
        class="font-['Poppins'] bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
        Login
        </a>
    @endif

    @if(session('is_admin'))
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="font-['Poppins'] bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            Logout ({{ session('username') }})
        </button>
    </form>
    @endif

    </header>

    <main>
        @yield('content')
    </main>

    <footer class="flex justify-between items-center px-10 py-8 bg-[#d8e4d8] text-gray-700">
        <div>
            <img src="{{ asset('images/logo.png') }}" class="w-30 rounded-full">
        </div>

        <div class="text-center">
            <h3 class="font-['Poppins'] font-semibold text-lg mb-2">More Info</h3>
            <p>ig : <a href="https://www.instagram.com/galerijavastore.id" class="text-green-700 hover:underline"> @galerijavastore.id</a></p>
            <p>maps : <a href="https://maps.app.goo.gl/RG9Dok6iukDeNH4T9" class="text-green-700 hover:underline">galeri java store</a></p>
            <p>email : <a href="mailto:galerijavastore@gmail.com" class="text-green-700 hover:underline">galerijavastore@gmail.com</a></p>
        </div>

        <div>
           <a href="https://shopee.co.id/galerijavastore_?entryPoint=ShopBySearch&searchKeyword=galerijavastore_" target="_blank" class="hover:opacity-80 transition">
            <img src="/images/logo_shopee.png" alt="Shopee Java Store" class="w-25 h-25"></a>
        </div>
    </footer>

</body>
</html>
