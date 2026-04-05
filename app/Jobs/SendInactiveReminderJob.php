<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendInactiveReminderJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $user) {}

    public function handle(): void
    {
        // রিমাইন্ডার সিমুলেশন (Log এ সেভ হবে)
        Log::info("Reminder sent to inactive user: {$this->user->email}");

        // রেকর্ড রাখা যে আজ রিমাইন্ডার পাঠানো হয়েছে
        $this->user->update(['last_reminded_at' => now()]);
    }
}
