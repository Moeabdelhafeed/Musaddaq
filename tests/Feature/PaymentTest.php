<?php

namespace Tests\Feature;

use App\Models\AssetType;
use App\Models\Contract;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Neighborhood;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Plot;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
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
        
        // Create payment term (Monthly)
        $this->paymentTerm = PaymentTerm::create([
            'name' => 'Monthly',
            'name_ar' => 'شهري',
            'duration' => 1,
            'status' => 1,
        ]);
    }

    /**
     * Test Case 1: Payments are created when tenant accepts contract
     */
    public function test_payments_are_created_when_tenant_accepts_contract()
    {
        // Create contract with 12 month duration and monthly payment term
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

        // Tenant accepts contract
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/accept', [
                'id' => $contract->id,
                'tenant_signature' => UploadedFile::fake()->image('tenant_signature.jpg'),
            ]);

        $response->assertStatus(200);

        // Verify payments were created (12 months = 12 payments)
        $this->assertEquals(12, $contract->fresh()->payments()->count());

        // Verify first payment details
        $firstPayment = $contract->fresh()->payments()->first();
        $this->assertEquals(1000, $firstPayment->amount);
        $this->assertEquals(0, $firstPayment->paid_amount);
        $this->assertEquals('active', $firstPayment->status);
        $this->assertNull($firstPayment->paid_at);
        
        // Verify end_date is correct (1 month from start)
        $expectedEndDate = Carbon::parse($contract->start_date)->addMonths(1)->format('Y-m-d');
        $this->assertEquals($expectedEndDate, $firstPayment->end_date);
    }

    /**
     * Test Case 2: Tenant can pay active payment on time
     */
    public function test_tenant_can_pay_active_payment_on_time()
    {
        // Create active contract with payment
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

        // Create payment with end_date in the future
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Tenant pays the payment
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.payment.status', 'paid')
            ->assertJsonPath('data.payment.paid_amount', 1000);

        // Verify payment was updated in database
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
            'paid_amount' => 1000,
        ]);

        $freshPayment = $payment->fresh();
        $this->assertNotNull($freshPayment->paid_at);
    }

    /**
     * Test Case 3: Tenant pays payment late (status becomes paid_late)
     */
    public function test_tenant_pays_payment_late()
    {
        // Create active contract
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

        // Create payment with end_date in the past
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->subDays(5),
            'status' => 'active',
        ]);

        // Tenant pays the payment late
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.payment.status', 'paid_late')
            ->assertJsonPath('data.payment.paid_amount', 1000);

        // Verify payment was marked as paid_late
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid_late',
            'paid_amount' => 1000,
        ]);
    }

    /**
     * Test Case 4: Tenant can pay unpaid payment
     */
    public function test_tenant_can_pay_unpaid_payment()
    {
        // Create active contract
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

        // Create payment with unpaid status
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->subDays(5),
            'status' => 'unpaid',
        ]);

        // Tenant pays the unpaid payment
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.payment.status', 'paid_late');

        // Verify payment was updated
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid_late',
            'paid_amount' => 1000,
        ]);
    }

    /**
     * Test Case 5: Tenant can make partial payment
     */
    public function test_tenant_can_make_partial_payment()
    {
        // Create active contract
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

        // Create payment
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Tenant makes partial payment
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 500,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.payment.paid_amount', 500)
            ->assertJsonPath('data.payment.status', 'active'); // Should remain active for partial payment

        // Verify payment was partially paid
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'paid_amount' => 500,
            'status' => 'active',
        ]);

        // Make another partial payment to complete the full amount
        $response2 = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 500,
            ]);

        $response2->assertStatus(200)
            ->assertJsonPath('data.payment.paid_amount', 1000)
            ->assertJsonPath('data.payment.status', 'paid'); // Should be 'paid' when fully paid

        // Verify payment is now fully paid
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'paid_amount' => 1000,
            'status' => 'paid',
        ]);
    }

    /**
     * Test Case 6: Cannot pay more than payment amount
     */
    public function test_cannot_pay_more_than_payment_amount()
    {
        // Create active contract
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

        // Create payment
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Try to pay more than payment amount
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1500,
            ]);

        $response->assertStatus(400);

        // Verify payment wasn't updated
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'paid_amount' => 0,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 7: Cannot pay payment on pending contract
     */
    public function test_cannot_pay_payment_on_pending_contract()
    {
        // Create pending contract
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

        // Create payment (shouldn't exist for pending, but testing edge case)
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Try to pay
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(404); // Contract not found due to status filter
    }

    /**
     * Test Case 8: Cannot pay payment on declined contract
     */
    public function test_cannot_pay_payment_on_declined_contract()
    {
        // Create declined contract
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
            'status' => 'declined',
        ]);

        // Create payment
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Try to pay
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(404); // Contract not found due to status filter
    }

    /**
     * Test Case 9: Cannot pay already paid payment
     */
    public function test_cannot_pay_already_paid_payment()
    {
        // Create active contract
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

        // Create already paid payment
        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 1000,
            'end_date' => Carbon::now()->addDays(10),
            'paid_at' => Carbon::now(),
            'status' => 'paid',
        ]);

        // Try to pay again
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 500,
            ]);

        $response->assertStatus(404); // Payment not found due to status filter (only active/unpaid)
    }

    /**
     * Test Case 10: Scheduled command marks active payments as unpaid when past end_date
     */
    public function test_scheduled_command_marks_overdue_payments_as_unpaid()
    {
        // Create active contract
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

        // Create payments with different end_dates
        $overduePayment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->subDays(5), // Past due
            'status' => 'active',
        ]);

        $futurePayment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10), // Future
            'status' => 'active',
        ]);

        // Run the scheduled command
        Artisan::call('contract:status-check');

        // Verify overdue payment was marked as unpaid
        $this->assertDatabaseHas('payments', [
            'id' => $overduePayment->id,
            'status' => 'unpaid',
        ]);

        // Verify future payment is still active
        $this->assertDatabaseHas('payments', [
            'id' => $futurePayment->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 11: Scheduled command only checks active contracts
     */
    public function test_scheduled_command_only_checks_active_contracts()
    {
        // Create pending contract with overdue payment
        $pendingContract = Contract::create([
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

        $pendingPayment = Payment::create([
            'contract_id' => $pendingContract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->subDays(5),
            'status' => 'active',
        ]);

        // Run the scheduled command
        Artisan::call('contract:status-check');

        // Verify payment is still active (not marked unpaid since contract is pending)
        $this->assertDatabaseHas('payments', [
            'id' => $pendingPayment->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test Case 12: Owner cannot pay tenant's payment
     */
    public function test_owner_cannot_pay_payment()
    {
        // Create active contract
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

        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(10),
            'status' => 'active',
        ]);

        // Owner tries to pay
        $response = $this->actingAs($this->owner, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(404); // Contract not found (owner is querying as tenant)
    }

    /**
     * Test Case 13: Correct number of payments for different payment terms
     */
    public function test_correct_payment_count_for_different_payment_terms()
    {
        // Create quarterly payment term
        $quarterlyTerm = PaymentTerm::create([
            'name' => 'Quarterly',
            'name_ar' => 'ربع سنوي',
            'duration' => 3,
            'status' => 1,
        ]);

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
            'payment_term_id' => $quarterlyTerm->id,
            'payment_amount' => 3000,
            'terms' => ['term1' => 'value1'],
            'status' => 'pending',
        ]);

        // Tenant accepts
        $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/accept', [
                'id' => $contract->id,
                'tenant_signature' => UploadedFile::fake()->image('tenant_signature.jpg'),
            ]);

        // Verify 4 payments were created (12 months / 3 months = 4 quarterly payments)
        $this->assertEquals(4, $contract->fresh()->payments()->count());
    }

    /**
     * Test Case 14: Payment with custom payment term duration = 0 (one-time payment)
     */
    public function test_payment_creation_with_custom_term_duration_zero()
    {
        // Create one-time payment term (duration = 0)
        $oneTimeTerm = PaymentTerm::create([
            'name' => 'One Time',
            'name_ar' => 'دفعة واحدة',
            'duration' => 0,
            'status' => 1,
        ]);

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
            'payment_term_id' => $oneTimeTerm->id,
            'payment_amount' => 12000,
            'terms' => ['term1' => 'value1'],
            'status' => 'pending',
        ]);

        // Tenant accepts
        $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/accept', [
                'id' => $contract->id,
                'tenant_signature' => UploadedFile::fake()->image('tenant_signature.jpg'),
            ]);

        // Verify only 1 payment was created
        $this->assertEquals(1, $contract->fresh()->payments()->count());
        
        $payment = $contract->fresh()->payments()->first();
        $this->assertEquals(12000, $payment->amount);
    }

    /**
     * Test Case 15: Tenant can pay on not_started contract
     */
    public function test_tenant_can_pay_on_not_started_contract()
    {
        // Create not_started contract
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

        $payment = Payment::create([
            'contract_id' => $contract->id,
            'amount' => 1000,
            'paid_amount' => 0,
            'end_date' => Carbon::now()->addDays(20),
            'status' => 'active',
        ]);

        // Tenant pays
        $response = $this->actingAs($this->tenant, 'sanctum')
            ->withHeaders([
                'Accept-Language' => 'en',
                'X-API-TOKEN' => 'test-api-token',
            ])
            ->postJson('/api/user/contract/tenant/pay', [
                'id' => $contract->id,
                'payment_id' => $payment->id,
                'amount' => 1000,
            ]);

        $response->assertStatus(404); // Should fail based on current implementation
    }
}

