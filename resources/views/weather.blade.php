@extends('layout', [
    'pageTitle' => 'Weer',
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/weer.jpg') }}')"
    >
        <div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0">
            <div class="
                w-[100%]
                lg:w-[1200px]
                mx-auto
                sm:px-6
                lg:px-8"
            >
                <div class="overflow-hidden text-white font-default flex gap-8 justify-center">
                    {{-- <iframe
                        src="https://gadgets.buienradar.nl/gadget/zoommap/?lat={{ $latitude }}&lng={{ $longitude }}&overname=2&zoom=8&size=5&voor=1"
                        width="550px"
                        height="512px"
                    ></iframe> --}}
                    <div class="text-center w-[720px]">
                        <h1 class="text-6xl font-bold uppercase text-center mt-4">
                            Weersverwachting
                        </h1>
                        <table class="text-xl w-full mt-16">
                            <tr>
                                @foreach ($forecast['daily']['time'] as $key => $date)
                                    <td>
                                        <span class="block font-bold text-3xl">
                                            @if ($loop->first)
                                                Vandaag
                                            @else
                                                {{ ucfirst(Date::parse($date)->timezone($forecast['timezone'])->isoFormat('ddd')) }}
                                            @endif
                                        </span>

                                        <div class="w-full">
                                            <img
                                                src="{{ asset(sprintf('images/weather/%s.svg', trans('weather.codes')[$forecast['daily']['weathercode'][$key]]['icon'])) }}"
                                                alt="{{ trans('weather.codes')[$forecast['daily']['weathercode'][$key]]['description'] }}"
                                                width="150px"
                                                height="150px"
                                                class="inline-block"
                                            >
                                        </div>

                                        <div class="block mb-2">
                                            <span class="text-5xl">{{ round($forecast['daily']['temperature_2m_max'][$key]) }}</span>
                                            <span class="text-3xl">&#176;C</span>
                                        </div>

                                        <div class="block text-gray-400">
                                            <span class="text-3xl">{{ round($forecast['daily']['temperature_2m_min'][$key]) }}</span>
                                            <span class="text-2xl">&#176;C</span>
                                        </div>
                                    </td>
                               @endforeach
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
