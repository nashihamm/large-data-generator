<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\{User, Address, Category, Product, ProductVariant, Order, OrderItem, Payment, Shipping};

class GenerateEcommerceData extends Command
{
    protected $signature = 'ecommerce:generate-data 
                            {--scale=medium : Scale of data generation (small, medium, large, massive)}
                            {--users=0 : Number of users to generate (overrides scale)}
                            {--products=0 : Number of products to generate (overrides scale)}
                            {--orders=0 : Number of orders to generate (overrides scale)}
                            {--force : Skip confirmation prompts}
                            {--no-clear : Skip clearing existing data}';

    protected $description = 'Generate realistic e-commerce data for testing and development';

    private $scales = [
        'small' => [
            'users' => 1000,
            'products' => 500,
            'orders' => 2000,
        ],
        'medium' => [
            'users' => 10000,
            'products' => 5000,
            'orders' => 50000,
        ],
        'large' => [
            'users' => 100000,
            'products' => 50000,
            'orders' => 500000,
        ],
        'massive' => [
            'users' => 1000000,
            'products' => 100000,
            'orders' => 5000000,
        ],
    ];

    public function handle()
    {
        $scale = $this->option('scale');
        
        if (!isset($this->scales[$scale])) {
            $this->error("Invalid scale. Available scales: " . implode(', ', array_keys($this->scales)));
            return 1;
        }

        $config = $this->scales[$scale];
        
        // Override with custom values if provided
        if ($this->option('users') !== null && $this->option('users') !== 0) {
            $config['users'] = $this->option('users');
        } elseif ($this->option('users') === 0) {
            $config['users'] = 0;
        }
        
        if ($this->option('products') !== null && $this->option('products') !== 0) {
            $config['products'] = $this->option('products');
        } elseif ($this->option('products') === 0) {
            $config['products'] = 0;
        }
        
        if ($this->option('orders') !== null && $this->option('orders') !== 0) {
            $config['orders'] = $this->option('orders');
        } elseif ($this->option('orders') === 0) {
            $config['orders'] = 0;
        }

        $this->info("Starting E-commerce Data Generation with scale: $scale");
        $this->info("Configuration:");
        $this->info("- Users: " . number_format($config['users']));
        $this->info("- Products: " . number_format($config['products']));
        $this->info("- Orders: " . number_format($config['orders']));
        
        if (!$this->option('force') && !$this->confirm('Do you want to continue?')) {
            return 0;
        }

        $startTime = microtime(true);
        
        // Clear existing data if requested
        if (!$this->option('no-clear') && ($this->option('force') || $this->confirm('Clear existing data?'))) {
            $this->clearData();
        }

        // Disable foreign key checks for better performance
        $this->disableForeignKeyChecks();
        
        try {
            $this->generateCategories();
            
            if ($config['users'] > 0) {
                $this->generateUsers($config['users']);
                $this->generateAddresses();
            }
            
            if ($config['products'] > 0) {
                $this->generateProducts($config['products']);
                $this->generateProductCategoryRelations();
                $this->generateProductVariants();
            }
            
            if ($config['orders'] > 0) {
                $this->generateOrders($config['orders']);
                $this->generateOrderRelatedData();
            }
            
        } catch (\Exception $e) {
            $this->error("Error during data generation: " . $e->getMessage());
            return 1;
        } finally {
            // Re-enable foreign key checks
            $this->enableForeignKeyChecks();
        }

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        $this->info("\n" . str_repeat('=', 50));
        $this->info('E-commerce data generation completed!');
        $this->info("Total time: {$duration} seconds");
        $this->printSummary();
        
        return 0;
    }

    private function clearData()
    {
        $this->info('Clearing existing data...');
        
        DB::table('order_items')->truncate();
        DB::table('payments')->truncate();
        DB::table('shippings')->truncate();
        DB::table('orders')->truncate();
        DB::table('product_category')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('products')->truncate();
        DB::table('addresses')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();
        
        $this->info('Data cleared successfully.');
    }

