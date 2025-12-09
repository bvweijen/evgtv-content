@php
    /** @var \Illuminate\Support\Collection $matches */
@endphp

@extends('layout', [
    'pageTitle' => "EK 2024",
])

@section('content')
    <div
        class="min-h-screen bg-cover bg-no-repeat bg-center"
        style="background-image: url('{{ asset('images/ek2024/achtergrond.jpg') }}')"
    >
        <div class="flex h-screen">
            <div class="m-auto">
                <h1 class="text-white text-6xl italic font-anton text-center">
                    NOG
                </h1>
                <div id="countdown" class="text-center mt-40 mb-40">
                    <p class="w-[200px] text-white text-4xl italic font-anton inline-block mr-8">
                        DAGEN
                        <span class="text-9xl text-[10rem] block" id="days">-</span>
                    </p>
                    <p class="w-[200px] text-white text-4xl italic font-anton inline-block mr-8">
                        UREN
                        <span class="text-9xl text-[10rem] block" id="hours">-</span>
                    </p>
                    <p class="w-[200px] text-white text-4xl italic font-anton inline-block mr-8">
                        MINUTES
                        <span class="text-9xl text-[10rem] block" id="minutes">-</span>
                    </p>
                    <p class="w-[200px] text-white text-4xl italic font-anton inline-block mr-8">
                        SECONDEN
                        <span class="text-9xl text-[10rem] block" id="secondes">-</span>
                    </p>
                </div>
                <div class="flex items-center justify-center">
                    <h1 class="text-white text-6xl italic font-anton text-center">
                        EN DAN BEGINT HET
                    </h1>
                    <img
                        class="ml-8"
                        src="{{ asset('images/ek2024/logo.svg') }}"
                        width="277"
                        height="134"
                    >
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection
