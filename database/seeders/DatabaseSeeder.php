<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles, admin user, governorates and districts
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            GovernorateSeeder::class,
            DistrictSeeder::class,
            VillageSeeder::class,
            PlotSeeder::class,
            NeighborhoodSeeder::class,
            AssetTypeSeeder::class,
            TypeSeeder::class,
            ContractTermSeeder::class,
            PaymentTermSeeder::class,
            PriceSeeder::class,
            PagesSeeder::class,
            ContractSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
