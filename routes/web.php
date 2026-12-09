<?php

declare(strict_types=1);

use App\Enums\Locale;
use App\Http\Middleware\Localize;
use App\Livewire\Charts;
use App\Livewire\Comparison;
use App\Livewire\Overview;
use Illuminate\Support\Facades\Route;

foreach (Locale::cases() as $locale) {
    Route::prefix($locale->prefix())
        ->name($locale->routeName(''))
        ->middleware(Localize::class.':'.$locale->value)
        ->group(function (): void {
            Route::livewire('/', Overview::class)->name('overview');
            Route::livewire('/charts', Charts::class)->name('charts');
            Route::livewire('/comparison', Comparison::class)->name('comparison');
        });
}
