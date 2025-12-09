@php
    /** @var \Illuminate\Support\Collection $matches */
@endphp

@extends('layout', [
    'pageTitle' => '9292',
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/9292_achtergrond_optimized.png') }}')"
    >
        <div class="flex h-screen">
            <div class="
                m-auto
                w-[1200px]
                text-white
                font-default
            ">
                <h1 class="text-6xl font-bold mb-8">
                    {{ $date->format('H:i') }} - {{ $title }}
                </h1>
                <div class="w-full">
                    <ul>
{{--                        @for ($i = 0; $i < 5; $i++)--}}
                        @forelse ($stops as $stop)
                            <li @class([
                                'flex',
                                'justify-between',
                                'items-center',
                                'p-4',
                                'bg-white/70' => $loop->even,
                                'bg-[#009ae0]/70' => $loop->odd,
                                'text-4xl',
                                'text-black',
                                'mb-4',
                            ])>
                                <p class="w-[100px] text-center">{{ $stop['vertrek'] }}</p>
                                <p class="w-[200px] text-center">
                                    <span class="
                                        inline-block
                                        bg-black
                                        text-white
                                        rounded-lg
                                        py-2 px-4
                                        uppercase
                                        text-xl
                                        space-x-2
                                        truncate
                                        max-w-[200px]
                                    ">
                                        {{ $stop['status'] }}
                                    </span>
                                </p>
                                <p class="w-[600px]">{{ $stop['naar'] }}</p>
                                <p class="w-[200px]">
                                    @if (!empty($stop['spoor']))
                                        Spoor {{ $stop['spoor'] }}
                                    @else
                                        Lijn {{ $stop['lijn'] }}
                                    @endif
                                </p>
                            </li>
                        @empty
                            <li class="text-4xl text-black text-center p-4 bg-white/70">
                                Geen actuele tijden gevonden
                            </li>
                        @endforelse
{{--                        @endfor--}}
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
