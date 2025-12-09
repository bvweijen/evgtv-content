@extends('layout', [
    'pageTitle' => "Stand $title",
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
                    <div class="flex justify-center items-center mb-4">
                        <h1 class="text-6xl font-medium">
                            @if ($seasonEnded)
                                Eindstand {{ $title }}
                            @else
                                Stand {{ $title }}
                            @endif
                        </h1>
                        @if ($logo !== null)
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="75px"
                            >
                        @endif
                    </div>
                    @if ($teams !== null)
                        <table class="padding-15-table table-auto m-auto w-full mb-4">
                            <thead>
                                <tr>
                                    <th class="w-[50px]">#</th>
                                    <th class="w-[50px]"></th>
                                    <th class="text-left">Club</th>
                                    <th>Wed</th>
                                    <th>P</th>
                                    <th>D+</th>
                                    <th>D-</th>
                                </tr>
                            </thead>
                            <tbody class="text-blue">
                                @foreach ($teams as $team)
                                    <tr class="bg-white/50">
                                        <td>{{ $team['position'] }}.</td>
                                        <td>
                                            <img
                                                src="{{ $team['logo'] }}"
                                                width="40"
                                                class="mx-auto"
                                            >
                                        </td>
                                        <td class="text-left">
                                            {{ $team['team'] }}
                                        </td>
                                        <td>{{ $team['games_played'] }}</td>
                                        <td>{{ $team['points'] }}</td>
                                        <td>{{ $team['goals_scored'] }}</td>
                                        <td>{{ $team['goals_against'] }}</td>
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
