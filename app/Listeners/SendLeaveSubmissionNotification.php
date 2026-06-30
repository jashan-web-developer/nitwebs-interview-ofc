<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\LeaveRequestSubmitted;



class SendLeaveSubmissionNotification implements ShouldQueue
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
    public function handle(LeaveRequestSubmitted $event): void
    {
        info("Send email for leave with id: {$event->leave->id}");
    }
}
