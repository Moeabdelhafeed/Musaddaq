<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Terminate;
use App\Models\Reason;
use App\Models\User;
use App\Models\Governorate;
use App\Models\District;
use App\Models\Village;
use App\Models\Plot;
use App\Models\Neighborhood;
use App\Models\AssetType;
use App\Models\PaymentTerm;
use App\Models\Type;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ContractSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::where('phone_number', '962796200286')->first();
        $tenant = User::where('phone_number', '962795025517')->first();

        if (!$owner || !$tenant) {
            $this->command->error('Users not found. Please run UserSeeder first.');
            return;
        }

        $governorate = Governorate::first();
        $district = District::where('governorate_id', $governorate->id)->first();
        $village = Village::where('district_id', $district->id)->first();
        $plot = Plot::where('village_id', $village->id)->first();
        $neighborhood = Neighborhood::first(); // Assuming some exists

        $housingType = Type::where('name', 'Housing')->first();
        $commercialType = Type::where('name', 'Commercial')->first();

        $assetTypes = AssetType::where('status', 1)->get();
        $paymentTerms = PaymentTerm::where('status', 1)->get();

        $statuses = ['pending', 'not_started', 'active', 'declined', 'completed'];

        foreach ($statuses as $status) {
            $contract = Contract::create([
                'owner_id' => $owner->id,
                'owner_phone_number' => $owner->phone_number,
                'tenant_id' => $tenant->id,
                'tenant_phone_number' => $tenant->phone_number,
                'type_id' => ($status == 'active' ? $housingType->id : $commercialType->id),
                'governorate_id' => $governorate->id,
                'district_id' => $district->id,
                'village_id' => $village->id,
                'plot_id' => $plot->id,
                'neighborhood_id' => $neighborhood->id,
                'exact_location' => 'Street ' . rand(1, 100),
                'asset_number' => 'ASSET-' . rand(1000, 9999),
                'asset_type_id' => $assetTypes->random()->id,
                'start_date' => Carbon::now()->subMonths(rand(1, 6)),
                'duration' => 12,
                'payment_term_id' => $paymentTerms->random()->id,
                'payment_amount' => rand(100, 1000),
                'status' => $status,
                'terms' => ['Standard Contract Terms'],
            ]);

            if ($status == 'declined') {
                Reason::create([
                    'contract_id' => $contract->id,
                    'user_id' => $tenant->id,
                    'reason' => 'The tenant declined the contract due to price concerns.',
                    'type' => 'declined',
                ]);
            }
        }

        // Terminated by Owner
        $contractOwnerTerminated = Contract::create([
            'owner_id' => $owner->id,
            'owner_phone_number' => $owner->phone_number,
            'tenant_id' => $tenant->id,
            'tenant_phone_number' => $tenant->phone_number,
            'type_id' => $housingType->id,
            'governorate_id' => $governorate->id,
            'district_id' => $district->id,
            'village_id' => $village->id,
            'plot_id' => $plot->id,
            'neighborhood_id' => $neighborhood->id,
            'exact_location' => 'Owner Terminated Location',
            'asset_number' => 'ASSET-TERM-OWNER',
            'asset_type_id' => $assetTypes->random()->id,
            'start_date' => Carbon::now()->subMonths(10),
            'duration' => 12,
            'payment_term_id' => $paymentTerms->random()->id,
            'payment_amount' => 500,
            'status' => 'active',
            'terms' => ['Standard Contract Terms'],
        ]);

        Terminate::create([
            'contract_id' => $contractOwnerTerminated->id,
            'owner_terminated' => true,
            'tenant_terminated' => null,
            'terminated_at' => Carbon::now(),
        ]);

        Reason::create([
            'contract_id' => $contractOwnerTerminated->id,
            'user_id' => $owner->id,
            'reason' => 'Owner decided to sell the property.',
            'type' => 'terminated',
        ]);

        // Terminated by Tenant
        $contractTenantTerminated = Contract::create([
            'owner_id' => $owner->id,
            'owner_phone_number' => $owner->phone_number,
            'tenant_id' => $tenant->id,
            'tenant_phone_number' => $tenant->phone_number,
            'type_id' => $commercialType->id,
            'governorate_id' => $governorate->id,
            'district_id' => $district->id,
            'village_id' => $village->id,
            'plot_id' => $plot->id,
            'neighborhood_id' => $neighborhood->id,
            'exact_location' => 'Tenant Terminated Location',
            'asset_number' => 'ASSET-TERM-TENANT',
            'asset_type_id' => $assetTypes->random()->id,
            'start_date' => Carbon::now()->subMonths(8),
            'duration' => 12,
            'payment_term_id' => $paymentTerms->random()->id,
            'payment_amount' => 750,
            'status' => 'active',
            'terms' => ['Standard Contract Terms'],
        ]);

        Terminate::create([
            'contract_id' => $contractTenantTerminated->id,
            'owner_terminated' => null,
            'tenant_terminated' => true,
            'terminated_at' => Carbon::now(),
        ]);

        Reason::create([
            'contract_id' => $contractTenantTerminated->id,
            'user_id' => $tenant->id,
            'reason' => 'Tenant is moving to another city.',
            'type' => 'terminated',
        ]);

        // Terminated by Both (Mutual)
        $contractMutualTerminated = Contract::create([
            'owner_id' => $owner->id,
            'owner_phone_number' => $owner->phone_number,
            'tenant_id' => $tenant->id,
            'tenant_phone_number' => $tenant->phone_number,
            'type_id' => $housingType->id,
            'governorate_id' => $governorate->id,
            'district_id' => $district->id,
            'village_id' => $village->id,
            'plot_id' => $plot->id,
            'neighborhood_id' => $neighborhood->id,
            'exact_location' => 'Mutual Termination Location',
            'asset_number' => 'ASSET-TERM-MUTUAL',
            'asset_type_id' => $assetTypes->random()->id,
            'start_date' => Carbon::now()->subMonths(12),
            'duration' => 12,
            'payment_term_id' => $paymentTerms->random()->id,
            'payment_amount' => 600,
            'status' => 'terminated',
            'terms' => ['Standard Contract Terms'],
        ]);

        Terminate::create([
            'contract_id' => $contractMutualTerminated->id,
            'owner_terminated' => true,
            'tenant_terminated' => true,
            'terminated_at' => Carbon::now(),
        ]);

        Reason::create([
            'contract_id' => $contractMutualTerminated->id,
            'user_id' => $owner->id,
            'reason' => 'Mutual agreement to end the contract early.',
            'type' => 'terminated',
        ]);

        $this->command->info('Contract seeders created successfully!');
    }
}
