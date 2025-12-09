@extends('layout', [
    'pageTitle' => 'WK 2022 Qatar - ' . $title,
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-wk.jpg') }}')"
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
                font-qatar
                text-3xl
                text-white
            "
        >
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="mb-8">
                        <h1 class="text-6xl font-medium uppercase my-2">
                            Wk 2022 Qatar
                        </h1>
                        <h2 class="text-3xl font-medium uppercase">
                            {{ $title }}
                        </h2>
                    </div>
                    @if ($matches !== null)
                        <table class="wk-table table-auto p-4 m-auto w-full mb-4">
                            <tbody class="text-white text-2xl">
                                @foreach ($matches as $match)
                                    @php
                                        $match['date'] = Date::parse($match['time']['starting_at']['date_time'], $match['time']['starting_at']['timezone']);
                                    @endphp
                                    <tr class="bg-white/30 pb-4">
                                        <td class="w-[50px]">
                                            <img
                                                src="{{ $match['localTeam']['data']['logo_path'] }}"
                                                width="40"
                                                class="mx-auto"
                                            >
                                        </td>
                                        <td class="text-left w-[200px]">
                                            {{ $match['localTeam']['data']['name'] }}
                                        </td>
                                        <td class="w-[100px]">
                                            @if ($match['time']['status'] === 'NS')
                                                {{
                                                   $match['date']->timezone('Europe/Amsterdam')->format('H:i') }}
                                            @else
                                                <div class="block">
                                                    {{ $match['scores']['localteam_score'] }} - {{ $match['scores']['visitorteam_score'] }}
                                                </div>
                                                @if ($match['time']['status'] === 'LIVE' || $match['time']['status'] === 'HT')
                                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                                        LIVE
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-right w-[200px]">
                                            {{ $match['visitorTeam']['data']['name'] }}
                                        </td>
                                        <td class="w-[50px]">
                                            <img
                                                src="{{ $match['visitorTeam']['data']['logo_path'] }}"
                                                width="40"
                                                class="mx-auto"
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <h3 class="mt-16">Geen wedstrijden beschikbaar</h3>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
