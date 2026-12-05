<?php

namespace App\Services\V1\Auth;

use App\Http\Requests\V1\Auth\RegisterRequest;
use App\Jobs\SendWelcomeEmailJob;
use App\Mail\WelcomeMail;
use App\Models\Customer;
use Illuminate\Support\Facades\Mail;

class RegisterService
{
    public function register(array $data): Customer
    {
        $customer = Customer::create($data);

        SendWelcomeEmailJob::dispatch($customer)->afterCommit();

        return $customer;
    }
}
