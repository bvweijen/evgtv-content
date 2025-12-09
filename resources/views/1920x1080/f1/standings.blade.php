@extends('layout', [
    'pageTitle' => 'F1 stand',
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-f1.png') }}')"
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
            text-[#F91536]
            uppercase
        ">
            <div class="w-full">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-8 mt-4">
                        <h1 class="text-8xl text-white font-medium">
                            F1 stand
                        </h1>
                        <img
                            src="{{ asset("images/logos/f1.png") }}"
                            class="ml-4"
                            width="170px"
                        >
                    </div>
                    @if ($standings->isNotEmpty())
                        <div class="flex justify-center">
                            <table class="table border-separate border-spacing-y-2">
                                <thead>
                                    <tr class="text-5xl text-white">
                                        <th class="px-2 w-[80px] text-center">#</th>
                                        <th class="px-2 w-[400px] text-left">Coureur</th>
                                        <th class="px-2 w-[400px] text-left">Team</th>
                                        <th class="px-2 w-[100px] text-center">Punten</th>
                                        <th class="px-2 w-[100px] text-center">Wins</th>
                                    </tr>
                                </thead>
                            <tbody>
                                @foreach ($standings as $standing)
                                    <tr class="bg-[#F91536]/90 text-white text-left">
                                        <td class="p-2 text-center rounded-l-full">
                                            {{ $standing['position'] }}
                                        </td>
                                        <td class="p-2">
                                            {{ $standing['driver']['surname'] }}
                                        </td>
                                        <td class="p-2">
                                            {{ $standing['team']['teamName'] }}
                                        </td>
                                        <td class="p-2 text-center">
                                            {{ $standing['points'] }}
                                        </td>
                                        <td class="p-2 text-center rounded-r-full">
                                            {{ $standing['wins'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        </div>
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
