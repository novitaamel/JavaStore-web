@extends('layouts.app')

@section('content')
<div class="text-center mt-8">
    <h2 class="font-['Playfair_Display']">Temukan Barang yang Anda Cari</h2>
    <p class="font-['Playfair_Display'] font-semibold text-gray-800 mt-2">
        Berdasarkan Kategori Pilihan Kebutuhan Anda
    </p>
</div>

<section class="mt-10 bg-[#cde3cc] px-10 py-10">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-['Playfair_Display'] font-semibold text-gray-800">Bakery</h3>
        <a href="{{ route('produk.lihat', 'bakery') }}" 
           class="font-['Poppins'] bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">Lihat Semua</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($bakery as $item)
        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($item->image) }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Poppins'] mt-3 font-semibold">Rp{{ number_format($item->price,0,',','.') }}</p>

            <a href="{{ route('produk.detail', ['bakery', $item->id]) }}" 
               class="font-['Poppins'] text-green-700 mt-1 hover:underline">Detail</a>
        </div>
        @endforeach
    </div>
</section>

<section class="mt-10 bg-[#e3e8dc] px-10 py-10">
    <div class="flex justify-between items-center mb-6">
        <h3 class="font-['Playfair_Display'] font-semibold text-gray-800">Hantaran</h3>
        <a href="{{ route('produk.lihat', 'hantaran') }}" 
           class="font-['Poppins'] bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">Lihat Semua</a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($hantaran as $item)
        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($item->image) }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Poppins'] mt-3 font-semibold">Rp{{ number_format($item->price,0,',','.') }}</p>

            <a href="{{ route('produk.detail', ['hantaran', $item->id]) }}" 
               class="font-['Poppins'] text-green-700 mt-1 hover:underline">Detail</a>
        </div>
        @endforeach
    </div>
</section>

<section class="mt-10 bg-[#cde3cc] px-10 py-10">
    <h3 class="font-['Playfair_Display'] font-semibold text-gray-800 mb-6">Undangan</h3>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($undanganUT->image ?? 'images/default.jpg') }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Playfair_Display'] mt-3 font-semibold">Undangan Ulang Tahun</p>
            <a href="{{ route('produk.lihat', 'undangan_ulangtahun') }}" 
               class="font-['Poppins'] text-green-700 hover:underline">Lihat</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($undanganHJ->image ?? 'images/default.jpg') }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Playfair_Display'] mt-3 font-semibold">Undangan Hajatan</p>
            <a href="{{ route('produk.lihat', 'undangan_hajatan') }}" 
               class="font-['Poppins'] text-green-700 hover:underline">Lihat</a>
        </div>

    </div>
</section>

<section class="mt-10 bg-[#e3e8dc] px-10 py-10 mb-20">
    <h3 class="font-['Playfair_Display'] font-semibold text-gray-800 mb-6">Souvenir</h3>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($souvenirHJ->image ?? 'images/default.jpg') }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Playfair_Display'] mt-3 font-semibold">Souvenir Hajatan</p>
            <a href="{{ route('produk.lihat', 'souvenir_hajatan') }}" 
               class="font-['Poppins'] text-green-700 hover:underline">Lihat</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($souvenirLB->image ?? 'images/default.jpg') }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Playfair_Display'] mt-3 font-semibold">Souvenir Lembaga</p>
            <a href="{{ route('produk.lihat', 'souvenir_lembaga') }}" 
               class="font-['Poppins'] text-green-700 hover:underline">Lihat</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-4 text-center">
            <img src="{{ asset($souvenirCS->image ?? 'images/default.jpg') }}" class="h-32 w-full object-cover rounded-lg">
            <p class="font-['Playfair_Display'] mt-3 font-semibold">Souvenir Custom</p>
            <a href="{{ route('produk.lihat', 'souvenir_custom') }}" 
               class="font-['Poppins'] text-green-700 hover:underline">Lihat</a>
        </div>

    </div>
</section>

@endsection
