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
            bg-news-blue"
    >
        <div class="max-w-screen-lg mx-auto">
            <img
                src="{{ asset('images/evgtv-nieuws-logo.png') }}"
                class="
                    mx-auto
                "
                width="350"
            >
            <h1 class="text-6xl font-bold text-center font-upper uppercase text-white mt-16">
                Momenteel is er geen
                <br>nieuws beschikbaar
            </h1>
        </div>
    </div>
@endsection