    private function generateCategories()
    {
        $existingCategories = Category::count();
        if ($existingCategories > 0) {
            $this->info("Skipping categories creation - $existingCategories categories already exist");
            return;
        }
        
        $this->info('Creating categories...');
        Category::factory(20)->create();
    }

    private function generateUsers($totalUsers)
    {
        $this->info("Creating $totalUsers users...");
        $batchSize = 10000;
        
        $bar = $this->output->createProgressBar($totalUsers);
        
        for ($i = 0; $i < $totalUsers; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalUsers - $i);
            User::factory($currentBatch)->create();
            $bar->advance($currentBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateAddresses()
    {
        $this->info('Creating addresses...');
        $users = User::all();
        $addressBatch = [];
        
        $bar = $this->output->createProgressBar($users->count());
        
        foreach ($users as $user) {
            $addressCount = rand(1, 4);
            for ($j = 0; $j < $addressCount; $j++) {
                $addressBatch[] = Address::factory()->make(['user_id' => $user->id])->toArray();
                
                if (count($addressBatch) >= 5000) {
                    Address::insert($addressBatch);
                    $addressBatch = [];
                }
            }
            $bar->advance();
        }
        
        if (!empty($addressBatch)) {
            Address::insert($addressBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateProducts($totalProducts)
    {
        $this->info("Creating $totalProducts products...");
        $batchSize = 5000;
        
        $bar = $this->output->createProgressBar($totalProducts);
        
        for ($i = 0; $i < $totalProducts; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalProducts - $i);
            Product::factory($currentBatch)->create();
            $bar->advance($currentBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateProductCategoryRelations()
    {
        $this->info('Creating product-category relationships...');
        $products = Product::all();
        $categories = Category::all();
        $pivotData = [];
        
        $bar = $this->output->createProgressBar($products->count());
        
        foreach ($products as $product) {
            $categoryCount = rand(1, 3);
            $selectedCategories = $categories->random($categoryCount);
            
            foreach ($selectedCategories as $category) {
                $pivotData[] = [
                    'product_id' => $product->id,
                    'category_id' => $category->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                if (count($pivotData) >= 10000) {
                    DB::table('product_category')->insert($pivotData);
                    $pivotData = [];
                }
            }
            $bar->advance();
        }
        
        if (!empty($pivotData)) {
            DB::table('product_category')->insert($pivotData);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateProductVariants()
    {
        $this->info('Creating product variants...');
        $products = Product::all();
        $variantBatch = [];
        
        $bar = $this->output->createProgressBar($products->count());
        
        foreach ($products as $product) {
            $variantCount = rand(2, 5);
            for ($j = 0; $j < $variantCount; $j++) {
                $variant = ProductVariant::factory()->make(['product_id' => $product->id]);
                $variantBatch[] = $variant->toArray();
                
                if (count($variantBatch) >= 10000) {
                    ProductVariant::insert($variantBatch);
                    $variantBatch = [];
                }
            }
            $bar->advance();
        }
        
        if (!empty($variantBatch)) {
            ProductVariant::insert($variantBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateOrders($totalOrders)
    {
        $this->info("Creating $totalOrders orders...");
        $addresses = Address::all();
        $batchSize = 5000;
        
        $bar = $this->output->createProgressBar($totalOrders);
        
        for ($i = 0; $i < $totalOrders; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalOrders - $i);
            $orderBatch = [];
            
            for ($j = 0; $j < $currentBatch; $j++) {
                $address = $addresses->random();
                $order = Order::factory()->make([
                    'user_id' => $address->user_id,
                    'address_id' => $address->id,
                ]);
                $orderBatch[] = $order->toArray();
            }
            
            Order::insert($orderBatch);
            $bar->advance($currentBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function generateOrderRelatedData()
    {
        $this->info('Creating order items, payments, and shippings...');
        $orders = Order::all();
        $variants = ProductVariant::all();
        
        $orderItemBatch = [];
        $paymentBatch = [];
        $shippingBatch = [];
        
        $bar = $this->output->createProgressBar($orders->count());
        
        foreach ($orders as $order) {
            // Create order items (1-5 per order)
            $itemCount = rand(1, 5);
            $orderTotal = 0;
            
            for ($k = 0; $k < $itemCount; $k++) {
                $variant = $variants->random();
                $quantity = rand(1, 3);
                $price = $variant->price;
                $total = $quantity * $price;
                $orderTotal += $total;
                
                $orderItemBatch[] = [
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $total,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ];
            }
            
            // Update order total
            $taxAmount = $orderTotal * 0.11;
            $shippingCost = rand(10000, 50000);
            $finalTotal = $orderTotal + $taxAmount + $shippingCost;
            
            DB::table('orders')->where('id', $order->id)->update([
                'subtotal' => $orderTotal,
                'tax_amount' => $taxAmount,
                'shipping_cost' => $shippingCost,
                'total' => $finalTotal,
            ]);
            
            // Create payment
            $paymentBatch[] = Payment::factory()->make([
                'order_id' => $order->id,
                'amount' => $finalTotal,
            ])->toArray();
            
            // Create shipping
            $shippingBatch[] = Shipping::factory()->make([
                'order_id' => $order->id,
            ])->toArray();
            
            // Insert in batches
            if (count($orderItemBatch) >= 10000) {
                OrderItem::insert($orderItemBatch);
                Payment::insert($paymentBatch);
                Shipping::insert($shippingBatch);
                
                $orderItemBatch = [];
                $paymentBatch = [];
                $shippingBatch = [];
            }
            
            $bar->advance();
        }
        
        // Insert remaining batches
        if (!empty($orderItemBatch)) {
            OrderItem::insert($orderItemBatch);
            Payment::insert($paymentBatch);
            Shipping::insert($shippingBatch);
        }
        
        $bar->finish();
        $this->newLine();
    }

    private function printSummary()
    {
        $this->info("\nData Summary:");
        $this->info('- Users: ' . number_format(User::count()));
        $this->info('- Addresses: ' . number_format(Address::count()));
        $this->info('- Categories: ' . number_format(Category::count()));
        $this->info('- Products: ' . number_format(Product::count()));
        $this->info('- Product Variants: ' . number_format(ProductVariant::count()));
        $this->info('- Product-Category Relations: ' . number_format(DB::table('product_category')->count()));
        $this->info('- Orders: ' . number_format(Order::count()));
        $this->info('- Order Items: ' . number_format(OrderItem::count()));
        $this->info('- Payments: ' . number_format(Payment::count()));
        $this->info('- Shippings: ' . number_format(Shipping::count()));
        
        $totalRows = User::count() + Address::count() + Category::count() + 
                    Product::count() + ProductVariant::count() + 
                    DB::table('product_category')->count() + Order::count() + 
                    OrderItem::count() + Payment::count() + Shipping::count();
                    
        $this->info('- Total Rows: ' . number_format($totalRows));
    }

    private function disableForeignKeyChecks()
    {
        $driver = DB::getDriverName();
        
        switch ($driver) {
            case 'mysql':
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                break;
            case 'pgsql':
                DB::statement('SET session_replication_role = replica;');
                break;
            case 'sqlite':
                DB::statement('PRAGMA foreign_keys=OFF;');
                break;
        }
    }

    private function enableForeignKeyChecks()
    {
        $driver = DB::getDriverName();
        
        switch ($driver) {
            case 'mysql':
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
                break;
            case 'pgsql':
                DB::statement('SET session_replication_role = DEFAULT;');
                break;
            case 'sqlite':
                DB::statement('PRAGMA foreign_keys=ON;');
                break;
        }
    }
}