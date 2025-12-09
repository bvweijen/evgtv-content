@extends('layout', [
    'pageTitle' => 'WK 2022 Qatar - Groep ' . $group,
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
                    <div class="flex justify-center items-center mb-8">
                        <div class="mb-8">
                            <h1 class="text-6xl font-medium uppercase my-2">
                                Wk 2022 Qatar
                            </h1>
                            <h2 class="text-3xl font-medium uppercase">
                                Groep {{ $group }}
                            </h2>
                        </div>
                    </div>

                    <div class="simple-slider simple-slider-8000">
                        <div class="slider-wrapper">
                            <div class="slider-slide px-4">
                                <table class="padding-table table-auto p-4 m-auto w-full mb-4">
                                    <tbody class="text-white text-lg">
                                        @foreach ($matches as $match)
                                            @php
                                                $match['date'] = Date::parse($match['time']['starting_at']['date_time'], $match['time']['starting_at']['timezone']);
                                            @endphp
                                            <tr class="bg-white/30 pb-4">
                                                <td class="text-left !pl-4">
                                                    {{ ucfirst($match['date']->timezone('Europe/Amsterdam')->isoFormat('ddd DD MMMM')) }}
                                                </td>
                                                <td class="text-left">
                                                    {{ $match['date']->timezone('Europe/Amsterdam')->format('H:i') }}
                                                </td>
                                                <td
                                                    @class([
                                                        'text-left',
                                                        'font-bold' => $match['localTeam']['data']['short_code'] === 'NED'
                                                    ])
                                                >
                                                    <img
                                                        src="{{ $match['localTeam']['data']['logo_path'] }}"
                                                        width="40"
                                                        class="mx-auto inline mr-2"
                                                    >
                                                    {{ $match['localTeam']['data']['name'] }}
                                                </td>

                                                <td
                                                    @class([
                                                        'text-left',
                                                        'font-bold' => $match['visitorTeam']['data']['short_code'] === 'NED'
                                                    ])
                                                >
                                                    <img
                                                        src="{{ $match['visitorTeam']['data']['logo_path'] }}"
                                                        width="40"
                                                        class="mx-auto inline mr-2"
                                                    >
                                                    {{ $match['visitorTeam']['data']['name'] }}
                                                </td>
                                                <td>
                                                    @if ($match['time']['status'] === 'NS')
                                                        -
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
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="slider-slide px-4">
                                <table class="wk-table table-auto p-4 m-auto w-full mb-4">
                                    <thead>
                                        <tr class="text-white">
                                            <th class="w-[50px]">#</th>
                                            <th class="w-[50px]"></th>
                                            <th class="text-left">Land</th>
                                            <th>Wed</th>
                                            <th>P</th>
                                            <th>D+</th>
                                            <th>D-</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-white">
                                        @foreach ($standings as $standing)
                                            <tr class="bg-white/30">
                                                <td>{{ $standing['position'] }}.</td>
                                                <td>
                                                    <img
                                                        src="{{ $standing['team']['data']['logo_path'] }}"
                                                        width="40"
                                                        class="mx-auto"
                                                    >
                                                </td>
                                                <td class="text-left">
                                                    {{ $standing['team_name'] }}
                                                </td>
                                                <td>{{ $standing['overall']['games_played'] }}</td>
                                                <td>{{ $standing['overall']['points'] }}</td>
                                                <td>{{ $standing['overall']['goals_scored'] }}</td>
                                                <td>{{ $standing['overall']['goals_against'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
