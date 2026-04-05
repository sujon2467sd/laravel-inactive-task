<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Jobs\SendInactiveReminderJob;
use Illuminate\Console\Command;
use Carbon\Carbon;

class DetectInactiveUsers extends Command
{
    protected $signature = 'users:detect-inactive';
    protected $description = 'Detect inactive users and dispatch reminder jobs';

    public function handle()
    {
        $days = config('services.inactivity.days');
        $thresholdDate = Carbon::now()->subDays($days);

        // who are not logged in for the last 7 days
        // who have not been reminded today
        User::where('last_login_at', '<=', $thresholdDate)
            ->where(function ($query) {
                $query->whereNull('last_reminded_at')
                      ->orWhere('last_reminded_at', '<', Carbon::today());
            })
            ->chunk(100, function ($users) {
                foreach ($users as $user) {
                    SendInactiveReminderJob::dispatch($user);
                }
            });

        $this->info('Inactive users detected and jobs dispatched!');
    }
}
