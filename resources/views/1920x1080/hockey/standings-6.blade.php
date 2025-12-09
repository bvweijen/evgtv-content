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
                text-5xl
                text-[#c8d426]
                uppercase
            "
        >
            <div class="w-full">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-4">
                        <h1 class="text-9xl font-medium">
                            Standen
                        </h1>
                        @isset ($logo)
                            <img
                                src="{{ asset("{$logo}") }}"
                                class="ml-4"
                                width="200px"
                            >
                        @endisset
                    </div>
                    @if ($standings->isNotEmpty())
                        <table class="table border-separate border-spacing-y-4 w-full">
                            <thead>
                                <tr class="text-6xl">
                                    <th class="px-6 w-[100px] text-center">#</th>
                                    <th class="px-6 w-[100px]">&nbsp;</th>
                                    <th class="px-6 text-left">Team</th>
                                    <th class="px-6 w-[100px] text-center">GS</th>
                                    <th class="px-6 w-[100px] text-center">PT</th>
                                    <th class="px-6 w-[100px] text-center">DS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($standings as $standing)
                                    <tr class="bg-[#0f1b29]/90 text-white text-left">
                                        <td class="p-6 text-center rounded-l-full">
                                            {{ $standing['rank'] }}
                                        </td>
                                        <td class="p-6">
                                            <div class="flex items-center">
                                                <img
                                                    src="{{ $standing['team']['logo'] }}"
                                                    width="50px"
                                                    class="max-h-[50px]"
                                                >
                                            </div>
                                        </td>
                                        <td class="p-6">
                                            {{ $standing['team']['name'] }}
                                        </td>
                                        <td class="p-6 text-center">
                                            {{ $standing['played'] }}
                                        </td>
                                        <td class="p-6 text-center">
                                            {{ $standing['points'] }}
                                        </td>
                                        <td class="p-6 text-center rounded-r-full">
                                            {{ $standing['goals_for'] - $standing['goals_against'] }}
                                        </td>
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
