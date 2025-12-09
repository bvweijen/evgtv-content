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
                        <h1 class="text-5xl font-medium">
                            Stand {{ $title }}
                        </h1>
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="90px"
                            >
                        @endif
                    </div>
                    @if ($teams !== null)
                        <table class="padding-table table-auto p-4 m-auto w-full mb-4">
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
                                            @isset ($team['team']['logo'])
                                                <img
                                                    src="{{ $team['team']['logo'] }}"
                                                    width="35px"
                                                    class="mx-auto"
                                                >
                                            @endisset
                                        </td>
                                        <td class="text-left">
                                            {{ $team['team']['clubName'] ?? '-' }}
                                        </td>
                                        <td>{{ $team['played'] }}</td>
                                        <td>{{ $team['points'] }}</td>
                                        <td>{{ $team['goalsFor'] }}</td>
                                        <td>{{ $team['goalsAgainst'] }}</td>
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
