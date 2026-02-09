<?php

namespace Database\Seeders;

use App\Models\Price;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prices = [
            [
                'key' => 'certificate',
                'value' => 0.000,
            ],
            [
                'key' => 'contract_certificate',
                'value' => 0.000,
            ],
        ];

        foreach ($prices as $price) {
            Price::updateOrCreate(
                ['key' => $price['key']],
                ['value' => $price['value']]
            );
        }

        $this->command->info('Prices seeded successfully!');
    }
}
