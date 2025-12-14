@extends('layouts.app')

@section('content')

<div class="px-10 mt-6">
    <a href="{{ route('produk.index') }}"
       class="font-['Poppins'] inline-flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-700">

        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
             stroke-width="2" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div class="font-['Playfair_Display']px-10 mt-10 mb-6 flex items-center justify-between">
    <h2 class="font-['Playfair_Display']text-xl font-semibold text-gray-800">
        {{ $judul }}
    </h2>
    <a href="https://wa.me/6287755151000"
       class="font-['Poppins'] bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 flex items-center gap-2">
        <span>Chat Admin</span>
        <img src="{{ asset('images/whatsapp.png') }}" class="w-10 h-10" alt="WA">
    </a>
</div>

<section class="px-10">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        @foreach($produk as $item)
        <div class="bg-white rounded-xl shadow-md p-4 text-center">

            <img src="{{ asset($item->image) }}"
                 class="h-32 w-full object-cover rounded-lg">

            <p class="font-['Poppins'] mt-3 font-semibold text-gray-800">
                Rp{{ number_format($item->price, 0, ',', '.') }}
            </p>

            <a href="{{ route('produk.detail', [$kategori, $item->id]) }}"
                class="font-['Poppins'] text-green-700 mt-1 inline-block hover:underline">
                Detail
            </a>
        </div>
        @endforeach

        @if(session('is_admin'))
        <a href="{{ route('produk.tambah') }}?kategori={{ $kategori }}&sub={{ request()->slug ?? '' }}"
        class="bg-white border-2 border-dashed border-gray-400 rounded-xl 
                flex flex-col items-center justify-center p-6 hover:bg-gray-50">
            <img src="https://cdn-icons-png.flaticon.com/512/32/32339.png"
                class="w-12 opacity-60 mb-2">
            <span class="font-['Poppins'] text-gray-600">Tambah Produk</span>
        </a>
        @endif

    </div>
</section>

<section class="mt-10 px-8 py-10 bg-white rounded-xl shadow-md mb-10 max-w-5xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
        <div class="flex justify-center">
            <img src="{{ asset('images/konsultasi.png') }}"
                 alt="Konsultasi"
                 class="w-3/4 md:w-2/3 rounded-lg">
        </div>
        <div class="space-y-4">
            <h3 class="font-['Poppins'] text-xl font-semibold text-gray-800">
                Konsultasikan Kebutuhan Anda dan Datang Langsung ke Store Kami
            </h3>
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/lokasi.png') }}"
                     alt="Lokasi"
                     class="w-1/2 rounded-lg shadow">
            </div>
            <h4 class="font-['Poppins'] text-base font-light text-gray-700 leading-relaxed">
                Perum Griya Anugerah, No.14-15 Blok A, Jl. KH. Bisri Syansuri, 
                Denanyar Selatan, Denanyar, Kec. Jombang, Kabupaten Jombang, 
                Jawa Timur 61416
            </h4>
        </div>
    </div>
</section>

@endsection
