@php
    /** @var \Illuminate\Support\Collection $matches */
@endphp

@extends('layout', [
    'pageTitle' => "Uitslagen $title",
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-new.png') }}')"
    >
        <div class="
                max-w-6xl
                md:max-w-[1500px]
                mx-auto
                relative
                flex
                items-top
                justify-center
                py-4
                sm:items-center
                font-upper
                text-3xl
                text-white
                uppercase
            "
        >
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-8 mt-4">
                        <h1 class="text-6xl font-medium">
                            Uitslagen {{ $title }}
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
                                <tr class="bg-white/50 text-blue text-left p-2">
                                    <th class="p-2 w-[200px]">Datum</th>
                                    <th class="p-2 w-[400px]">Thuis</th>
                                    <th class="p-2 w-[400px]">Uit</th>
                                    <th class="p-2 w-[200px]">Uitslag</th>
                                    <th class="p-2 w-[300px]">Competitiesoort</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matches as $match)
                                    <tr class="bg-black/50 text-left">
                                        <td class="p-2">
                                            {{ $match['datumopgemaakt'] . ' ' . $match['aanvangstijd'] }}
                                        </td>
                                        <td class="p-2">
                                            <div class="flex items-center">
                                                <img
                                                    src="https://logoapi.voetbal.nl/logo.php?clubcode={{ $match['thuisteamclubrelatiecode'] }}"
                                                    width="40px"
                                                    class="mr-2"
                                                >
                                                <span class="truncate">{{ $match['thuisteam'] }}</span>
                                            </div>
                                        </td>
                                        <td class="p-2">
                                            <div class="flex items-center">
                                                <img
                                                    src="https://logoapi.voetbal.nl/logo.php?clubcode={{ $match['uitteamclubrelatiecode'] }}"
                                                    width="40px"
                                                    class="mr-2"
                                                >
                                                <span class="truncate">{{ $match['uitteam'] }}</span>
                                            </div>
                                        </td>
                                        <td class="p-2">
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
                                                {{ $match['uitslag'] }}
                                            @endif
                                        </td>
                                        <td class="p-2">
                                            {{ $match['competitiesoort'] }}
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
