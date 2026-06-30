<?php

namespace App\Services;
use Carbon\CarbonPeriod;
use App\Exceptions\LeaveException;
use App\Models\Leave;
use App\Events\LeaveRequestSubmitted;

class LeaveService
{
    protected function ensureDatesNotOverlappingWithExistingLeaves($startDate, $endDate): void
    {
        // can use chunks if there is thousands of rows in leaves
        // which is quite impossible in real world situations.
        $userLeaves = auth()->user()->leaves()
                ->where('start_date', '>=', today())
                ->get(['id', 'start_date', 'end_date']);
                
        $userLeaveDates = CarbonPeriod::create($startDate, $endDate)->toArray();
        
        $userExistedLeaveDates = [];
        foreach ($userLeaves as $userLeave){
            $period = CarbonPeriod::create($userLeave->start_date, $userLeave->end_date);
            $userExistedLeaveDates = array_merge($userExistedLeaveDates, $period->toArray());
        }

        $overlappedDates = array_intersect($userExistedLeaveDates, $userLeaveDates);
        if (count($overlappedDates) > 0){
            LeaveException::datesOverlapped($overlappedDates);
        }
    }

    public function createLeave(array $data): Leave
    {
        $this->ensureDatesNotOverlappingWithExistingLeaves($data['start_date'], $data['end_date']);
        $leave = auth()->user()->leaves()->create($data);
        LeaveRequestSubmitted::dispatch($leave);
        
        return $leave;
    }

}