<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Support\Api\ApiResponse;
use App\Models\Leave;
use App\Http\Resources\LeaveResourceCollection;
use App\Http\Requests\Api\ManageLeaveRequest;
use App\Services\LeaveService;
use App\Http\Resources\LeaveResource;

class LeaveController extends Controller
{
    public function __construct(public LeaveService $leaveService)
    {
    }

    public function list()
    {
        $leaves = Leave::paginate();

        return ApiResponse::success(
            new LeaveResourceCollection($leaves)
        );
    }

    public function manage(ManageLeaveRequest $request, Leave $leave)
    {
        $leave = $this->leaveService->manageAction($leave, $request->action);

        return ApiResponse::success(new LeaveResource($leave));
    }
}
