<?php

namespace App\Events;

use App\Models\Consumption;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConsumptionApproved
{
    use Dispatchable, SerializesModels;

    public $consumption;

    /**
     * Create a new event instance.
     */
    public function __construct(Consumption $consumption)
    {
        $this->consumption = $consumption;
    }
}
