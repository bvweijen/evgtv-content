<tr class="bg-white/30 pb-4">
    <td class="text-left !pl-4">
        {{ ucfirst($match['starting_at']->isoFormat('ddd DD MMMM')) }}
    </td>
    <td class="text-left">
        {{ $match['starting_at']->format('H:i') }}
    </td>
    <td
        @class([
            'text-left',
            'font-bold' => $match['home']['short_code'] === 'NED'
        ])
    >
        <img
            src="{{ $match['home']['image_path'] }}"
            width="40"
            class="mx-auto inline mr-2"
        >
        {{ $match['home']['name'] }}
    </td>

    <td
        @class([
            'text-left',
            'font-bold' => $match['away']['short_code'] === 'NED'
        ])
    >
        <img
            src="{{ $match['away']['image_path'] }}"
            width="40"
            class="mx-auto inline mr-2"
        >
        {{ $match['away']['name'] }}
    </td>
    <td>
        @if (in_array($match['status_id'], App\Enum\FixtureStates::scheduledStates()))
            -
        @else
            <div class="block">
                {{ $match['home']['score'] }} - {{ $match['away']['score'] }}
            </div>
            @if (in_array($match['status_id'], App\Enum\FixtureStates::liveStates()))
                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                    LIVE
                </span>
            @endif
        @endif
    </td>
</tr>
