<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DeactivateExpiredAccounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deactivate-expired-accounts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Calculate the threshold (6 months ago from today)
        $threshold = now()->subMonths(6);

        // Update status from 'Active' to 'Inactive' for expired students
        $deactivatedCount = \App\Models\User::where('account_status', 'Active')
            ->where('role', 'Student')
            ->where('created_at', '<', $threshold)
            ->update(['account_status' => 'Inactive']);

        $this->info("Successfully deactivated {$deactivatedCount} student accounts.");
    }
}
