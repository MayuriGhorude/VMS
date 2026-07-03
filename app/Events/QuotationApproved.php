<?php

namespace App\Events;

use App\Models\Quotation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QuotationApproved
{
    use Dispatchable, SerializesModels;

    public $quotation;

    /**
     * Create a new event instance.
     */
    public function __construct(Quotation $quotation)
    {
        $this->quotation = $quotation;
    }
}
