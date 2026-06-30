<?php

namespace App\Http\Controllers\Api\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Api\CreateLeaveRequest;
use App\Services\LeaveService;
use App\Http\Support\Api\ApiResponse;
use App\Http\Resources\LeaveResource;

class LeaveController extends Controller
{
    public function __construct(protected LeaveService $leaveService)
    {
    }
    public function store(CreateLeaveRequest $request)
    {
        $leave = $this->leaveService->createLeave($request->validated());

        return ApiResponse::success(
            new LeaveResource($leave),
            "Leave Created"
        );

    }
}
