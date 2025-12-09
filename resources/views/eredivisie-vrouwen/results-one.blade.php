@php
    /** @var \Illuminate\Database\Eloquent\Collection $matches */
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
                        <h1 class="text-5xl font-medium">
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
                        <table class="padding-small-table table-auto p-4 m-auto w-full mb-4">
                            <tbody>
                                @foreach($matches as $date => $matchCollection)
                                    <tr>
                                        <td colspan="3" class="text-center bg-none">
                                            <h2 class="text-3xl my-3">
                                                {{ ucfirst(Date::parse($date)->timezone('Europe/Amsterdam')->isoFormat('dddd DD MMMM')) }}
                                            </h2>
                                        </td>
                                    </tr>
                                    @foreach ($matchCollection as $match)
                                        <tr class="bg-white/50 text-blue">
                                            <td class="text-right w-[300px]">
                                                {{ $match['homeTeam']['teamName'] }}
                                                <img
                                                    src="{{ $match['homeTeam']['logo'] }}"
                                                    width="40"
                                                    class="mx-auto ml-1 inline-block"
                                                >
                                            </td>
                                            <td class="w-[100px]">
                                                <div class="block -mb-2">
                                                    {{ $match['homeTeam']['score'] }} - {{ $match['awayTeam']['score'] }}
                                                </div>
                                            </td>
                                            <td class="text-left w-[300px]">
                                                <img
                                                    src="{{ $match['awayTeam']['logo'] }}"
                                                    width="40"
                                                    class="mx-auto mr-1 inline-block"
                                                >
                                                {{ $match['awayTeam']['teamName'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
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
