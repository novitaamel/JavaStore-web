@extends('layouts.app')

@section('content')

<div class="px-10 mt-10">

    <h2 class="text-xl font-semibold text-gray-800 mb-6">
        Edit Produk ({{ strtoupper($kategori) }})
    </h2>

    <div class="bg-[#e6efdd] p-8 rounded-xl shadow-md border border-gray-300">

        <form action="{{ route('produk.update', ['kategori' => $kategori, 'id' => $produk->id]) }}"
        method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div>
                <label class="font-semibold block mb-1">Nama</label>
                <input type="text" name="name"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    value="{{ $produk->name }}" required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Gambar</label>

                <img src="{{ asset($produk->image) }}" 
                     class="w-32 h-32 object-cover rounded mb-3 border">

                <input type="file" name="image"
                    class="w-full p-3 border border-gray-400 rounded-lg bg-white focus:ring focus:ring-green-300">
                
                <p class="text-sm text-gray-600 mt-1">*Kosongkan jika tidak ingin mengganti gambar</p>
            </div>

            <div>
                <label class="font-semibold block mb-1">Harga</label>
                <input type="number" name="price"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    value="{{ $produk->price }}" required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Stok</label>
                <input type="number" name="stock"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    value="{{ $produk->stock }}" required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Detail</label>
                <textarea name="description"
                    class="w-full p-3 border border-gray-400 rounded-lg h-32 resize-none focus:ring focus:ring-green-300"
                    required>{{ $produk->description }}</textarea>
            </div>

            <div class="flex gap-4 mt-5">

                <button type="submit"
                    class="bg-green-700 text-white px-6 py-2 rounded-lg shadow hover:bg-green-800 transition">
                    Simpan Perubahan
                </button>

                <a href="{{ route('produk.detail', ['kategori' => $kategori, 'id' => $produk->id]) }}"
                    class="bg-red-600 text-white px-6 py-2 rounded-lg shadow hover:bg-red-700 transition">
                    Batalkan
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
