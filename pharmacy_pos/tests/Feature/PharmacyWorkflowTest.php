<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Branch;
use App\Models\Medicine;
use App\Models\Shift;
use App\Models\User;
use Database\Seeders\DummyStockSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PharmacyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_registration_is_pending_until_an_admin_approves_it(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $this->get(route('register'))->assertOk();

        $response = $this->post(route('register.store'), [
            'name' => 'New Cashier',
            'email' => 'cashier@example.test',
            'branch_id' => $branch->id,
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
        ]);

        $response->assertRedirect(route('pos.login'));
        $user = User::where('email', 'cashier@example.test')->firstOrFail();
        $this->assertSame('pending', $user->status);
        $this->assertTrue($user->hasRole('Cashier'));

        $this->post(route('pos.login.store'), [
            'email' => $user->email,
            'password' => 'SecurePassword123',
        ])->assertSessionHasErrors('email');
    }

    public function test_checkout_consumes_earliest_expiring_stock_atomically(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $cashier = User::factory()->create(['branch_id' => $branch->id, 'status' => 'active']);
        $cashier->assignRole('Cashier');
        $medicine = Medicine::create([
            'brand_name' => 'Paracetamol 500',
            'generic_name' => 'Paracetamol',
            'dosage_form' => 'tablet',
            'strength' => '500 mg',
            'reorder_level' => 5,
        ]);
        $firstToExpire = Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'EARLY-EXPIRY',
            'purchase_rate' => 1,
            'mrp' => 2,
            'expiry_date' => today()->addMonths(3),
            'stock_qty' => 10,
        ]);
        $laterExpiry = Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'LATER-EXPIRY',
            'purchase_rate' => 1,
            'mrp' => 2.5,
            'expiry_date' => today()->addMonths(9),
            'stock_qty' => 10,
        ]);
        $shift = Shift::create([
            'user_id' => $cashier->id,
            'branch_id' => $branch->id,
            'opening_cash' => 100,
            'opened_at' => now(),
        ]);

        $response = $this->actingAs($cashier)->postJson('/api/pos/checkout', [
            'shift_id' => $shift->id,
            'items' => [['medicine_id' => $medicine->id, 'quantity' => 2]],
            'payment_type' => 'Cash',
            'paid_amount' => 10,
        ]);

        $response->assertCreated()->assertJsonPath('message', 'Sale completed.');
        $this->assertSame(8.0, (float) $firstToExpire->fresh()->stock_qty);
        $this->assertSame(10.0, (float) $laterExpiry->fresh()->stock_qty);
        $this->assertSame(4.0, (float) $shift->fresh()->cash_sales);
        $this->assertDatabaseHas('stock_movements', [
            'type' => 'sale',
            'reference' => $response->json('invoice_no'),
            'quantity' => -2,
        ]);
    }

    public function test_checkout_rejects_an_expired_batch(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $cashier = User::factory()->create(['branch_id' => $branch->id, 'status' => 'active']);
        $cashier->assignRole('Cashier');
        $medicine = Medicine::create([
            'brand_name' => 'Expired Medicine',
            'generic_name' => 'Example ingredient',
            'dosage_form' => 'tablet',
            'strength' => '10 mg',
            'reorder_level' => 0,
        ]);
        $batch = Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'EXPIRED',
            'purchase_rate' => 1,
            'mrp' => 2,
            'expiry_date' => today()->subDay(),
            'stock_qty' => 10,
        ]);
        $shift = Shift::create([
            'user_id' => $cashier->id,
            'branch_id' => $branch->id,
            'opening_cash' => 100,
            'opened_at' => now(),
        ]);

        $this->actingAs($cashier)
            ->getJson("/api/pos/medicines/{$medicine->id}/batches")
            ->assertOk()->assertJsonCount(0);

        $this->actingAs($cashier)->postJson('/api/pos/checkout', [
            'shift_id' => $shift->id,
            'items' => [['medicine_id' => $medicine->id, 'batch_id' => $batch->id, 'quantity' => 1]],
            'payment_type' => 'Cash',
            'paid_amount' => 2,
        ])->assertUnprocessable();

        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(10.0, (float) $batch->fresh()->stock_qty);
    }

    public function test_admin_inventory_pages_and_staff_pos_render(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $admin = User::factory()->create(['branch_id' => $branch->id]);
        $admin->assignRole('Super Admin');
        $medicine = Medicine::create([
            'brand_name' => 'Branch relation check',
            'generic_name' => 'Example ingredient',
            'dosage_form' => 'tablet',
            'strength' => '5 mg',
        ]);
        $batch = Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'RELATION-TEST',
            'purchase_rate' => 1,
            'mrp' => 2,
            'expiry_date' => today()->addMonth(),
            'stock_qty' => 3,
        ]);

        foreach ([
            '/admin',
            '/admin/medicines',
            '/admin/batches',
            '/admin/suppliers',
            '/admin/expiry',
            '/admin/reports',
            '/admin/users',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
        $this->assertSame($branch->id, $batch->fresh()->branch->id);

        $cashier = User::factory()->create(['branch_id' => $branch->id]);
        $cashier->assignRole('Cashier');
        $this->actingAs($cashier)->get('/pos')->assertOk();
    }

    public function test_shift_cash_movements_are_included_in_closeout_discrepancy(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $cashier = User::factory()->create(['branch_id' => $branch->id]);
        $cashier->assignRole('Cashier');

        $this->actingAs($cashier)->post(route('pos.shifts.open'), ['opening_cash' => 100])->assertRedirect();
        $shift = Shift::where('user_id', $cashier->id)->whereNull('closed_at')->firstOrFail();
        $this->post(route('pos.shifts.cash'), ['type' => 'cash_in', 'amount' => 10, 'reason' => 'Float top-up'])->assertRedirect();
        $this->post(route('pos.shifts.cash'), ['type' => 'cash_out', 'amount' => 5, 'reason' => 'Petty cash'])->assertRedirect();
        $this->post(route('pos.shifts.close'), ['closing_cash' => 120])->assertRedirect();

        $this->assertSame(105.0, (float) $shift->fresh()->system_expected_cash);
        $this->assertSame(15.0, (float) $shift->fresh()->discrepancy);
        $this->assertNotNull($shift->fresh()->closed_at);
        $this->assertDatabaseCount('audit_logs', 4);
    }

    public function test_admin_registration_command_uses_a_hidden_policy_checked_password_prompt(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->artisan('pharmacy:register-admin admin@example.test --name="Md Arafat"')
            ->expectsQuestion('New password (minimum 12 characters)', 'SecurePassword123')
            ->expectsQuestion('Confirm new password', 'SecurePassword123')
            ->expectsOutputToContain('Super Admin account admin@example.test is ready')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('Md Arafat', $admin->name);
        $this->assertSame('active', $admin->status);
        $this->assertTrue($admin->hasRole('Super Admin'));
        $this->assertTrue(Hash::check('SecurePassword123', $admin->password));
    }

    public function test_dummy_stock_seeder_creates_searchable_products_and_is_idempotent(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(DummyStockSeeder::class);
        $this->seed(DummyStockSeeder::class);

        $this->assertDatabaseCount('medicines', 10);
        $this->assertDatabaseCount('batches', 19);
        $this->assertDatabaseHas('medicines', [
            'barcode' => 'PHARMACY-DEMO-006',
            'brand_name' => 'Amoxicillin',
            'is_prescription_required' => true,
        ]);
        $this->assertSame(1, Batch::where('stock_qty', 6)->count());
    }

    public function test_due_sales_require_a_customer_and_cashiers_cannot_apply_discounts(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $cashier = User::factory()->create(['branch_id' => $branch->id, 'status' => 'active']);
        $cashier->assignRole('Cashier');
        $medicine = Medicine::create([
            'brand_name' => 'Test medicine',
            'generic_name' => 'Test ingredient',
            'dosage_form' => 'tablet',
            'strength' => '10 mg',
        ]);
        Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'PAYMENT-TEST',
            'purchase_rate' => 1,
            'mrp' => 2,
            'expiry_date' => today()->addMonth(),
            'stock_qty' => 20,
        ]);
        $shift = Shift::create([
            'user_id' => $cashier->id,
            'branch_id' => $branch->id,
            'opening_cash' => 100,
            'opened_at' => now(),
        ]);

        $payload = [
            'shift_id' => $shift->id,
            'items' => [['medicine_id' => $medicine->id, 'quantity' => 1]],
            'payment_type' => 'Due',
            'paid_amount' => 0,
        ];

        $this->actingAs($cashier)->postJson('/api/pos/checkout', $payload)
            ->assertUnprocessable()->assertJsonValidationErrors('customer_name');

        $this->postJson('/api/pos/checkout', array_merge($payload, [
            'customer_phone' => '+8801700000000',
            'discount' => 1,
        ]))->assertUnprocessable()->assertJsonValidationErrors('discount');

        $this->postJson('/api/pos/checkout', array_merge($payload, [
            'customer_phone' => '+8801700000000',
        ]))->assertCreated();

        $this->assertDatabaseHas('sales', [
            'payment_type' => 'Due',
            'paid_amount' => 0,
            'grand_total' => 2,
        ]);
    }

    public function test_branch_manager_can_apply_an_authorized_discount(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $branch = Branch::create(['name' => 'Central Pharmacy', 'code' => 'CENTRAL']);
        $manager = User::factory()->create(['branch_id' => $branch->id, 'status' => 'active']);
        $manager->assignRole('Branch Manager');
        $medicine = Medicine::create([
            'brand_name' => 'Discount test',
            'generic_name' => 'Example ingredient',
            'dosage_form' => 'tablet',
            'strength' => '10 mg',
        ]);
        Batch::create([
            'medicine_id' => $medicine->id,
            'branch_id' => $branch->id,
            'batch_no' => 'DISCOUNT-TEST',
            'purchase_rate' => 1,
            'mrp' => 2,
            'expiry_date' => today()->addMonth(),
            'stock_qty' => 5,
        ]);
        $shift = Shift::create([
            'user_id' => $manager->id,
            'branch_id' => $branch->id,
            'opening_cash' => 50,
            'opened_at' => now(),
        ]);

        $this->actingAs($manager)->postJson('/api/pos/checkout', [
            'shift_id' => $shift->id,
            'items' => [['medicine_id' => $medicine->id, 'quantity' => 1]],
            'payment_type' => 'Cash',
            'paid_amount' => 1.5,
            'discount' => 0.5,
        ])->assertCreated();

        $this->assertDatabaseHas('sales', ['discount' => 0.5, 'grand_total' => 1.5]);
    }
}
