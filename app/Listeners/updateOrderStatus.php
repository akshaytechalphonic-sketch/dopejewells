<?php

namespace App\Listeners;

use App\Events\SyncOrderStatus;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class updateOrderStatus
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SyncOrderStatus $event): void
    {
        //access orderItem as $event->orderItem 
        Log::info('Status Updated for item id: ' . $event->orderItem->id);

    }
}
