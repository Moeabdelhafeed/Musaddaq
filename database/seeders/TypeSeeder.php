<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Housing',
                'name_ar' => 'سكني',
                'status' => 1,
            ],
            [
                'name' => 'Commercial',
                'name_ar' => 'تجاري',
                'status' => 1,
            ],
        ];

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($types as $type) {
            // Check if type already exists
            $existing = Type::where('name', $type['name'])->first();

            if ($existing) {
                $existing->update($type);
                $updatedCount++;
            } else {
                Type::create($type);
                $createdCount++;
            }
        }

        $this->command->info('Types seeded successfully!');
        $this->command->info("New types created: {$createdCount}");
        $this->command->info("Existing types updated: {$updatedCount}");
        $this->command->info("Total types processed: " . ($createdCount + $updatedCount));

        // Display some statistics
        $activeCount = Type::where('status', 1)->count();
        $inactiveCount = Type::where('status', 0)->count();

        $this->command->info("Active types: {$activeCount}");
        $this->command->info("Inactive types: {$inactiveCount}");
    }
}
