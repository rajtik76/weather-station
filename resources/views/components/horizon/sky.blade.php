{{-- resources/js/horizon/hero.js paints everything here; a Livewire morph must never reach it. --}}
@props(['compact' => false])

<div class="hz-scene" data-scene data-rain="none" data-fall="rain" data-wind="calm" aria-hidden="true" wire:ignore>
    <div class="hz-stars" data-stars></div>
    <div class="hz-haze"></div>
    <div class="hz-sunglow hz-pin"></div>
    @unless ($compact)
        <svg class="hz-arc" viewBox="0 0 1000 1000" preserveAspectRatio="none">
            <polyline class="hz-arc-day" data-arc-day />
            <polyline class="hz-arc-passed" data-arc-passed />
            <polyline class="hz-arc-moon" data-arc-moon />
        </svg>
        <div class="hz-hours" data-hours></div>
    @endunless
    <div class="hz-sun hz-pin"></div>
    <div class="hz-moonglow hz-pin"></div>
    <div class="hz-moon hz-pin">
        <svg viewBox="-24 -24 48 48"><g data-moon-turn><circle class="hz-moon-dark" r="20" /><path class="hz-moon-lit" data-moon-lit /></g></svg>
        @unless ($compact)
            <span class="hz-moon-label" data-moon-label></span>
        @endunless
    </div>
    <div class="hz-comet hz-pin">
        <svg class="hz-comet-tail" viewBox="0 0 320 80">
            <defs>
                <linearGradient id="hz-comet-fade" x1="1" x2="0" y1="0" y2="0">
                    <stop offset="0" stop-color="#fff4c8" stop-opacity="0.95" />
                    <stop offset="0.45" stop-color="#ffe29a" stop-opacity="0.45" />
                    <stop offset="1" stop-color="#ffd27a" stop-opacity="0" />
                </linearGradient>
            </defs>
            <path d="M320,40C240,34 130,10 0,0L0,80C130,70 240,46 320,40Z" fill="url(#hz-comet-fade)" opacity="0.55" />
            <path d="M320,40C230,37 130,24 20,18C130,30 230,40 320,40Z" fill="url(#hz-comet-fade)" />
            <path d="M320,40C230,41 120,48 12,58C120,52 230,42 320,40Z" fill="url(#hz-comet-fade)" />
            <path d="M320,40C220,40 120,40 0,40" stroke="url(#hz-comet-fade)" stroke-width="3" fill="none" />
            <g class="hz-comet-sparks" fill="#fff8dc">
                <path d="M210,30l1.5,4.5l4.5,1.5l-4.5,1.5l-1.5,4.5l-1.5,-4.5l-4.5,-1.5l4.5,-1.5Z" />
                <path d="M150,52l1.2,3.6l3.6,1.2l-3.6,1.2l-1.2,3.6l-1.2,-3.6l-3.6,-1.2l3.6,-1.2Z" />
                <path d="M95,22l1,3l3,1l-3,1l-1,3l-1,-3l-3,-1l3,-1Z" />
                <path d="M60,50l0.9,2.7l2.7,0.9l-2.7,0.9l-0.9,2.7l-0.9,-2.7l-2.7,-0.9l2.7,-0.9Z" />
            </g>
        </svg>
        <svg class="hz-comet-star" viewBox="-20 -20 40 40"><path d="M0,-20L2.6,-2.6L13,0L2.6,2.6L0,20L-2.6,2.6L-13,0L-2.6,-2.6Z" /><path d="M0,-8L1.4,-1.4L8,0L1.4,1.4L0,8L-1.4,1.4L-8,0L-1.4,-1.4Z" transform="rotate(45)" /></svg>
    </div>
    @foreach (['a', 'b', 'c'] as $cloud)
        <svg class="hz-cloud hz-cloud-{{ $cloud }}" viewBox="0 0 300 90"><path fill="currentColor" d="M30,72C4,72 4,46 28,45C30,22 62,14 78,33C92,6 140,4 152,35C170,20 200,26 204,47C232,41 252,54 246,68C244,73 238,72 234,72Z" /></svg>
    @endforeach
    <div class="hz-overcast"></div>
    <svg class="hz-gusts" viewBox="0 0 1600 600" preserveAspectRatio="xMidYMid slice">
        <path pathLength="1000" style="--d: 0s" d="M1650,150C1320,100 1160,200 900,150S520,100 400,160c-44,22-76-20-40-38c28-14 48,24 16,38" />
        <path pathLength="1000" style="--d: -1.9s" d="M1650,360C1400,320 1220,400 980,360S640,330 560,370" />
        <path pathLength="1000" style="--d: -0.8s" d="M1650,60C1380,30 1250,100 1040,70S760,40 680,90c-36,22-66-12-36-30c24-14 42,18 14,32" />
        <path pathLength="1000" style="--d: -3.1s" d="M1650,250C1300,220 1100,300 820,250S380,220 240,270" />
        <path pathLength="1000" style="--d: -1.3s" d="M1650,470C1420,440 1300,500 1120,470S900,450 840,490c-30,18-56-10-30-26" />
    </svg>
    <svg class="hz-holiday-sky" viewBox="0 0 1600 400"><g data-holiday-layer="sky"></g></svg>
    <canvas class="hz-fireworks" data-fireworks></canvas>
    <div class="hz-city">
        <div class="hz-advent">
            <span class="hz-advent-paper"></span>
            <span class="hz-advent-engraving"></span>
            <span class="hz-advent-ink"></span>
            <span class="hz-advent-colour"></span>
            <svg class="hz-advent-flame" viewBox="-10 -30 20 38" style="--x: 55.90%; --y: 53.87%; --i: 1"><path d="M0,-28C5,-17 9,-9 9,-2A9,9 0 0 1 -9,-2C-9,-9 -5,-17 0,-28Z" /><path class="hz-advent-core" d="M0,-16C3,-9 5,-5 5,-1A5,5 0 0 1 -5,-1C-5,-5 -3,-9 0,-16Z" /></svg>
            <svg class="hz-advent-flame" viewBox="-10 -30 20 38" style="--x: 54.71%; --y: 50.13%; --i: 2"><path d="M0,-28C5,-17 9,-9 9,-2A9,9 0 0 1 -9,-2C-9,-9 -5,-17 0,-28Z" /><path class="hz-advent-core" d="M0,-16C3,-9 5,-5 5,-1A5,5 0 0 1 -5,-1C-5,-5 -3,-9 0,-16Z" /></svg>
            <svg class="hz-advent-flame" viewBox="-10 -30 20 38" style="--x: 60.48%; --y: 49.16%; --i: 3"><path d="M0,-28C5,-17 9,-9 9,-2A9,9 0 0 1 -9,-2C-9,-9 -5,-17 0,-28Z" /><path class="hz-advent-core" d="M0,-16C3,-9 5,-5 5,-1A5,5 0 0 1 -5,-1C-5,-5 -3,-9 0,-16Z" /></svg>
            <svg class="hz-advent-flame" viewBox="-10 -30 20 38" style="--x: 61.56%; --y: 51.67%; --i: 4"><path d="M0,-28C5,-17 9,-9 9,-2A9,9 0 0 1 -9,-2C-9,-9 -5,-17 0,-28Z" /><path class="hz-advent-core" d="M0,-16C3,-9 5,-5 5,-1A5,5 0 0 1 -5,-1C-5,-5 -3,-9 0,-16Z" /></svg>
        </div>
        <span class="hz-city-paper"></span>
        <span class="hz-city-engraving"></span>
        <span class="hz-city-ink"></span>
        <span class="hz-city-windows hz-city-windows-a"></span>
        <span class="hz-city-windows hz-city-windows-b"></span>
        <span class="hz-city-windows hz-city-windows-c"></span>
        <span class="hz-city-windows hz-city-windows-d"></span>
        <div class="hz-decor">
            <div class="hz-kings">
                <span class="hz-kings-paper"></span>
                <span class="hz-kings-engraving"></span>
                <span class="hz-kings-ink"></span>
                <span class="hz-kings-colour"></span>
            </div>
            <span class="hz-decor-paper"></span>
            <span class="hz-decor-engraving"></span>
            <span class="hz-decor-ink"></span>
            <span class="hz-decor-colour"></span>
            <span class="hz-decor-lights hz-decor-lights-a"></span>
            <span class="hz-decor-lights hz-decor-lights-b"></span>
            <svg class="hz-decor-star" viewBox="-20 -20 40 40" style="--x: 47.45%; --y: 7.66%"><path d="M0,-19L5.2,-6.2L18.6,-5.9L8,2.4L11.8,15.4L0,7.8L-11.8,15.4L-8,2.4L-18.6,-5.9L-5.2,-6.2Z" /></svg>
        </div>
        <span class="hz-new-year" data-new-year hidden></span>
        <span class="hz-beacon" style="--x: 39.89%; --y: 3.05%; --d: 0s"></span>
        <span class="hz-beacon" style="--x: 24.95%; --y: 53.49%; --d: -0.55s"></span>
        <span class="hz-beacon" style="--x: 75.62%; --y: 58.14%; --d: -1.1s"></span>
    </div>
    <div class="hz-mist"></div>
    <div class="hz-rain"><i></i><i></i><i></i></div>
    <div class="hz-snow"><i></i><i></i><i></i></div>
    <div class="hz-leaves" data-leaves></div>
    <div class="hz-ground"></div>
</div>
