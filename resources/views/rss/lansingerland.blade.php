@php
    /** @var \App\Models\Post $post */
@endphp

@extends('layout', [
    'pageTitle' => $title,
])

@section('content')
        <section class="">
            <!-- Grid -->
            <div class="grid h-screen grid-cols-5">
                <div class="col-span-2">
                    <img class="h-full object-cover object-center"
                         src="{{ asset('images/rss/lansingerland/lansingerland-' . random_int(1, 4) . '.jpg') }}"
                         alt=""
                    />
                </div>
                <div class="col-span-3 relative">
                    <img src="{{ asset('images/rss/lansingerland/bg.svg') }}"
                         class="absolute bottom-0 right-2 opacity-5 grayscale -z-10"
                         width="500px"
                    >

                    <div class="w-full">
                        <img
                            class="m-auto mt-16 mb-16"
                            width="600px"
                            src="{{ asset('images/rss/lansingerland/logo.png') }}"
                            alt=""
                        />

                        <div class="
                            m-auto
                            mt-4
                            mx-auto
                            px-32
                            min-h-[500px]
                        ">
                            <h1 class="
                                text-5xl
                                font-bold
                            ">
                                {{ html_entity_decode($post->title) }}
                            </h1>

                            <p class="text-3xl mt-8 leading-normal">
                                {{ html_entity_decode($post->intro()) }}
                                <br>
                            </p>

                            <p class="text-xl mt-8 leading-normal italic flex gap-2">
                                <img src="{{ asset('icons/clock.svg') }}">
                                {{ $post->published_at->isoFormat('LLL') }}
                                <br>
                            </p>

                            <p class="
                                bg-[#46AE33]
                                text-2xl
                                rounded-md
                                p-4
                                mt-8
                                italic
                                text-white
                                font-semibold
                            ">
                                Wil je verder lezen? Ga dan naar <u>www.lansingerland.nl/nieuws</u>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Grid -->
        </section>
@endsection
