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
            md:max-w-[1600px]
            mx-auto
            relative
            flex
            items-top
            font-upper
            @if ($round === 2)
                text-3xl
            @else
                text-4xl
            @endif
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
                            <h1 class="text-5xl font-medium uppercase mt-8 mb-1">
                                {{ $title }}
                            </h1>
                            <h2 class="text-3xl font-medium uppercase">
                                Stand
                            </h2>
                        </div>
                    </div>
                    @if ($teams !== null)
                        <table class="table-auto p-8 m-auto w-full mb-4">
                            <thead>
                                <tr class="bg-white/10">
                                    <th class="w-[50px] {{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">#</th>
                                    <th class="w-[80px] {{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}"></th>
                                    <th class="text-left {{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">Club</th>
                                    <th class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">Wed</th>
                                    <th class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">P</th>
                                    <th class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">D+</th>
                                    <th class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">D-</th>
                                </tr>
                            </thead>
                            <tbody class="text-blue">
                                @foreach ($teams as $team)
                                    <tr class="bg-white/50">
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">{{ $team['position'] }}.</td>
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">
                                            <img
                                                src="{{ $team['logo'] }}"
                                                width="40"
                                                class="mx-auto"
                                            >
                                        </td>
                                        <td class="text-left {{ $round === 2 ? 'p-[0.4rem]' : 'p-[0.8rem]' }}">
                                            {{ $team['team'] }}
                                        </td>
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : '-[0.8rem]' }}">{{ $team['games_played'] }}</td>
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : '-[0.8rem]' }}">{{ $team['points'] }}</td>
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : '-[0.8rem]' }}">{{ $team['goals_scored'] }}</td>
                                        <td class="{{ $round === 2 ? 'p-[0.4rem]' : '-[0.8rem]' }}">{{ $team['goals_against'] }}</td>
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
