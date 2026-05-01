<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\MongoLog;
use Illuminate\Support\Facades\Auth;

class ItemObserver
{
    //saving saved creating updateing a la vegada
    public function creating(Item $item): void
    {
        if (empty($item->power)) {
            $item->power = 1;
        }

        if ($item->type === 'consumable') {
            $item->slot = null;
        }
    }

    /**
     * Handle the Item "created" event.
     */
    public function created(Item $item): void
    {
        MongoLog::create([
            'action' => 'item_created',
            'user_id' => Auth::id(),
            'metadata' => [
                'item_id' => $item->id,
                'name' => $item->name,
            ],
            'created_at' => now(),
        ]);
    }

    /**
     * Handle the Item "updated" event.
     */
    public function updated(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "deleted" event.
     */
    public function deleted(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "restored" event.
     */
    public function restored(Item $item): void
    {
        //
    }

    /**
     * Handle the Item "force deleted" event.
     */
    public function forceDeleted(Item $item): void
    {
        //
    }
}
