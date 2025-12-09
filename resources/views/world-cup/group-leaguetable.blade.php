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
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
