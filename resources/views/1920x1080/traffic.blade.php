@extends('layout', [
    'pageTitle' => "Traffic Incidents",
])

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-6">Actuele filelijst (vertraging > 5 min)</h1>

        @if(count($trafficIncidents) > 0)
            @foreach($trafficIncidents as $roadNumber => $incidents)
                <h2 class="text-xl font-semibold mt-6 mb-2">Weg {{ $roadNumber }}</h2>
                <div class="overflow-x-auto rounded-lg shadow mb-4">
                    <table class="min-w-full text-sm text-left border-collapse">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-2">Van</th>
                                <th class="px-4 py-2">Naar</th>
                                <th class="px-4 py-2">Lengte</th>
                                <th class="px-4 py-2">Vertraging</th>
                                <th class="px-4 py-2">Events</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($incidents as $incident)
                                @php
                                    $props  = $incident['properties'];
                                    $from   = $props['from'] ?? '-';
                                    $to     = $props['to'] ?? '-';
                                    $length = isset($props['length']) ? round($props['length'] / 1000, 1) . ' km' : '-';
                                    $delay  = isset($props['delay']) ? round($props['delay'] / 60) . ' min' : '-';
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $from }}</td>
                                    <td class="px-4 py-2">{{ $to }}</td>
                                    <td class="px-4 py-2">{{ $length }}</td>
                                    <td class="px-4 py-2 text-red-600 font-semibold">{{ $delay }}</td>
                                    <td class="px-4 py-2">
                                        @foreach ($props['events'] ?? [] as $event)
                                            <div class="mb-1 text-gray-700">
                                                {{ $event['code'] }} - {{ $event['description'] }}
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        @else
            <p class="text-gray-600">Geen files met meer dan 5 minuten vertraging gevonden.</p>
        @endif
    </div>
@endsection
