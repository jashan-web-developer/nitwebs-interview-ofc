<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Api\LoginRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Support\Api\ApiResponse;


class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->validated())) {
            $token = auth()->user()->createToken("api");
            return ApiResponse::success([
                'token' => $token->plainTextToken,
            ]);
        }

        return ApiResponse::failed("Invalid credentials");
    }
}
