<?php
namespace App\Console\Commands;
use App\Models\Requests;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\PaymentDueReminderNotification;
use App\Notifications\PaymentOverdueNotification;
class RequestStatusCheckCommand extends Command
{
    protected $signature = 'request:status-check';
    protected $description = 'Automatically update request statuses based on issue and due dates';
    public function handle()
    {
        $now = Carbon::now(config('app.timezone'));
        $today = $now->toDateString();
        $fiveDaysFromNow = $now->copy()->addDays(5)->toDateString();
        // 0️⃣ Send Reminder 5 days before due_date
        $reminderPayments = Payment::with(['contract.tenant'])
            ->where('status', 'unpaid')
            ->whereDate('end_date', $fiveDaysFromNow)
            ->get();
        foreach ($reminderPayments as $payment) {
            $user = $payment->contract->tenant ?? null;
            if ($user) {
                $user->notify(new PaymentDueReminderNotification($payment));
            }
        }
        // 0.5️⃣ Send Overdue Notification 1 day AFTER due_date
        // i.e. if due_date was yesterday, today is overdue day
        $yesterday = $now->copy()->subDay()->toDateString();
        $overduePayments = Payment::with(['contract.tenant'])
            ->where('status', 'unpaid') // still unpaid
            ->whereDate('end_date', $yesterday)
            ->get();
        foreach ($overduePayments as $payment) {
            $user = $payment->contract->tenant ?? null;
            if ($user) {
                // You might update status to 'overdue' if you want a distinct status
                // $payment->update(['status' => 'overdue']);
                $user->notify(new PaymentOverdueNotification($payment));
            }
        }
        // 1️⃣ Update expired requests: unpaid requests past expiry date become expired
        $expiredCount = Requests::where('status', 'unpaid')
            ->whereNotNull('expiry_date')
            ->where('service_type', 'payment')
            ->where('expiry_date', '<', $now)
            ->update(['status' => 'expired']);

        Requests::where('status', 'unpaid')
            ->whereNotNull('expiry_date')
            ->where('service_type', '!=', 'payment')
            ->where('due_date', '<', $now)
            ->update(['status' => 'expired']);


        $totalUpdated = Requests::where('status', 'expired')->count();
        $this->info("✅ Request status check completed. Total expired requests: {$expiredCount}");
    }
}