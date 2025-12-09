@extends('layout', [
    'pageTitle' => 'Schiphol Vertrek',
])

@section('content')
    <div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0 bg-sky-100">
        <div class="w-[90%] lg:w-[80%] mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden text-sky-900 font-default">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-5xl font-bold">
                            Schiphol Vertrek
                        </h1>

                        <h2 class="text-3xl">
                            {{ Date::today()->isoFormat('D MMMM') }}
                        </h2>
                    </div>
                    <span class="text-white">
                        <img src="{{ asset("images/iconmonstr-airport-2-240.png") }}" width="100px">
                    </span>
                </div>

                <div class="grid grid-cols-1">
                    <table class="flights-table border-spacing-2 text-2xl mt-2">
                        <thead>
                            <tr>
                                <th class="text-left px-4 py-2 w-[100px]">Tijd</th>
                                <th class="text-left px-4 py-2">Vluchtnummer</th>
                                <th class="text-left px-4 py-2">Bestemming</th>
                                <th class="text-left px-4 py-2 w-[100px]">Gate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($flights as $flight)
                                <tr class="bg-sky-50 text-xl">
                                    <td class="px-4 py-2">
                                        {{ Date::parse($flight['scheduleDateTime'])->format('H:i') }}
                                    </td>
                                    <td class="px-4 py-2 flex items-center">
                                        {{ $flight['mainFlight'] }}
                                        @if ($flight['airplane'] !== null)
                                            ({{ $flight['airplane'] }})
                                        @endif
                                        @if (in_array('CNX', $flight['publicFlightState']['flightStates']))
                                            <span class="bg-red-800 text-white text-xs font-semibold px-2.5 py-0.5 rounded uppercase ml-2">
                                                Geannuleerd
                                            </span>
                                        @elseif (in_array('BRD', $flight['publicFlightState']['flightStates']))
                                            <span class="bg-slate-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded uppercase ml-2">
                                                Boarding
                                            </span>
                                        @elseif (in_array('GTD', $flight['publicFlightState']['flightStates']))
                                            <span class="bg-slate-700 text-white text-xs font-semibold px-2.5 py-0.5 rounded uppercase ml-2">
                                                Gate gesloten
                                            </span>
                                        @elseif (in_array('DEP', $flight['publicFlightState']['flightStates']))
                                            <span class="bg-slate-500 text-white text-xs font-semibold px-2.5 py-0.5 rounded uppercase ml-2">
                                                Vertrokken
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">
                                        @if ($flight['destination'] !== null)
                                            {{ sprintf('%s (%s)', $flight['destination'], $flight['route']['destinations'][0]) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $flight['gate'] ?? '-' }}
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
