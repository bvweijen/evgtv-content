@php
    /** @var \Illuminate\Support\Collection<int, array{type: string, date: \Carbon\CarbonImmutable, home: string, home_code: int, home_kl: string|null, away: string, away_code: int, away_kl: string|null, location: string, result: string|null, status: string}> $matches */
@endphp

@extends('layout', [
    'pageTitle' => "Programma en uitslagen",
])

@section('content')
    <div
        @if ($background === 'dcv')
            class="min-h-screen bg-[#CD3F31]"
        @elseif ($background === 'xerxes')
            class="min-h-screen bg-cover bg-no-repeat bg-center"
            style="background-image: url('{{ asset('images/achtergrond-xerxes.jpg') }}')"
        @else
            class="min-h-screen bg-cover bg-no-repeat bg-center"
            style="background-image: url('{{ asset('images/achtergrond-new.png') }}')"
        @endif
    >
        <div class="
                max-w-6xl
                md:max-w-[1600px]
                mx-auto
                relative
                flex
                items-top
                justify-center
                py-4
                sm:items-center
                font-upper
                text-2xl
                text-white
                uppercase
            "
        >
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-6 mt-2">
                        <h1 class="text-6xl font-medium">
                            Programma en uitslagen {{ $title }}
                        </h1>
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="90px"
                            >
                        @endif
                    </div>

                    @if ($matches->isNotEmpty())
                        <table class="table">
                            <thead>
                                <tr class="bg-white/50 {{ $background === 'dcv' ? 'text-[#CD3F31]' : 'text-blue' }} text-left">
                                    <th class="p-1.5 w-[200px]">Datum</th>
                                    <th class="p-1.5 w-[400px]">Thuis</th>
                                    <th class="p-1.5 w-[100px]">KL</th>
                                    <th class="p-1.5 w-[400px]">Uit</th>
                                    <th class="p-1.5 w-[100px]">KL</th>
                                    <th class="p-1.5 w-[200px]">Veld</th>
                                    <th class="p-1.5 w-[200px]">Uitslag</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matches as $match)
                                    <tr class="bg-black/50 text-left">
                                        <td class="p-1.5">
                                            {{ $match['date']->format('d.m') }}
                                            <span class="ml-2">{{ $match['date']->format('H:i') }}</span>
                                        </td>
                                        <td class="p-1.5">
                                            <div class="flex items-center">
                                                <img
                                                    src="https://logoapi.voetbal.nl/logo.php?clubcode={{ $match['home_code'] }}"
                                                    width="30px"
                                                    class="mr-2 max-h-[30px]"
                                                >
                                                <span class="truncate">{{ $match['home'] }}</span>
                                            </div>
                                        </td>
                                        <td class="p-1.5">
                                            {{ $match['home_kl'] }}
                                        </td>
                                        <td class="p-1.5">
                                            <div class="flex items-center">
                                                <img
                                                    src="https://logoapi.voetbal.nl/logo.php?clubcode={{ $match['away_code'] }}"
                                                    width="30px"
                                                    class="mr-2 max-h-[30px]"
                                                >
                                                <span class="truncate">{{ $match['away'] }}</span>
                                            </div>
                                        </td>
                                        <td class="p-1.5">
                                            <span class="truncate">{{ $match['away_kl'] }}</span>
                                        </td>
                                        <td class="p-1.5">
                                            <span class="truncate">{{ $match['location'] }}</span>
                                        </td>
                                        <td class="p-1.5">
                                            @if ($match['status'] === 'Afgelast')
                                                <span class="
                                                    inline
                                                    align-middle
                                                    bg-red-600
                                                    text-white
                                                    text-sm
                                                    font-semibold
                                                    rounded
                                                    px-2.5
                                                    py-0.5
                                                ">
                                                    AFGELAST
                                                </span>
                                            @else
                                                {{ $match['result'] }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <h2 class="text-4xl mt-8">
                            Er is op dit moment geen<br>programma beschikbaar
                        </h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
