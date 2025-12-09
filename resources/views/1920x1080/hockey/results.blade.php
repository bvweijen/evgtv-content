@extends('layout', [
    'pageTitle' => 'Uitslagen',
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
                    <div class="flex justify-center items-center">
                        <h1 class="text-8xl font-medium">
                            Uitslagen
                        </h1>
                        @isset ($logo)
                            <img
                                src="{{ asset("{$logo}") }}"
                                class="ml-8"
                                width="130px"
                            >
                        @endisset
                    </div>
                    @if ($results->isNotEmpty())
                        <div class="flex justify-center">
                            <table class="table border-separate border-spacing-y-2">
                                <tbody>
                                    @foreach ($results as $date => $resultCollection)
                                        <tr class="text-white text-center">
                                            <td
                                                colspan="4"
                                                @class([
                                                    'px-2 rounded-l-full rounded-r-full text-4xl',
                                                    'pt-4' => !$loop->first
                                                ])
                                            >
                                                {{ Date::parse($date)->isoFormat('dddd DD MMMM') }}
                                            </td>
                                        </tr>
                                        @foreach ($resultCollection as $result)
                                            <tr class="bg-[#0f1b29]/90 text-white text-left">
                                                <td class="p-2 w-[500px] text-right rounded-l-full">
                                                    <div class="flex items-center justify-end">
                                                        <span>{{ $result['home_team']['name'] }}</span>
                                                        <img
                                                            src="{{ $result['home_team']['logo'] }}"
                                                            width="40px"
                                                            class="max-h-[40px] ml-4"
                                                        >
                                                    </div>
                                                </td>
                                                <td class="p-2 w-[200px] text-center">
                                                    {{ $result['home_score'] }} - {{ $result['away_score'] }}
                                                </td>
                                                <td class="p-2 w-[500px] rounded-r-full">
                                                    <div class="flex items-center">
                                                        <img
                                                            src="{{ $result['away_team']['logo'] }}"
                                                            width="40px"
                                                            class="max-h-[40px] mr-4"
                                                        >

                                                        <span>{{ $result['away_team']['name'] }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <h2 class="text-4xl mt-8">
                            Er is op dit moment geen<br>uitslagen beschikbaar
                        </h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
