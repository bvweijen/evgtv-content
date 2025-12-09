@extends('layout', [
    'pageTitle' => 'Standen',
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset($background) }}')"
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
                text-[#c8d426]
                uppercase
            "
        >
            <div class="w-full">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-4">
                        <h1 class="text-8xl font-medium">
                            Standen
                        </h1>
                        @isset ($logo)
                            <img
                                src="{{ asset("{$logo}") }}"
                                class="ml-4"
                                width="170px"
                            >
                        @endisset
                    </div>
                    @if ($standings->isNotEmpty())
                        <div class="flex justify-center">
                            <table class="table border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-5xl">
                                    <th class="px-2 w-[100px] text-center">#</th>
                                    <th class="px-2 w-[100px]">&nbsp;</th>
                                    <th class="px-2 w-[500px] text-left">Team</th>
                                    <th class="px-2 w-[100px] text-center">GS</th>
                                    <th class="px-2 w-[100px] text-center">PT</th>
                                    <th class="px-2 w-[100px] text-center">DS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($standings as $standing)
                                    <tr class="bg-[#0f1b29]/90 text-white text-left">
                                        <td class="p-2 text-center rounded-l-full">
                                            {{ $standing['rank'] }}
                                        </td>
                                        <td class="p-2">
                                            <div class="flex items-center">
                                                <img
                                                    src="{{ $standing['team']['logo'] }}"
                                                    width="40px"
                                                    class="max-h-[40px]"
                                                >
                                            </div>
                                        </td>
                                        <td class="p-2">
                                            {{ $standing['team']['name'] }}
                                        </td>
                                        <td class="p-2 text-center">
                                            {{ $standing['played'] }}
                                        </td>
                                        <td class="p-2 text-center">
                                            {{ $standing['points'] }}
                                        </td>
                                        <td class="p-2 text-center rounded-r-full">
                                            {{ $standing['goals_for'] - $standing['goals_against'] }}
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
