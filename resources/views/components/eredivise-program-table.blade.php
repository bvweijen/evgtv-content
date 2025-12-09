<table class="eredivisie-table table-auto p-4 m-auto w-full mb-4">
    <tbody>
        @foreach ($program->groupBy('date') as $date => $groupedItems)
            <tr>
                <td colspan="3" class="text-center bg-none">
                    <h2 class="text-3xl my-3">
                        {{ Date::parse($date)->isoFormat('dddd DD MMMM') }}
                    </h2>
                </td>
            </tr>
            @foreach ($groupedItems as $item)
                <tr class="bg-white/50 text-blue">
                    <td class="text-right w-[300px]">
                        {{ $item->home }}
                        <img
                            src="{{ asset('images/tenues/' . $item->home_shirt) }}"
                            width="40"
                            class="mx-auto ml-1 inline-block"
                        >
                    </td>
                    <td class="w-[100px]">
                        -
                    </td>
                    <td class="text-left w-[300px]">
                        <img
                            src="{{ asset('images/tenues/' . $item->away_shirt) }}"
                            width="40"
                            class="mx-auto mr-1 inline-block"
                        >
                        {{ $item->away }}
                    </td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
