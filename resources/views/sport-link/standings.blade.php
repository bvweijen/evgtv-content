@extends('layout', [
    'pageTitle' => $title,
])

@section('content')
    <div
        @if ($background === 'dcv')
            class="min-h-screen bg-[#CD3F31]"
        @elseif ($background === 'xerxes')
            class="min-h-screen bg-cover bg-no-repeat bg-center"
            style="background-image: url('{{ asset('images/achtergrond-xerxes.jpg') }}')"
        @else
            class="min-h-screen bg-cover bg-no-repeat bg-center"
            style="background-image: url('{{ asset('images/achtergrond-new.png') }}')"
        @endif
    >
        <div class="
            max-w-6xl
            md:max-w-[1600px]
            mx-auto
            relative
            flex
            items-top
            justify-center
            py-4
            sm:items-center
            font-upper
            text-4xl
            text-white
            uppercase
        ">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-6 mt-4">
                        <h1 class="text-7xl font-medium">
                            {{ $title }}
                        </h1>
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/logos/{$logo}") }}"
                                class="ml-4"
                                width="90px"
                            >
                        @endif
                    </div>

                    @if ($standings->get('error') !== null)
                        <h2 class="text-4xl mt-8">
                            {{ $standings->get('error')['messages'][0]['description'] ?? 'Er is iets fout gegaan' }}
                        </h2>
                    @elseif ($standings->isNotEmpty())
                        <table class="table">
                            <thead>
                                <tr class="bg-white/50 {{ $background === 'dcv' ? 'text-[#CD3F31]' : 'text-blue' }} text-left">
                                    <th class="p-4 w-[100px] text-center">#</th>
                                    <th class="p-4 w-[100px]">&nbsp;</th>
                                    <th class="p-4 w-[650px]">Team</th>
                                    <th class="p-4 w-[150px] text-center">Wed</th>
                                    <th class="p-4 w-[150px] text-center">P</th>
                                    <th class="p-4 w-[150px] text-center">D</th>
                                    <th class="p-4 w-[150px] text-center">D+</th>
                                    <th class="p-4 w-[150px] text-center">D-</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($standings as $standing)
                                    <tr class="bg-black/50 text-left">
                                        <td class="p-4 text-center">
                                            {{ $standing['positie'] }}
                                        </td>
                                        <td class="p-4">
                                            <div class="flex items-center">
                                                <img
                                                    src="{{ $standing['clublogo'] }}"
                                                    width="40px"
                                                    class="mr-2 max-h-[40px]"
                                                >
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            {{ $standing['teamnaam'] }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $standing['gespeeldewedstrijden'] }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $standing['punten'] }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $standing['doelsaldo'] }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $standing['doelpuntenvoor'] }}
                                        </td>
                                        <td class="p-4 text-center">
                                            {{ $standing['doelpuntentegen'] }}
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
