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
        "
    >
        @isset($rss['background'])
            <img
                class="absolute w-full top-0 left-0 h-full z-10"
                src="{{ asset('images/rss/' . $rss['background']) }}"
                alt="Background"
            >
        @endisset
        <div class="w-[1024px] mx-auto z-20">
            <img
                class="mx-auto mr-0"
                src="{{ asset('images/rss/' . $rss['logo']) }}"
                width="300"
            >
            <img
                src="{{ $post->image_url }}"
                class="mx-auto mt-8 mb-4 drop-shadow-lg rounded-3xl border-4"
                width="{{ $rss['post_image']['width'] }}"
                height="{{ $rss['post_image']['height'] }}"
            >
            <p class="text-2xl font-bolder text-center font-upper uppercase text-white mt-8">
                {{ $title }}
            </p>
            <h1 class="
                text-4xl
                font-bold
                text-center
                text-white
                mt-4
                mx-auto
                w-[75%]
            ">
                {{ html_entity_decode($post->title) }}
            </h1>
        </div>
    </div>
@endsection
