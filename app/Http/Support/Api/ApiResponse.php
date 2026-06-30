<?php

namespace App\Http\Support\Api;

use Illuminate\Http\JsonResponse;

class ApiResponse
{

    public static function success($data = [], $message = 'Success')
    {
        return response()->json([
            'is_success' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }


    public static function failed($message = "Request Failed", $data = [], $statusCode = 422)
    {
        return response()->json([
            'is_success' => false,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }
}