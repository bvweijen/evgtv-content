@php
  /** @var \SimplePie\Item $post */
@endphp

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
            bg-news-blue"
    >
        <div class="max-w-screen-lg mx-auto">
            <img
                src="{{ asset('images/evgtv-nieuws-logo.png') }}"
                class="
                    mx-auto
                    sm:mr-0
                "
                width="350"
            >
            <img
                src="{{ str_replace('sqr256', 'xwd1280', $post->get_enclosure()?->get_link()) }}"
                class="mx-auto my-4 p-4"
                width="600"
                height="300"
            >
            <p class="text-2xl font-bolder text-center font-upper uppercase text-news-light-blue mt-8">
                {{ $title }}
            </p>
            <h1 class="
                text-2xl
                font-bold
                text-center
                font-upper
                uppercase
                text-white
                mt-4
                mx-auto
                w-[90%]
                sm:text-4xl
                sm:w-[75%]
            ">
                {{ html_entity_decode($post->get_title()) }}
            </h1>
        </div>
    </div>
@endsection
