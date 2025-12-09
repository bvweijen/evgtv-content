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
                md:max-w-[1500px]
                mx-auto
                relative
                flex
                items-top
                justify-center
                py-4
                sm:items-center
                font-upper
                text-4xl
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

                    @if ($matches->isNotEmpty())
                        <table class="padding-15-table table-auto p-4 m-auto w-full mb-4">
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center bg-none">
                                        <h2 class="text-4xl my-3">
                                            {{ Date::parse($date)->isoFormat('dddd DD MMMM') }}
                                        </h2>
                                    </td>
                                </tr>
                                @foreach ($matches as $match)
                                    <tr class="bg-white/50 text-blue">
                                        <td class="text-right w-[300px]">
                                            {{ $match['home']['name'] }}
                                            <img
                                                src="{{ $match['home']['image_path'] }}"
                                                width="40"
                                                class="mx-auto ml-1 inline-block"
                                            >
                                        </td>
                                        <td class="w-[100px]">
                                            <div class="block -mb-2">
                                                {{ $match['home']['score'] }} - {{ $match['away']['score'] }}
                                            </div>
                                            @if (in_array($match['status_id'], App\Enum\FixtureStates::liveStates()))
                                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                                    LIVE
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-left w-[300px]">
                                            <img
                                                src="{{ $match['away']['image_path'] }}"
                                                width="40"
                                                class="mx-auto mr-1 inline-block"
                                            >
                                            {{ $match['away']['name'] }}
                                        </td>
                                    </tr>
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
