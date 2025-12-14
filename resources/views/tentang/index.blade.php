@extends('layouts.app')

@section('content')

<section class="py-16 px-6 bg-[#e8f0e8] min-h-screen">
    <div class="max-w-3xl mx-auto bg-white p-10 rounded-2xl shadow-lg">

        <h2 class="font-['Playfair_Display'] text-3xl font-semibold text-gray-900 text-center mb-6 tracking-wide">
            Tentang Kami
        </h2>

        {!! $data->isi !!} 

        @if(session('is_admin'))
    <div class="mt-6 text-center">
        <a href="{{ route('tentang.edit') }}" 
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Edit
        </a>
    </div>
@endif

    </div>
</section>

@endsection
