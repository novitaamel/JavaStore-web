@extends('layouts.app')

@section('content')

<section class="py-16 px-6 bg-gray-100 min-h-screen">
    <div class="max-w-3xl mx-auto bg-white p-10 rounded-2xl shadow-lg">

        <h2 class="text-2xl font-semibold mb-6">Edit Halaman Tentang Kami</h2>

        <form action="{{ route('tentang.update') }}" method="POST">
            @csrf

            <textarea name="isi" rows="18"
                class="w-full p-4 border rounded-lg focus:ring focus:ring-green-300">
                {{ $data->isi }}
            </textarea>

            <div class="mt-6 flex justify-end gap-3">
                <a href="{{ route('tentang.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                    Batal
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</section>

@endsection
