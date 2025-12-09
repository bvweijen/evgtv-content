@extends('layout', [
    'pageTitle' => $title . ' - ' . $subTitle,
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/achtergrond-new.png') }}')"
    >
        <div class="
            max-w-6xl
            md:max-w-[1500px]
            mx-auto
            py-4
            font-upper
            text-4xl
            text-white
            uppercase
        ">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-8">
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/tournaments/{$logo}") }}"
                                class="mr-4"
                                width="90px"
                            >
                        @endif
                        <div>
                            <h1 class="text-6xl font-medium uppercase mt-4 mb-2">
                                {{ $title }}
                            </h1>
                            <h2 class="text-4xl font-medium uppercase">
                                {{ $subTitle }}
                            </h2>
                        </div>
                    </div>

                    @if (!empty($matches))
                        <table class="padding-15-table table-auto p-4 m-auto w-full">
                            <tbody class="text-white">
                                @foreach ($matches as $matchCollection)
                                    @foreach($matchCollection as $match)
                                        @include('1920x1080.sport-monks.tournaments.partials.program-item')
                                    @endforeach

                                    @if (!$loop->last)
                                        <tr>
                                            <td colspan="4" class="h-[10px]">

                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <h2 class="text-4xl mt-8">
                            Er is op dit moment geen<br>programma beschikbaar
                        </h2>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
