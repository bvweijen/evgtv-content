@extends('layout', [
    'pageTitle' => 'Padel FIP Ranking',
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('https://images.squarespace-cdn.com/content/v1/629f4c87127e7b7053a0f07c/1714748762685-BSYKCJX4PXJF5EN4DUE6/Padel+background+blue+grad.jpg?format=2500w')"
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
            uppercase
        ">
            <div class="w-full">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-8 mt-4">
                        <h1 class="text-8xl text-white font-medium">
                            Padel FIP Ranking
                        </h1>
                    </div>
                    @if ($standings->isNotEmpty())
                        <div class="flex justify-center">
                            <table class="table border-separate border-spacing-y-2">
                                <thead>
                                    <tr class="text-5xl text-white">
                                        <th class="px-2 w-[80px] text-center">#</th>
                                        <th class="px-2 w-[700px] text-left">Naam</th>
                                        <th class="px-2 w-[100px] text-center">Punten</th>
                                    </tr>
                                </thead>
                            <tbody>
                                @foreach ($standings as $standing)
                                    <tr class="bg-[#29AAE1]/90 text-white text-left">
                                        <td class="p-2 text-center rounded-l-full">
                                            {{ $standing['ranking'] }}
                                        </td>
                                        <td class="p-2 flex items-center gap-4">
                                            <img
                                                src="{{ $standing['photo_url'] }}"
                                                width="60"
                                            >

                                            <span>{{ $standing['name'] }}</span>
                                        </td>
                                        <td class="p-2 text-center rounded-r-full">
                                            {{ $standing['points'] }}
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
