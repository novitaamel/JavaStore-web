@extends('layouts.app')

@section('content')

@php
    $isAdmin = session('is_admin');
    $isEditMode = request()->has('edit'); 
@endphp

<section class="max-w-3xl mx-auto py-12 px-6 bg-white rounded-xl shadow-md">

    <h1 class="font-['Playfair_Display'] text-3xl font-bold text-center text-gray-900 mb-10">
        Tentang Kami
    </h1>

    @if($isAdmin && $isEditMode)

        <form action="{{ route('tentang.update') }}" method="POST">
            @csrf

            <textarea
                name="isi"
                class="w-full border rounded-lg p-4 text-gray-700"
                rows="20"
            >{{ $data->isi }}</textarea>

            <div class="flex gap-4 mt-4">
                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg"
                >
                    Simpan
                </button>

                <a
                    href="{{ route('tentang') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg"
                >
                    Batal
                </a>
            </div>
        </form>

    @else

        <div class="prose max-w-none text-gray-900 leading-relaxed">
            {!! nl2br(e($data->isi)) !!}
        </div>

        @if($isAdmin)
            <div class="text-right mt-4">
                <a href="{{ route('tentang', ['edit' => 1]) }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Edit
                </a>
            </div>
        @endif

    @endif

</section>

@endsection
