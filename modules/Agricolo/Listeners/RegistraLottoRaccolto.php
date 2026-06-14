<?php

namespace Modules\Agricolo\Listeners;

use App\Events\WorkOrder\WorkOrderCompleted;
use Illuminate\Support\Facades\Log;

class RegistraLottoRaccolto
{
    public function handle(WorkOrderCompleted $event): void
    {
        Log::info('[Agricolo] WorkOrder completato', [
            'work_order' => $event->workOrder->work_order_number ?? $event->workOrder->id,
        ]);
    }
}
