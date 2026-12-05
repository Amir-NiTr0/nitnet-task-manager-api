<?php

namespace App\Jobs;

use App\Mail\WelcomeMail;
use App\Models\Customer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public Customer $customer)
    {
    }

    public function handle(): void
    {
        Mail::to($this->customer->email)->send(new WelcomeMail($this->customer));
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Welcome email failed', [
            'customer_id' => $this->customer->id,
            'error' => $exception?->getMessage(),
        ]);
    }
}
