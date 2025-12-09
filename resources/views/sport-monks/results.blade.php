@php
    /** @var \Illuminate\Database\Eloquent\Collection $items */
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
                md:max-w-[900px]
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
                    <div class="flex justify-center items-center mb-2">
                        <h1 class="text-6xl font-medium">
                            Uitslagen {{ $title }}
                        </h1>
                        @if ($logo !== null)
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="75px"
                            >
                        @endif
                    </div>

                    @if ($matchesByDate->isNotEmpty())
                        <div class="simple-slider simple-slider-8000">
                            <div class="slider-wrapper">
                                @foreach ($matchesByDate as $date => $items)
                                    <div class="slider-slide px-4">
                                        <table class="padding-table table-auto p-4 m-auto w-full mb-4">
                                            <tbody>
                                                <tr>
                                                    <td colspan="3" class="text-center bg-none">
                                                        <h2 class="text-3xl my-3">
                                                            {{ Date::parse($date)->isoFormat('dddd DD MMMM') }}
                                                        </h2>
                                                    </td>
                                                </tr>
                                                @foreach ($items as $item)
                                                    <tr class="bg-white/50 text-blue">
                                                        <td class="text-right w-[300px]">
                                                            {{ $item['localTeam']['data']['name'] }}
                                                            <img
                                                                src="{{ $item['localTeam']['data']['logo_path'] }}"
                                                                width="40"
                                                                class="mx-auto ml-1 inline-block"
                                                            >
                                                        </td>
                                                        <td class="w-[100px]">
                                                            {{ $item['scores']['ft_score'] }}
                                                        </td>
                                                        <td class="text-left w-[300px]">
                                                            <img
                                                                src="{{ $item['visitorTeam']['data']['logo_path'] }}"
                                                                width="40"
                                                                class="mx-auto mr-1 inline-block"
                                                            >
                                                            {{ $item['visitorTeam']['data']['name'] }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <h2 class="text-4xl mt-8">
                            Er zijn op dit moment geen<br>uitslagen beschikbaar
                        </h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
