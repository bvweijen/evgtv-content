@php
    /** @var \Illuminate\Database\Eloquent\Collection $matches */
@endphp

@extends('layout', [
    'pageTitle' => "Topscorers $title",
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-new.png') }}')"
    >
        <div class="
            max-w-[1500px]
            mx-auto
            relative
            flex
            items-top
            justify-center
            py-4
            font-upper
            text-5xl
            text-white
            uppercase
        ">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-2">
                        <h1 class="text-6xl font-medium my-12">
                            Topscorers {{ $title }}
                        </h1>
                        @if ($logo !== null)
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="75px"
                            >
                        @endif
                    </div>

                    @if ($topscorers->isNotEmpty())
                        <table class="topscorers-table table-auto m-auto w-full mb-4 border-spacing-y-4 border-separate">
                            <thead>
                                <tr>
                                    <th class="w-[60px]">#</th>
                                    <th class="w-[550px] text-left">Naam</th>
                                    <th class="text-left">Club</th>
                                    <th class="w-[140px]">Goals</th>
                                </tr>
                            </thead>
                            <tbody class="text-blue">
                                @foreach ($topscorers->slice(0, 5) as $topscorer)
                                    <tr class="bg-white/50">
                                        <td>{{ $topscorer['position'] }}.</td>
                                        <td class="text-left">
                                            <div class="flex items-center">
                                                <img
                                                    src="{{ $topscorer['player']['image_path'] }}"
                                                    width="48"
                                                    height="48"
                                                    class="mr-2"
                                                    alt="{{ $topscorer['player']['display_name'] }}"
                                                >
                                                <p class="mb-[-7px]">{{ $topscorer['player']['display_name'] }}</p>
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <div class="flex items-center">
                                                <img
                                                    src="{{ $topscorer['participant']['image_path'] }}"
                                                    width="48"
                                                    height="48"
                                                    class="mr-2"
                                                    alt="{{ $topscorer['participant']['name'] }}"
                                                >
                                                <p class="mb-[-7px]">{{ $topscorer['participant']['name'] }}</p>
                                            </div>
                                        </td>
                                        <td>{{ $topscorer['total'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <h2 class="text-4xl mt-8">
                            Er is op dit moment geen<br>stand beschikbaar
                        </h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
