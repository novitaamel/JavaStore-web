@extends('layouts.app')

@section('content')

<div class="px-10 mt-10">

    <h2 class="text-xl font-semibold text-gray-800 mb-6">
        Tambah Produk ({{ strtoupper($kategori) }})
    </h2>

    <div class="bg-[#e6efdd] p-8 rounded-xl shadow-md border border-gray-300">

        <form action="{{ route('produk.simpan') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6 max-w-3xl">
            @csrf

            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <input type="hidden" name="sub" value="{{ $sub }}">
            
            <div>
                <label class="font-semibold block mb-1">Nama</label>
                <input type="text" name="name"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    placeholder="Masukkan nama produk..." required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Gambar</label>
                <input type="file" name="image"
                    class="w-full p-3 border border-gray-400 rounded-lg bg-white focus:ring focus:ring-green-300"
                    required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Harga</label>
                <input type="number" name="price"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    placeholder="Rp..." required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Stok</label>
                <input type="number" name="stock"
                    class="w-full p-3 border border-gray-400 rounded-lg focus:ring focus:ring-green-300"
                    placeholder="Jumlah stok produk..." required>
            </div>

            <div>
                <label class="font-semibold block mb-1">Detail</label>
                <textarea name="description"
                    class="w-full p-3 border border-gray-400 rounded-lg h-32 resize-none focus:ring focus:ring-green-300"
                    placeholder="Deskripsi produk..." required></textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                    class="bg-green-700 text-white px-6 py-2 rounded-lg shadow hover:bg-green-800 transition">
                    Tambahkan
                </button>

                <a href="{{ route('produk.lihat', $kategori === 'undangan' || $kategori === 'souvenir' ? $sub : $kategori) }}"
                    class="bg-red-600 text-white px-6 py-2 rounded-lg shadow hover:bg-red-700 transition">
                    Batalkan
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
