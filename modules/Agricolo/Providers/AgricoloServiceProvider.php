<?php

namespace Modules\Agricolo\Providers;

use App\Events\WorkOrder\WorkOrderCompleted;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Agricolo\Listeners\RegistraLottoRaccolto;

class AgricoloServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../views', 'agricolo');

        Event::listen(WorkOrderCompleted::class, RegistraLottoRaccolto::class);
    }
}
