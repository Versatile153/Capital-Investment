<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Investment;

class IncrementDailyEarnings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'earnings:increment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Increment daily earnings by 3% for all investments';

    /**
     * Execute the console command.
     *
     * @return int
     */
   public function handle()
{
    // Fetch all investments
    $investments = Investment::all();

    foreach ($investments as $investment) {
        // Apply percentage increments based on investment amount ranges
        if ($investment->amount >= 1000 && $investment->amount <= 10000) {
            $investment->earnings += $investment->amount * 0.012; // 1.2%
        } elseif ($investment->amount >= 500 && $investment->amount <= 5000) {
            $investment->earnings += $investment->amount * 0.008; // 0.8%
        } elseif ($investment->amount >= 5000 && $investment->amount <= 50000) {
            $investment->earnings += $investment->amount * 0.015; // 1.5%
        } elseif ($investment->amount >= 2000 && $investment->amount <= 20000) {
            $investment->earnings += $investment->amount * 0.018; // 1.8%
        } elseif ($investment->amount >= 2500 && $investment->amount <= 25000) {
            $investment->earnings += $investment->amount * 0.02; // 2%
        } elseif ($investment->amount >= 10000 && $investment->amount <= 100000) {
            $investment->earnings += $investment->amount * 0.025; // 2.5%
        } elseif ($investment->amount >= 8000 && $investment->amount <= 80000) {
            $investment->earnings += $investment->amount * 0.023; // 2.3%
        }

        // Save the updated investment record
        $investment->save();
    }

    // Output a success message
    $this->info('Daily earnings incremented successfully.');

    return Command::SUCCESS;
}

}
