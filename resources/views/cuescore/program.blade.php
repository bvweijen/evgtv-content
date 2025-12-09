@extends('layout', [
    'pageTitle' => "Programma {$name}",
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-cuescore.png') }}')"
    >
        <div class="
            max-w-6xl
            md:max-w-[1600px]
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
                        Programma {{ $name }}
                    </h1>
                    <table class="table-auto p-8 m-auto w-full mb-4">
                        <thead>
                            <tr class="bg-orange-500">
                                <th class="w-[50px] p-4">Ronde</th>
                                <th class="p-4 text-left">Naam</th>
                                <th class="p-4 text-left">Naam</th>
                                <th class="w-[300px] p-4">Datum en tijd</th>
                                <th class="p-4">Uitslag</th>
                            </tr>
                        </thead>
                        <tbody class="text-blue">
                            @foreach ($matches as $match)
                                <tr class="bg-white/30 text-white">
                                    <td class="p-4">{{ $match['round'] }}</td>
                                    <td class="p-4 text-left">
                                        {{ $match['playerA']['name'] }}
                                    </td>
                                    <td class="p-4 text-left">
                                        {{ $match['playerB']['name'] }}
                                    </td>
                                    <td class="p-4">{{ Carbon\Carbon::parse($match['starttime'])->format('d-m-Y H:i') }}</td>
                                    <td class="p-4">
                                        @if ($match['matchstatus'] === 'finished')
                                            {{ $match['scoreA'] }} - {{ $match['scoreB'] }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
