<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PosWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_pages_require_staff_authentication(): void
    {
        $this->get('/products')->assertRedirect('/login');
        $this->get('/customers')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
        $this->get('/users/create')->assertRedirect('/login');
        $this->get('/customers/999')->assertRedirect('/login');
        $this->get('/sales/record')->assertRedirect('/login');
        $this->get('/sales/history')->assertRedirect('/login');
    }

    public function test_staff_can_sign_in_with_username_and_password(): void
    {
        User::factory()->create([
            'username' => 'checkout-staff',
            'password' => 'correct-horse-battery',
        ]);

        $this->post('/login', [
            'username' => 'checkout-staff',
            'password' => 'correct-horse-battery',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_authenticated_staff_can_render_all_management_screens(): void
    {
        $staff = User::factory()->create();
        $customer = Customer::create([
            'full_name' => 'Protected Customer',
            'email' => 'protected@example.com',
        ]);

        $this->actingAs($staff)
            ->get('/dashboard')->assertOk();
        $this->get('/products')->assertOk();
        $this->get('/products/create')->assertOk();
        $this->get('/customers')->assertOk();
        $this->get('/customers/create')->assertOk();
        $this->get('/users')->assertOk();
        $this->get('/users/create')->assertOk();
        $this->get("/users/{$staff->id}")->assertOk();
        $this->get("/customers/{$customer->id}")->assertOk();
        $this->get('/sales/record')->assertOk();
        $this->get('/sales/history')->assertOk();
    }

    public function test_products_customers_and_staff_can_be_managed(): void
    {
        $signedInStaff = User::factory()->create();
        $this->actingAs($signedInStaff);

        $this->post('/products', [
            'name' => 'Desk lamp',
            'price' => '34.90',
            'stock_quantity' => 6,
        ])->assertRedirect('/products');
        $product = Product::where('name', 'Desk lamp')->firstOrFail();
        $this->put("/products/{$product->id}", [
            'name' => 'Chrome desk lamp',
            'price' => '39.90',
            'stock_quantity' => 5,
        ])->assertRedirect('/products');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Chrome desk lamp']);
        $this->delete("/products/{$product->id}")->assertRedirect('/products');

        $this->post('/customers', [
            'full_name' => 'Taylor Reed',
            'email' => 'taylor@example.com',
            'phone' => '555-0101',
        ])->assertRedirect('/customers');
        $customer = Customer::where('email', 'taylor@example.com')->firstOrFail();
        $this->put("/customers/{$customer->id}", [
            'full_name' => 'Taylor Reed',
            'email' => 'taylor@example.com',
            'phone' => '555-0102',
        ])->assertRedirect('/customers');
        $this->delete("/customers/{$customer->id}")->assertRedirect('/customers');

        $this->post('/users', [
            'username' => 'new-cashier',
            'full_name' => 'Jordan Lane',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertRedirect('/users');
        $newStaff = User::where('username', 'new-cashier')->firstOrFail();
        $this->assertTrue(Hash::check('secure-password', $newStaff->password));

        $this->put("/users/{$newStaff->id}", [
            'username' => 'new-cashier',
            'full_name' => 'Jordan Lane Updated',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect('/users')->assertSessionHas('success');

        $newStaff->refresh();
        $this->assertSame('Jordan Lane Updated', $newStaff->full_name);
        $this->assertTrue(Hash::check('secure-password', $newStaff->password));
    }

    public function test_checkout_records_sale_and_decrements_inventory(): void
    {
        $staff = User::factory()->create();
        $product = Product::create([
            'name' => 'Chrome travel mug',
            'price' => 12.50,
            'stock_quantity' => 8,
        ]);
        $customer = Customer::create([
            'full_name' => 'Alex Morgan',
            'email' => 'alex@example.com',
        ]);

        $this->actingAs($staff)->post('/sales', [
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'quantity' => 3,
        ])->assertRedirect('/sales/history')->assertSessionHas('success');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 5]);
        $this->assertDatabaseHas('sales', [
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'sold_by' => $staff->id,
            'quantity' => 3,
            'total_price' => '37.50',
        ]);
    }

    public function test_checkout_rejects_quantity_above_stock_without_creating_sale(): void
    {
        $staff = User::factory()->create();
        $product = Product::create([
            'name' => 'Limited item',
            'price' => 9.99,
            'stock_quantity' => 2,
        ]);

        $this->actingAs($staff)->from('/sales/record')->post('/sales', [
            'product_id' => $product->id,
            'quantity' => 3,
        ])->assertRedirect('/sales/record')->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock_quantity' => 2]);
        $this->assertSame(0, Sale::count());
    }
}
