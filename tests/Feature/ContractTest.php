<?php

namespace Tests\Feature;

use App\Models\AssetType;
use App\Models\Contract;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Neighborhood;
use App\Models\PaymentTerm;
use App\Models\Plot;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    protected $owner;
    protected $tenant;
    protected $governorate;
    protected $district;
    protected $village;
    protected $plot;
    protected $neighborhood;
    protected $assetType;
    protected $paymentTerm;

    protected function setUp(): void
    {
        parent::setUp();
        
        Storage::fake('public');
        
        // Create roles
        Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);
        
        // Create verified owner
        $this->owner = User::factory()->create([
            'role_id' => $userRole->id,
            'phone_number_verified_at' => now(),
            'id_verified_at' => now(),
        ]);
        
        // Create verified tenant
        $this->tenant = User::factory()->create([
            'role_id' => $userRole->id,
            'phone_number_verified_at' => now(),
            'id_verified_at' => now(),
        ]);
        
        // Create required location data
        $this->governorate = Governorate::create([
            'name' => 'Baghdad',
            'name_ar' => 'بغداد',
            'status' => 1,
        ]);
        
        $this->district = District::create([
            'name' => 'Karkh',
            'name_ar' => 'الكرخ',
            'governorate_id' => $this->governorate->id,
            'status' => 1,
        ]);
        
        $this->village = Village::create([
            'name' => 'Village 1',
            'name_ar' => 'قرية 1',
            'district_id' => $this->district->id,
            'status' => 1,
        ]);
        
        $this->plot = Plot::create([
            'name' => 'Plot 1',
            'name_ar' => 'قطعة 1',
            'village_id' => $this->village->id,
            'status' => 1,
        ]);
        
        $this->neighborhood = Neighborhood::create([
            'name' => 'Neighborhood 1',
            'name_ar' => 'حي 1',
            'plot_id' => $this->plot->id,
            'status' => 1,
        ]);
        
        // Create asset type
        $this->assetType = AssetType::create([
            'name' => 'Residential House',
            'name_ar' => 'منزل سكني',
            'status' => 1,
        ]);
        
        // Create payment term
        $this->paymentTerm = PaymentTerm::create([
            'name' => 'Monthly',
            'name_ar' => 'شهري',
            'duration' => 1,
            'status' => 1,
        ]);
    }

    /**
     * Helper method to get contract data
     */
    protected function getContractData($startDate, $duration = 12)
    {
        return [
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => $startDate,
            'duration' => $duration,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1', 'term2' => 'value2'],
            'owner_signature' => UploadedFile::fake()->image('signature.jpg'),
        ];
    }

    /**
     * Test Case 1: Owner sends new contract — Status = Pending
     */
    public function test_owner_creates_contract_status_is_pending()
    {
        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/create', $this->getContractData(Carbon::now()->addDays(10)->format('Y-m-d')));

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.owner_id', $this->owner->id)
            ->assertJsonPath('data.tenant_id', $this->tenant->id);
        
        $this->assertDatabaseHas('contracts', [
            'owner_id' => $this->owner->id,
            'tenant_id' => $this->tenant->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test Case 2: Tenant accepts with future start date — Status = Not Started
     */
    public function test_tenant_accepts_contract_with_future_start_date_status_is_not_started()
    {
        // Create contract with future start date
        $futureDate = Carbon::now()->addDays(10);
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => $futureDate,
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/accept', [
                'id' => $contract->id,
                'tenant_signature' => UploadedFile::fake()->image('tenant_signature.jpg'),
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'not_started');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'not_started',
        ]);
    }

    /**
     * Test Case 3: Tenant accepts with start date today or past — Status = Active
     */
    public function test_tenant_accepts_contract_with_past_or_today_start_date_status_is_active()
    {
        // Test with today's date
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/accept', [
                'id' => $contract->id,
                'tenant_signature' => UploadedFile::fake()->image('tenant_signature.jpg'),
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'active');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 4: Tenant declines contract — Status = Declined
     */
    public function test_tenant_declines_contract_status_is_declined()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now()->addDays(10),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/decline', [
                'id' => $contract->id,
                'reason' => 'Terms not acceptable',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'declined');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'declined',
        ]);

        $this->assertDatabaseHas('reasons', [
            'contract_id' => $contract->id,
            'user_id' => $this->tenant->id,
            'reason' => 'Terms not acceptable',
            'type' => 'declined',
        ]);
    }

    /**
     * Test Case 7: Owner requests termination (Active)
     */
    public function test_owner_requests_termination_on_active_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Owner needs property back',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => true,
            'tenant_terminated' => false,
        ]);

        $this->assertDatabaseHas('reasons', [
            'contract_id' => $contract->id,
            'user_id' => $this->owner->id,
            'reason' => 'Owner needs property back',
            'type' => 'terminated',
        ]);

        // Contract should still be active, waiting for tenant response
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 8: Tenant accepts termination (Active)
     */
    public function test_tenant_accepts_termination_on_active_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        // Owner requests termination first
        $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Owner needs property back',
            ]);

        $terminate = $contract->refresh()->terminate;

        // Tenant accepts termination
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/decide-terminate', [
                'terminate_id' => $terminate->id,
                'accepted' => true,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'terminated');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'terminated',
        ]);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => true,
            'tenant_terminated' => true,
        ]);
    }

    /**
     * Test Case 9: Tenant requests termination (Active)
     */
    public function test_tenant_requests_termination_on_active_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Tenant needs to relocate',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => false,
            'tenant_terminated' => true,
        ]);

        $this->assertDatabaseHas('reasons', [
            'contract_id' => $contract->id,
            'user_id' => $this->tenant->id,
            'reason' => 'Tenant needs to relocate',
            'type' => 'terminated',
        ]);

        // Contract should still be active, waiting for owner response
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 10: Owner accepts termination (Active)
     */
    public function test_owner_accepts_termination_on_active_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        // Tenant requests termination first
        $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Tenant needs to relocate',
            ]);

        $terminate = $contract->refresh()->terminate;

        // Owner accepts termination
        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/decide-terminate', [
                'terminate_id' => $terminate->id,
                'accepted' => true,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'terminated');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'terminated',
        ]);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => true,
            'tenant_terminated' => true,
        ]);
    }

    /**
     * Test Case 11: Tenant requests termination (Not Started)
     */
    public function test_tenant_requests_termination_on_not_started_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now()->addDays(10),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'not_started',
        ]);

        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Tenant changed mind',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => false,
            'tenant_terminated' => true,
        ]);

        $this->assertDatabaseHas('reasons', [
            'contract_id' => $contract->id,
            'user_id' => $this->tenant->id,
            'reason' => 'Tenant changed mind',
            'type' => 'terminated',
        ]);

        // Contract should still be not_started, waiting for owner response
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'not_started',
        ]);
    }

    /**
     * Test Case 12: Owner accepts termination (Not Started) - This was the failing case
     */
    public function test_owner_accepts_termination_on_not_started_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now()->addDays(10),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'not_started',
        ]);

        // Tenant requests termination first
        $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Tenant changed mind',
            ]);

        $terminate = $contract->refresh()->terminate;

        // Owner accepts termination
        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/decide-terminate', [
                'terminate_id' => $terminate->id,
                'accepted' => true,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.contract.status', 'terminated');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'terminated',
        ]);

        $this->assertDatabaseHas('terminates', [
            'contract_id' => $contract->id,
            'owner_terminated' => true,
            'tenant_terminated' => true,
        ]);
    }

    /**
     * Test Case 13: Owner tries to terminate directly without proper flow - Should fail
     * Note: Current implementation allows termination request. If you want to prevent
     * direct termination without request-accept flow, this test shows the expected behavior.
     */
    public function test_cannot_create_duplicate_termination_request()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        // First termination request
        $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Owner needs property back',
            ])->assertStatus(200);

        // Try to create another termination request - should fail
        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Another reason',
            ]);

        $response->assertStatus(400);
    }

    /**
     * Test Case 14: Try to terminate Declined contract - Should fail
     */
    public function test_cannot_terminate_declined_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now()->addDays(10),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'declined',
        ]);

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Trying to terminate',
            ]);

        $response->assertStatus(404); // Not found because of status filter
    }

    /**
     * Test Case 15: Try to terminate Completed contract - Should fail
     */
    public function test_cannot_terminate_completed_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now()->subMonths(12),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Trying to terminate',
            ]);

        $response->assertStatus(404); // Not found because of status filter
    }

    /**
     * Test Case 16: Try to terminate Terminated contract - Should fail
     */
    public function test_cannot_terminate_already_terminated_contract()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'terminated',
        ]);

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Trying to terminate again',
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
            ]);
    }

    /**
     * Additional Test: Tenant rejects termination request
     */
    public function test_tenant_rejects_termination_request()
    {
        $contract = Contract::create([
            'owner_id' => $this->owner->id,
            'owner_phone_number' => $this->owner->phone_number,
            'tenant_phone_number' => $this->tenant->phone_number,
            'tenant_id' => $this->tenant->id,
            'governorate_id' => $this->governorate->id,
            'district_id' => $this->district->id,
            'village_id' => $this->village->id,
            'plot_id' => $this->plot->id,
            'neighborhood_id' => $this->neighborhood->id,
            'exact_location' => 'Test Location',
            'asset_number' => 'ASSET-001',
            'asset_type_id' => $this->assetType->id,
            'start_date' => Carbon::now(),
            'duration' => 12,
            'payment_term_id' => $this->paymentTerm->id,
            'payment_amount' => 1000,
            'terms' => ['term1' => 'value1'],
            'status' => 'active',
        ]);

        // Owner requests termination
        $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/terminate', [
                'id' => $contract->id,
                'reason' => 'Owner needs property back',
            ]);

        $terminate = $contract->fresh()->terminate;

        // Tenant rejects termination
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/decide-terminate', [
                'terminate_id' => $terminate->id,
                'accepted' => false,
            ]);

        $response->assertStatus(200);

        // Contract should still be active
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'status' => 'active',
        ]);

        // Termination request should be deleted
        $this->assertDatabaseMissing('terminates', [
            'id' => $terminate->id,
        ]);
    }

    /**
     * Additional Test: Verify unverified tenant cannot be in contract
     */
    public function test_cannot_create_contract_with_unverified_tenant()
    {
        $unverifiedTenant = User::factory()->create([
            'role_id' => $this->owner->role_id,
            'phone_number_verified_at' => null,
            'id_verified_at' => null,
        ]);

        $data = $this->getContractData(Carbon::now()->addDays(10)->format('Y-m-d'));
        $data['tenant_id'] = $unverifiedTenant->id;

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/create', $data);

        $response->assertStatus(400);
    }

    /**
     * Additional Test: Owner cannot create contract with themselves
     */
    public function test_owner_cannot_create_contract_with_themselves()
    {
        $data = $this->getContractData(Carbon::now()->addDays(10)->format('Y-m-d'));
        $data['tenant_id'] = $this->owner->id;

        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/create', $data);

        $response->assertStatus(400);
    }
}

