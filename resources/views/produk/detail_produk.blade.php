@extends('layouts.app')

@section('content')

<section class="px-16 py-10">

    <a href="{{ route('produk.lihat', 
        ($kategori === 'undangan' || $kategori === 'souvenir')
            ? $produk->subcategory->slug
            : $kategori
        ) }}"
    class="font-['Poppins'] inline-block bg-gray-300 text-gray-800 px-4 py-2 rounded-lg shadow hover:bg-gray-400 transition">
        ← Kembali
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <div>
            <img src="{{ asset($produk->image) }}"
                 class="w-full rounded-xl shadow-md object-cover">
        </div>

        <div class="space-y-4">

            <div class="flex items-center justify-between">
                <h1 class="font-['Playfair_Display'] text-2xl font-medium text-gray-800">
                    {{ $produk->name }}
                </h1>

                <a href="https://wa.me/6287755151000"
                   class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-xl shadow hover:bg-green-700 transition">
                    <span class="font-['Poppins'] text-base font-medium">Chat Admin</span>
                    <img src="{{ asset('images/whatsapp.png') }}" class="w-10 h-10" alt="WA">
                </a>
            </div>

            <p class="font-['Poppins'] text-lg font-medium">
                Harga :
                <span class="font-['Poppins'] text-green-700">
                    Rp{{ number_format($produk->price, 0, ',', '.') }}
                </span>
            </p>

            <p class="font-['Poppins'] text-lg">
                Stok : {{ $produk->stock }}
            </p>

            <div>
                <p class="font-['Poppins'] font-medium mb-1">Detail :</p>
                <p class="text-gray-700 whitespace-pre-line">
                    {!! nl2br(e($produk->description)) !!}
                </p>
            </div>

            @if(session('is_admin'))
            <div class="flex gap-3 mt-5">

                <a href="{{ route('produk.edit', ['kategori' => $kategori, 'id' => $produk->id]) }}"
                   class="font-['Poppins'] px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Edit Produk
                </a>

                <form action="{{ url('/admin/produk/hapus/' . $produk->id) }}" 
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="font-['Poppins'] bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                        Hapus Produk
                    </button>
                </form>

            </div>
            @endif

        </div>

    </div>

</section>

@endsection
