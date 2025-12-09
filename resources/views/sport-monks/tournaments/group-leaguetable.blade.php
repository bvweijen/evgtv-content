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
                            <h1 class="text-6xl font-medium uppercase my-2">
                                {{ $title }}
                            </h1>
                            <h2 class="text-3xl font-medium uppercase">
                                Groep {{ $group }}
                            </h2>
                        </div>
                    </div>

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
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
