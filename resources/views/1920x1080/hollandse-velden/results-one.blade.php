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
        ">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-2">
                        <h1 class="text-6xl font-medium">
                            Uitslagen {{ $title }}
                        </h1>
                        @isset ($logo)
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="75px"
                            >
                        @endisset
                    </div>

                    @if ($matches->isNotEmpty())
                        <table class="padding-15-table table-auto p-1 m-auto w-full mb-4">
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center bg-none">
                                        <h2 class="text-4xl my-2">
                                            {{ Date::parse($date)->isoFormat('dddd DD MMMM') }}
                                        </h2>
                                    </td>
                                </tr>
                                @foreach ($matches as $date => $match)
                                    <tr class="bg-white/50 text-blue">
                                        <td class="text-right w-[300px]">
                                            {{ $match->home }}
                                            <img
                                                src="{{ asset('images/tenues/' . $match->home_shirt) }}"
                                                width="40"
                                                class="mx-auto ml-1 inline-block"
                                            >
                                        </td>
                                        <td class="w-[100px]">
                                            {{ $match->result }}
                                        </td>
                                        <td class="text-left w-[300px]">
                                            <img
                                                src="{{ asset('images/tenues/' . $match->away_shirt) }}"
                                                width="40"
                                                class="mx-auto mr-1 inline-block"
                                            >
                                            {{ $match->away }}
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

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
