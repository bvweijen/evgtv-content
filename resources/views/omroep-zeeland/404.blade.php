@extends('layout', [
    'pageTitle' => '404',
])

@section('content')
    <div
        class="
            relative
            flex
            items-center
            justify-center
            min-h-screen
            py-4
            sm:pt-0
            bg-[#0098cd]
        "
    >
        <div class="max-w-screen-lg mx-auto z-20">
            <img
                src="{{ asset('images/evgtv-omroep-zeeland.png') }}"
                class="mx-auto mr-0"
                width="300"
            >
            <h1 class="text-6xl font-bold text-center text-white mt-16">
                Momenteel is er geen
                <br>nieuws beschikbaar
            </h1>
        </div>
        <img
            class="absolute w-full top-0 left-0 opacity-40 h-full z-10"
            src="{{ asset('images/bg-beams.jpg') }}"
            alt=""
        >
    </div>
@endsection
