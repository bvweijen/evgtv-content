@extends('layout', [
    'pageTitle' => "Stand ....",
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-cuescore.png') }}')"
    >
        <div class="
            max-w-6xl
            md:max-w-[1500px]
            mx-auto
            relative
            flex
            items-top
            justify-center
            sm:items-center
            font-upper
            text-4xl
            text-white
            uppercase
        ">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <h1 class="text-6xl font-medium my-8">
                        Stand {{ $name }}
                    </h1>
                    <table class="table-auto p-8 m-auto w-full mb-4">
                        <thead>
                            <tr class="bg-orange-500">
                                <th class="w-[50px] p-4">#</th>
                                <th class="p-4">Naam</th>
                                <th class="p-4">Gespeeld</th>
                                <th class="p-4">Win</th>
                                <th class="p-4">Tie</th>
                                <th class="p-4">Lose</th>
                                <th class="p-4">WS</th>
                                <th class="p-4">LS</th>
                                <th class="p-4">SD</th>
                                <th class="p-4">RO</th>
                                <th class="p-4">Lags</th>
                                <th class="p-4">Punten</th>
                            </tr>
                        </thead>
                        <tbody class="text-blue">
                            @foreach ($standings as $standing)
                                <tr class="bg-white/30 text-white">
                                    <td>{{ $standing['position'] }}</td>
                                    <td class="p-4 text-left">{{ $standing['player']['name'] }}</td>
                                    <td class="p-4">{{ $standing['played'] }}</td>
                                    <td class="p-4">{{ $standing['wins'] }}</td>
                                    <td class="p-4">{{ $standing['ties'] }}</td>
                                    <td class="p-4">{{ $standing['losses'] }}</td>
                                    <td class="p-4">{{ $standing['frameWins'] }}</td>
                                    <td class="p-4">{{ $standing['frameLosses'] }}</td>
                                    <td class="p-4">{{ $standing['frameScore'] }}</td>
                                    <td class="p-4">{{ $standing['runouts'] }}</td>
                                    <td class="p-4">{{ $standing['lagWins'] }}</td>
                                    <td class="p-4">{{ $standing['points'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
