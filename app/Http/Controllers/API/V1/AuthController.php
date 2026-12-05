<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Http\Resources\V1\Auth\CustomerResource;
use App\Services\V1\Auth\RegisterService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private RegisterService $registerService
    )
    {
    }

    public function register(RegisterRequest $request)
    {
        $newCustomer = $this->registerService->register($request->validated());
        return CustomerResource::make($newCustomer);
    }

    public function login(Request $request)
    {
        dd(2);
    }

    public function logout(Request $request)
    {
        dd(3);
    }
}
