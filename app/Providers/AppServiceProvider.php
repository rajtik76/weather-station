<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Middleware\Localize;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict();
        Model::unguard();

        Livewire::addPersistentMiddleware([Localize::class]);

        if (app()->isProduction()) {
            DB::prohibitDestructiveCommands();
            URL::forceHttps();
        }
    }
}
