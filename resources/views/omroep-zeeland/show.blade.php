@extends('layout', [
    'pageTitle' => $title,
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
                width="350"
            >
            <img
                src="{{ $post->image_url }}"
                class="mx-auto my-4 drop-shadow-lg rounded-3xl border-4"
                width="552"
                height="310"
            >
            <p class="text-2xl font-bolder text-center font-upper uppercase text-white mt-8">
                {{ $title }}
            </p>
            <h1 class="
                text-2xl
                font-bold
                text-center
                text-white
                mt-4
                mx-auto
                w-[90%]
                sm:text-4xl
                sm:w-[75%]
            ">
                {{ html_entity_decode($post->title) }}
            </h1>
        </div>
        <img
            class="absolute w-full top-0 left-0 opacity-40 h-full z-10"
            src="{{ asset('images/bg-beams.jpg') }}"
            alt=""
        >
    </div>
@endsection
