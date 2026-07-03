<?php

namespace App\Events;

use App\Models\JobCard;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JobCardApproved
{
    use Dispatchable, SerializesModels;

    public $jobCard;

    /**
     * Create a new event instance.
     */
    public function __construct(JobCard $jobCard)
    {
        $this->jobCard = $jobCard;
    }
}
