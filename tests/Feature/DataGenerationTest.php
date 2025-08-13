<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Models\{User, Address, Category, Product, ProductVariant, Order, OrderItem, Payment, Shipping};

class DataGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_generate_small_scale_data()
    {
        $this->artisan('ecommerce:generate-data', [
            '--scale' => 'small',
            '--force' => true,
        ])->assertExitCode(0);

        // Verify data was created
        $this->assertGreaterThan(0, User::count());
        $this->assertGreaterThan(0, Product::count());
        $this->assertGreaterThan(0, Order::count());
    }

    public function test_database_relationships_are_valid()
    {
        // Generate small dataset for testing
        $this->artisan('ecommerce:generate-data', [
            '--users' => 10,
            '--products' => 5,
            '--orders' => 20,
            '--force' => true,
        ]);

        // Test user-address relationship
        $userWithAddresses = User::with('addresses')->first();
        $this->assertNotNull($userWithAddresses);
        $this->assertGreaterThan(0, $userWithAddresses->addresses->count());

        // Test product-variant relationship
        $productWithVariants = Product::with('variants')->first();
        $this->assertNotNull($productWithVariants);
        $this->assertGreaterThan(0, $productWithVariants->variants->count());

        // Test order relationships
        $orderWithRelations = Order::with(['user', 'address', 'items', 'payment', 'shipping'])->first();
        $this->assertNotNull($orderWithRelations);
        $this->assertNotNull($orderWithRelations->user);
        $this->assertNotNull($orderWithRelations->address);
        $this->assertNotNull($orderWithRelations->payment);
        $this->assertNotNull($orderWithRelations->shipping);
        $this->assertGreaterThan(0, $orderWithRelations->items->count());

        // Test order item relationships
        $orderItem = OrderItem::with(['order', 'productVariant'])->first();
        $this->assertNotNull($orderItem);
        $this->assertNotNull($orderItem->order);
        $this->assertNotNull($orderItem->productVariant);
    }

    public function test_data_integrity_constraints()
    {
        $this->artisan('ecommerce:generate-data', [
            '--users' => 5,
            '--products' => 3,
            '--orders' => 10,
            '--force' => true,
        ]);

        // Test that all orders have valid user_id and address_id
        $invalidOrders = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->leftJoin('addresses', 'orders.address_id', '=', 'addresses.id')
            ->whereNull('users.id')
            ->orWhereNull('addresses.id')
            ->count();

        $this->assertEquals(0, $invalidOrders, 'Found orders with invalid user_id or address_id');

        // Test that all order items have valid order_id and product_variant_id
        $invalidOrderItems = DB::table('order_items')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
            ->whereNull('orders.id')
            ->orWhereNull('product_variants.id')
            ->count();

        $this->assertEquals(0, $invalidOrderItems, 'Found order items with invalid references');

        // Test that all product variants have valid product_id
        $invalidVariants = DB::table('product_variants')
            ->leftJoin('products', 'product_variants.product_id', '=', 'products.id')
            ->whereNull('products.id')
            ->count();

        $this->assertEquals(0, $invalidVariants, 'Found product variants with invalid product_id');
    }

    public function test_financial_calculations_are_correct()
    {
        $this->artisan('ecommerce:generate-data', [
            '--users' => 2,
            '--products' => 2,
            '--orders' => 5,
            '--force' => true,
        ]);

        $orders = Order::with('items')->get();

        foreach ($orders as $order) {
            $calculatedSubtotal = $order->items->sum('total');
            $calculatedTotal = $calculatedSubtotal + $order->tax_amount + $order->shipping_cost;

            $this->assertEquals(
                round($calculatedSubtotal, 2),
                round($order->subtotal, 2),
                "Order {$order->id} subtotal mismatch"
            );

            $this->assertEquals(
                round($calculatedTotal, 2),
                round($order->total, 2),
                "Order {$order->id} total mismatch"
            );

            // Verify payment amount matches order total
            $this->assertEquals(
                round($order->total, 2),
                round($order->payment->amount, 2),
                "Order {$order->id} payment amount mismatch"
            );
        }
    }

    public function test_product_category_relationships()
    {
        $this->artisan('ecommerce:generate-data', [
            '--users' => 1,
            '--products' => 5,
            '--orders' => 1,
            '--force' => true,
        ]);

        $products = Product::with('categories')->get();

        foreach ($products as $product) {
            $this->assertGreaterThan(0, $product->categories->count(), 
                "Product {$product->id} should have at least one category");
            
            $this->assertLessThanOrEqual(3, $product->categories->count(),
                "Product {$product->id} should have at most 3 categories");
        }

        // Test reverse relationship
        $categories = Category::with('products')->get();
        $totalProductCategoryRelations = $categories->sum(function($category) {
            return $category->products->count();
        });

        $this->assertGreaterThan(0, $totalProductCategoryRelations);
    }

    public function test_data_generation_performance()
    {
        $startTime = microtime(true);
        
        $this->artisan('ecommerce:generate-data', [
            '--users' => 100,
            '--products' => 50,
            '--orders' => 200,
            '--force' => true,
        ]);
        
        $endTime = microtime(true);
        $duration = $endTime - $startTime;
        
        // Should complete within reasonable time (adjust based on your hardware)
        $this->assertLessThan(60, $duration, 'Data generation took too long');
        
        // Verify expected data counts
        $this->assertEquals(100, User::count());
        $this->assertEquals(50, Product::count());
        $this->assertEquals(200, Order::count());
    }

    public function test_unique_constraints()
    {
        $this->artisan('ecommerce:generate-data', [
            '--users' => 10,
            '--products' => 10,
            '--orders' => 10,
            '--force' => true,
        ]);

        // Test unique email addresses
        $emailCount = User::count();
        $uniqueEmailCount = User::distinct('email')->count();
        $this->assertEquals($emailCount, $uniqueEmailCount, 'Found duplicate email addresses');

        // Test unique product slugs
        $productCount = Product::count();
        $uniqueSlugCount = Product::distinct('slug')->count();
        $this->assertEquals($productCount, $uniqueSlugCount, 'Found duplicate product slugs');

        // Test unique SKUs
        $variantCount = ProductVariant::count();
        $uniqueSkuCount = ProductVariant::distinct('sku')->count();
        $this->assertEquals($variantCount, $uniqueSkuCount, 'Found duplicate SKUs');
    }

    public function test_web_interface_endpoints()
    {
        $this->artisan('ecommerce:generate-data', [
            '--users' => 5,
            '--products' => 3,
            '--orders' => 10,
            '--force' => true,
        ]);

        // Test main dashboard
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('E-commerce Data Generator');

        // Test stats API
        $response = $this->get('/api/stats');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'users',
            'products',
            'orders',
            'total_rows'
        ]);

        // Test sample data API
        $response = $this->get('/api/sample-data');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'recent_users',
            'recent_products',
            'recent_orders'
        ]);
    }
}