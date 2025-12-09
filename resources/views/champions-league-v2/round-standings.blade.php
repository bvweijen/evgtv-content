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
                                Stand
                            </h2>
                        </div>
                    </div>
                    @if ($teams !== null)
                        <table class="padding-table table-auto p-4 m-auto w-full mb-4">
                            <thead>
                                <tr class="bg-white/10">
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
