@extends('layout', [
    'pageTitle' => $title . ' - Groep ' . $group,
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
                    <div class="flex justify-center items-center mb-4">
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/tournaments/{$logo}") }}"
                                class="mr-4"
                                width="90px"
                            >
                        @endif
                        <div>
                            <h1 class="text-5xl font-medium uppercase mt-2 mb-1">
                                {{ $title }}
                            </h1>
                            <h2 class="text-3xl font-medium uppercase">
                                Groep {{ $group }}
                            </h2>
                        </div>
                    </div>

                    <div class="simple-slider simple-slider-8000">
                        <div class="slider-wrapper">
                            <div class="slider-slide px-4">
                                <table class="padding-15-table table-auto p-4 m-auto w-full mb-4">
                                    <tbody class="text-white text-xl">
                                        @foreach ($matches as $match)
                                            <tr class="bg-white/30 pb-4">
                                                <td class="text-left !pl-4">
                                                    {{ ucfirst($match['starting_at']->isoFormat('ddd DD MMMM')) }}
                                                </td>
                                                <td class="text-left">
                                                    {{ $match['starting_at']->format('H:i') }}
                                                </td>
                                                <td
                                                    @class([
                                                        'text-left',
                                                        'font-bold' => $match['home']['short_code'] === 'NED'
                                                    ])
                                                >
                                                    <img
                                                        src="{{ $match['home']['image_path'] }}"
                                                        width="40"
                                                        class="mx-auto inline mr-2"
                                                    >
                                                    {{ $match['home']['name'] }}
                                                </td>

                                                <td
                                                    @class([
                                                        'text-left',
                                                        'font-bold' => $match['away']['short_code'] === 'NED'
                                                    ])
                                                >
                                                    <img
                                                        src="{{ $match['away']['image_path'] }}"
                                                        width="40"
                                                        class="mx-auto inline mr-2"
                                                    >
                                                    {{ $match['away']['name'] }}
                                                </td>
                                                <td>
                                                    @if (in_array($match['status_id'], App\Enum\FixtureStates::scheduledStates()))
                                                        -
                                                    @else
                                                        <div class="block">
                                                            {{ $match['home']['score'] }} - {{ $match['away']['score'] }}
                                                        </div>
                                                        @if (in_array($match['status_id'], App\Enum\FixtureStates::liveStates()))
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
                                                        src="{{ $standing['logo'] }}"
                                                        width="40"
                                                        class="mx-auto"
                                                    >
                                                </td>
                                                <td class="text-left">
                                                    {{ $standing['team'] }}
                                                </td>
                                                <td>{{ $standing['games_played'] }}</td>
                                                <td>{{ $standing['points'] }}</td>
                                                <td>{{ $standing['goals_scored'] }}</td>
                                                <td>{{ $standing['goals_against'] }}</td>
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
