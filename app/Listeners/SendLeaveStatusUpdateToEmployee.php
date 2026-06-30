<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\LeaveRequestApproved;
use App\Events\LeaveRequestRejected;

class SendLeaveStatusUpdateToEmployee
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
    public function handle(LeaveRequestApproved|LeaveRequestRejected $event): void
    {
        info("Send leave status update to employe ", [
            'leave_id' => $event->leave->id,
            'employee_id' => $event->leave->employee->id,
            'status' => $event->leave->status,
        ]);
    }
}
