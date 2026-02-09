<?php

namespace App\Console\Commands;

use App\Models\Contract;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ContractCheckCommand extends Command
{
    protected $signature = 'contract:status-check';
    protected $description = 'Automatically update contract statuses based on start and end dates';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        
        // 2️⃣ Not started contracts: Activate if start date is today or in the past
        Contract::where('status', 'not_started')
            ->get()
            ->each(function ($contract) use ($today) {
                $start_date = Carbon::parse($contract->start_date)->toDateString();
                if ($today >= $start_date) {
                    $contract->status = 'active';
                    $contract->save();
                }
            });

        // 3️⃣ Active contracts: Complete if past end date
        Contract::where('status', 'active')
            ->get()
            ->each(function ($contract) use ($today) {
                $end_date = Carbon::parse($contract->start_date)
                                  ->addMonths($contract->duration)
                                  ->toDateString();

                if ($today > $end_date) {
                    $contract->status = 'completed';
                    $contract->save();
                }
            });

        $this->info('✅ Contract statuses updated successfully.');

        Contract::where('status', 'active')->get()->each(function ($contract) use ($today) {
            $payments = $contract->payments()->where('status', 'active')->get();
          foreach ($payments as $payment) {
            if ($payment->end_date < $today) {
                $payment->status = 'unpaid';
                $payment->save();
            }
          }
        });
    
    }

}
