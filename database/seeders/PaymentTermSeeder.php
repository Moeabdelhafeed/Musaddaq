<?php

namespace Database\Seeders;

use App\Models\PaymentTerm;
use Illuminate\Database\Seeder;

class PaymentTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentTerms = [
            [
                'name' => 'Monthly',
                'name_ar' => 'شهري',
                'duration' => 1,
                'status' => 1,
            ],
            [
                'name' => 'Quarterly',
                'name_ar' => 'ربع سنوي',
                'duration' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Semi-Annually',
                'name_ar' => 'نصف سنوي',
                'duration' => 6,
                'status' => 1,
            ],
            [
                'name' => 'Annually',
                'name_ar' => 'سنوي',
                'duration' => 12,
                'status' => 1,
            ],
            [
                'name' => 'Bi-Annually',
                'name_ar' => 'سنتان',
                'duration' => 24,
                'status' => 1,
            ],
            [
                'name' => 'Every 3 Years',
                'name_ar' => 'كل 3 سنوات',
                'duration' => 36,
                'status' => 1,
            ],
            [
                'name' => 'Every 5 Years',
                'name_ar' => 'كل 5 سنوات',
                'duration' => 60,
                'status' => 1,
            ],
            [
                'name' => 'One-time Payment',
                'name_ar' => 'دفعة واحدة',
                'duration' => 0,
                'status' => 1,
            ],
            // Inactive/Test Payment Terms
            [
                'name' => 'Custom Term',
                'name_ar' => 'مدة مخصصة',
                'duration' => 1,
                'status' => 0,
            ],
            [
                'name' => 'Development Payment',
                'name_ar' => 'دفعة تطوير',
                'duration' => 12,
                'status' => 0,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($paymentTerms as $paymentTerm) {
            // Check if payment term already exists
            $existing = PaymentTerm::where('name', $paymentTerm['name'])->first();

            if ($existing) {
                $existing->update($paymentTerm);
                $updatedCount++;
            } else {
                PaymentTerm::create($paymentTerm);
                $createdCount++;
            }
        }

        $this->command->info('Payment terms seeded successfully!');
        $this->command->info("New payment terms created: {$createdCount}");
        $this->command->info("Existing payment terms updated: {$updatedCount}");
        $this->command->info("Total payment terms processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = PaymentTerm::where('status', 1)->count();
        $inactiveCount = PaymentTerm::where('status', 0)->count();

        $this->command->info("Active payment terms: {$activeCount}");
        $this->command->info("Inactive payment terms: {$inactiveCount}");
    }
}
