@extends('layout', [
    'pageTitle' => 'Schiphol Aankomst',
])

@section('content')
    <div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0 bg-sky-100">
        <div class="w-[90%] lg:w-[80%] mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden text-sky-900 font-default">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-5xl font-bold">
                            Schiphol {{ $arrival ? 'Aankomst' : 'Vertrek' }}
                        </h1>

                        <h2 class="text-3xl">
                            {{ Date::today()->isoFormat('D MMMM') }}
                        </h2>
                    </div>
                    <span class="text-white">
                        @if ($arrival)
                            <img src="{{ asset("images/iconmonstr-airport-4-240.png") }}" width="100px">
                        @else
                            <img src="{{ asset("images/iconmonstr-airport-2-240.png") }}" width="100px">
                        @endif
                    </span>
                </div>

                <div class="grid grid-cols-1 mt-8 text-center">
                    <div class="bg-white/30 p-16">
                    <h2 class="text-3xl font-bolder">
                        Helaas lukt het niet om de laatste vluchten binnen te halen.
                        <br>We proberen het zo nog een keer!
                    </h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
