<?php

declare(strict_types=1);

use App\Livewire\Overview;
use App\Models\Sensor;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;

it('describes the page for search results', function (): void {
    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('<meta name="description" content="Temperature, humidity and pressure from a balcony in Plzeň.', escape: false);
});

it('loads the bundled font faces', function (): void {
    $this->partialMock(Vite::class)
        ->shouldReceive('fonts')
        ->once()
        ->andReturn(new HtmlString('<style id="bundled-fonts"></style>'));

    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('<style id="bundled-fonts"></style>', escape: false);
});

it('serves the station mark as the favicon', function (): void {
    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('href="/favicon.svg"', escape: false)
        ->assertSee('href="/favicon.ico"', escape: false);

    expect(public_path('favicon.svg'))->toBeReadableFile()
        ->and(public_path('favicon.ico'))->toBeReadableFile()
        ->and(public_path('apple-touch-icon.png'))->toBeReadableFile();
});

it('polls for readings that arrive while the page is open', function (): void {
    Livewire::test(Overview::class)->assertSee('wire:poll.60s', escape: false);
});

it('credits the author, the reference data and the source in the footer', function (): void {
    $this->travelTo(Date::parse('2026-12-31 23:30:00', 'UTC'));

    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('© 2027 <a class="link-ink inline-flex items-center gap-2.5" href="https://rajtik.com">', false)
        ->assertSee('alt="Vladislav Rajtmajer"', false)
        ->assertSee('ČHMÚ')
        ->assertSee('CC BY 4.0')
        ->assertSee('Karel Basta')
        ->assertSee('<a class="link-ink" href="https://creativecommons.org/licenses/by/3.0/">CC BY 3.0</a>', false)
        ->assertSee('https://github.com/rajtik76/weather-station');
});

it('returns 404 for the retired forecast page', function (): void {
    $this->get('/forecast')->assertNotFound();
});

it('links the remaining pages without offering forecasts', function (string $route, bool $hasSensorChoice): void {
    $query = [];

    if ($hasSensorChoice) {
        Sensor::factory()->create(['name' => 'first']);
        $selectedSensor = Sensor::factory()->create(['name' => 'second']);
        $query = ['sensor' => $selectedSensor->slug];
    }

    $this->get(route($route, $query))
        ->assertOk()
        ->assertSee('href="'.route('overview', $query).'"', false)
        ->assertSee('href="'.route('charts', $query).'"', false)
        ->assertSee('href="'.route('comparison', $query).'"', false)
        ->assertDontSee('/forecast', false)
        ->assertDontSee('id="fc-h"', false)
        ->assertDontSee('id="verdict-h"', false)
        ->assertDontSee('Next six hours');
})->with([
    'overview' => ['overview', false],
    'charts' => ['charts', false],
    'comparison' => ['comparison', false],
    'overview with selected sensor' => ['overview', true],
    'charts with selected sensor' => ['charts', true],
    'comparison with selected sensor' => ['comparison', true],
]);

it('loads the Umami tracker when a website id is configured', function (): void {
    config(['services.umami.website_id' => 'test-website-id']);

    $this->get(route('overview'))
        ->assertOk()
        ->assertSee('<script defer src="https://stats.rajtik.com/script.js" data-website-id="test-website-id" data-domains="weather.rajtik.com"></script>', false);
});

it('leaves the Umami tracker out without a website id', function (): void {
    config(['services.umami.website_id' => null]);

    $this->get(route('overview'))
        ->assertOk()
        ->assertDontSee('stats.rajtik.com/script.js', false);
});

it('previews every page with the Open Graph image when shared', function (string $route): void {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('<meta property="og:image" content="'.asset('og.png').'">', false)
        ->assertSee('<meta property="og:url" content="'.route($route).'">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

    expect(public_path('og.png'))->toBeReadableFile();
})->with(['overview', 'charts', 'comparison']);

it('sweeps the sky from midnight on the overview only', function (string $route, bool $sweeps): void {
    $response = $this->get(route($route))->assertOk();

    $sweeps
        ? $response->assertSee('data-intro', false)
        : $response->assertDontSee('data-intro', false);
})->with([
    'overview' => ['overview', true],
    'charts' => ['charts', false],
    'comparison' => ['comparison', false],
]);

it('carries a previewed day onto every page outside production only', function (string $route, string $environment, bool $previews): void {
    $this->app['env'] = $environment;

    $response = $this->get(route($route))->assertOk();

    $previews
        ? $response->assertSee('data-preview ', false)
        : $response->assertDontSee('data-preview ', false);
})->with([
    'charts locally' => ['charts', 'local', true],
    'comparison locally' => ['comparison', 'local', true],
    'charts in production' => ['charts', 'production', false],
]);
