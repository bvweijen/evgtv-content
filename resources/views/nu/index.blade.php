@php
  /** @var \App\Models\Post[] $posts */
@endphp

@extends('layout', [
    'pageTitle' => $title,
])

@section('content')
    <div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0 bg-white">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden">
                <h1 class="text-3xl text-center font-upper uppercase">{{ $title }}</h1>

                <div class="grid grid-cols-1 md:grid-cols-2">
                    @foreach ($posts as $post)
                        <div class="flex gap-2 items-center p-6">
                            <figure class="w-[100px] h-[100px] flex-shrink-0 my-0 mx-0">
                                <img src="{{ $post->image_url }}" width="100px">
                            </figure>
                            <div>
                                <h2 class="text-lg font-bold mx-0 my-0 px-0 py-0">{{ $post->title }}</h2>
                                <time
                                    datetime="{{ $post->published_at }}"
                                    class="text-gray-500"
                                >
                                    {{ $post->published_at->format('d-m-Y H:i') }}
                                </time>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
