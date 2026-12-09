<?php

declare(strict_types=1);

use App\Enums\Locale;
use App\Models\Sensor;
use Illuminate\Support\Str;

it('serves English at the root without a language preference', function (): void {
    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertSee('Checked against a professional station')
        ->assertCookie(Locale::COOKIE, 'en');
});

it('serves Czech under the cs prefix', function (string $page, string $heading): void {
    $this->get(route('cs.'.$page))
        ->assertOk()
        ->assertSee('<html lang="cs"', false)
        ->assertSee($heading)
        ->assertCookie(Locale::COOKIE, 'cs');
})->with([
    'overview' => ['overview', 'Ověřeno proti profesionální stanici'],
    'charts' => ['charts', 'Zrušit přiblížení'],
    'comparison' => ['comparison', 'Porovnání se stínovou referencí'],
]);

it('redirects a first visit from a Czech browser to the Czech page, query included', function (): void {
    $this->withHeader('Accept-Language', 'cs-CZ,cs;q=0.9,en;q=0.8')
        ->get(route('charts', ['from' => 1_700_000_000]))
        ->assertRedirect('/cs/charts?from=1700000000');
});

it('keeps English for a browser that prefers a language the site does not offer', function (): void {
    $this->withHeader('Accept-Language', 'de-DE,de;q=0.9')
        ->get(route('overview'))
        ->assertOk()
        ->assertSee('<html lang="en"', false);
});

it('keeps English for a Czech browser that already chose a language', function (): void {
    $this->withHeader('Accept-Language', 'cs-CZ,cs;q=0.9')
        ->withCookie(Locale::COOKIE, 'cs')
        ->get(route('overview'))
        ->assertOk()
        ->assertSee('<html lang="en"', false)
        ->assertCookie(Locale::COOKIE, 'en');
});

it('links the same page in every language, keeping the chosen sensor', function (): void {
    Sensor::factory()->create(['name' => 'first']);
    $selectedSensor = Sensor::factory()->create(['name' => 'second']);
    $query = ['sensor' => $selectedSensor->slug];

    $this->get(route('cs.charts', $query))
        ->assertOk()
        ->assertSee('href="'.route('charts', $query).'" hreflang="en"', false)
        ->assertSee('href="'.route('cs.charts', $query).'" hreflang="cs"', false)
        ->assertSee('href="'.route('cs.overview', $query).'"', false)
        ->assertSee('href="'.route('cs.comparison', $query).'"', false)
        ->assertSee('<link rel="alternate" hreflang="en" href="'.route('charts').'">', false)
        ->assertSee('<link rel="alternate" hreflang="cs" href="'.route('cs.charts').'">', false);
});

it('prints the chart texts for the script in the page language', function (): void {
    $this->get(route('cs.charts'))
        ->assertOk()
        ->assertSee('<script type="application/json" id="translations">{"site_name":"Balkonov\\u00e1 stanice"', false);
});

it('keeps Czech on a Livewire update from a Czech page', function (): void {
    $page = $this->get(route('cs.charts'))->assertOk()->content();
    $snapshot = Str::match('/wire:snapshot="([^"]+)"/', $page);

    $response = $this->withHeader('X-Livewire', 'true')
        ->postJson(route('default-livewire.update'), [
            'components' => [[
                'snapshot' => html_entity_decode($snapshot),
                'updates' => [],
                'calls' => [['method' => 'resetZoom', 'params' => [], 'metadata' => []]],
            ]],
        ])
        ->assertOk();

    expect($response->json('components.0.effects.html'))->toContain('Zrušit přiblížení');
});
