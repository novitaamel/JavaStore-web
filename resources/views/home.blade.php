@extends('layouts.app')

@section('content')

<section 
    x-data="{ current: 0, banners: ['1.png', '2.png', '3.png', '4.png', '5.png'] }"
    x-init="setInterval(() => { current = (current + 1) % banners.length }, 4000)"
    class="relative w-full overflow-hidden bg-white -mt-4">

    <div 
        class="flex transition-transform duration-700 ease-in-out"
        :style="'transform: translateX(-' + (current * 100) + '%)'">
        <template x-for="banner in banners">
            <div class="w-full flex-shrink-0">

                <img 
                    :src="'/images/' + banner"
                    class="w-full h-[463px] object-contain bg-white">

            </div>
        </template>
    </div>

    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex space-x-3">
        <template x-for="(banner, index) in banners">
            <div 
                class="w-3 h-3 rounded-full cursor-pointer transition"
                :class="current === index ? 'bg-green-600' : 'bg-white border border-gray-500'"
                @click="current = index"
            ></div>
        </template>
    </div>

</section>

<section class="pt-12 pb-4 px-16 bg-white text-center">
    <div class="grid grid-cols-4 gap-8">
        <div>
            <img src="{{ asset('icons/bakery.svg') }}" class="mx-auto mb-4 w-10">
            <h3 class="font-['Playfair_Display']">Bakery</h3>
            <p class="font-['Poppins'] text-sm text-gray-600">Salah satu distributor
            aneka roti hajatan terlengkap
            dan terpercaya </p>
        </div>

        <div>
            <img src="{{ asset('icons/undangan.svg') }}" class="mx-auto mb-4 w-10">
            <h3 class="font-['Playfair_Display']">Undangan</h3>
            <p class="font-['Poppins'] text-sm text-gray-600">Salah satu penyedia undangan 
            untuk segala acara 
            dengan harga terjangkau</p>
        </div>

        <div>
            <img src="{{ asset('icons/hantaran.svg') }}" class="mx-auto mb-4 w-10">
            <h3 class="font-['Playfair_Display']">Hantaran</h3>
            <p class="font-['Poppins'] text-sm text-gray-600">Pusat paket hantaran
            atau seserahan sesuai 
            kebutuhan pelanggan</p>
        </div>

        <div>
            <img src="{{ asset('icons/souvenir.svg') }}" class="mx-auto mb-4 w-10">
            <h3 class="font-['Playfair_Display']">Souvenir</h3>
            <p class="font-['Poppins'] text-sm text-gray-600">tersedia berbagai macam
            souvenir untuk berbagai acara</p>
        </div>
    </div>

    <div class="flex justify-center mt-6">
        <a href="{{ route('produk.index') }}"
           class="font-['Poppins'] bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
           Lihat Produk >>
        </a>
    </div>
</section>

@endsection
