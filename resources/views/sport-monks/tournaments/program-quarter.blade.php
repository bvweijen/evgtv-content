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
                md:max-w-[900px]
                mx-auto
                relative
                flex
                items-top
                justify-center
                py-4
                sm:items-center
                font-upper
                text-2xl
                text-white
                uppercase
            "
        >
            <div class="w-full sm:px-6 lg:px-8">
                <div class="overflow-hidden text-center">
                    <div class="flex justify-center items-center mb-4">
                        @if (isset($logo))
                            <img
                                src="{{ asset("images/tournaments/{$logo}") }}"
                                class="mr-4"
                                width="90px"
                            >
                        @endif
                        <div>
                            <h1 class="text-6xl font-medium uppercase my-2">
                                {{ $title }}
                            </h1>
                            <h2 class="text-3xl font-medium uppercase">
                                {{ $subTitle }}
                            </h2>
                        </div>
                    </div>

                    @if (!empty($matches))
                        <table class="padding-table table-auto p-4 m-auto w-full mb-4">
                            <tbody class="text-white text-xl">
                                @foreach ($matches as $matchCollection)
                                    @foreach($matchCollection as $match)
                                        @include('champions-league.partials.program-item')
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
