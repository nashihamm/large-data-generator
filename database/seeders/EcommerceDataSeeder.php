<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{User, Address, Category, Product, ProductVariant, Order, OrderItem, Payment, Shipping};

class EcommerceDataSeeder extends Seeder
{
    /**
     * Target: Generate 2 million total rows
     * Distribution:
     * - Categories: 100 rows
     * - Users: 100,000 rows  
     * - Addresses: 300,000 rows (3 per user avg)
     * - Products: 200,000 rows
     * - Product Variants: 600,000 rows (3 per product avg)
     * - Product-Category Relations: 400,000 rows (2 per product avg)
     * - Orders: 200,000 rows
     * - Order Items: 300,000 rows (1.5 per order avg)
     * - Payments: 200,000 rows (1 per order)
     * - Shippings: 200,000 rows (1 per order)
     * Total: ~2,100,100 rows
     */
    
    public function run(): void
    {
        $this->command->info('🚀 Starting E-commerce Data Generation for 2 Million Rows...');
        $startTime = microtime(true);
        
        // Disable foreign key checks for better performance
        $this->disableForeignKeyChecks();
        
        try {
            // Step 1: Create Categories (50 rows)
            // $this->createCategories();
            
            // Step 2: Create Users (50,000 rows)
            // $this->createUsers();
            
            // Step 3: Create Addresses (150,000 rows)
            // $this->createAddresses();
            
            // Step 4: Create Products (100,000 rows)
            // $this->createProducts();
            
            // Step 5: Create Product-Category relationships (200,000 rows)
            // $this->createProductCategoryRelations();
            
            // Step 6: Create Product Variants (300,000 rows)
            $this->createProductVariants();
            
            // Step 7: Create Orders (100,000 rows)
            $this->createOrders();
            
            // Step 8: Create Order Items, Payments, and Shippings (350,000 rows)
            $this->createOrderRelatedData();
            
        } catch (\Exception $e) {
            $this->command->error("Error during data generation: " . $e->getMessage());
            throw $e;
        } finally {
            // Re-enable foreign key checks
            $this->enableForeignKeyChecks();
        }
        
        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);
        
        $this->command->info("\n" . str_repeat('=', 60));
        $this->command->info('🎉 E-commerce data generation completed!');
        $this->command->info("⏱️  Total time: {$duration} seconds");
        $this->printSummary();
    }

    private function createCategories(): void
    {
        $this->command->info('📂 Creating categories...');
        
        // Check if categories already exist
        $existingCount = Category::count();
        if ($existingCount >= 100) {
            $this->command->info("   ✓ Skipping - {$existingCount} categories already exist");
            return;
        }
        
        try {
            Category::factory(100)->create();
            $this->command->info('   ✓ Successfully created 100 categories');
        } catch (\Exception $e) {
            $this->command->error("Error creating categories: " . $e->getMessage());
            throw $e;
        }
    }

    private function createUsers(): void
    {
        $this->command->info('👥 Creating users...');
        
        $totalUsers = 80000;
        $batchSize = 2000;
        $created = 0;
        
        $bar = $this->command->getOutput()->createProgressBar($totalUsers);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% users');
        $bar->setMessage('0');
        
        for ($i = 0; $i < $totalUsers; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalUsers - $i);
            
            try {
                User::factory($currentBatch)->create();
                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating users batch: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " users");
    }

    private function createAddresses(): void
    {
        $this->command->info('🏠 Creating addresses...');
        
        $addressBatch = [];
        $totalAddresses = 0;
        $processedUsers = 0;
        $totalUsers = User::count();
        
        $bar = $this->command->getOutput()->createProgressBar($totalUsers);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% addresses');
        $bar->setMessage('0');
        
        User::chunk(1000, function ($users) use (&$addressBatch, &$totalAddresses, &$processedUsers, &$bar) {
            foreach ($users as $user) {
                $addressCount = rand(2, 4); // 2-4 addresses per user
                for ($j = 0; $j < $addressCount; $j++) {
                    try {
                        $addressBatch[] = Address::factory()->make(['user_id' => $user->id])->toArray();
                        $totalAddresses++;
                    } catch (\Exception $e) {
                        $this->command->error("Error creating address for user {$user->id}: " . $e->getMessage());
                        throw $e;
                    }
                    
                    if (count($addressBatch) >= 1000) {
                        try {
                            Address::insert($addressBatch);
                            $addressBatch = [];
                            $bar->setMessage(number_format($totalAddresses));
                        } catch (\Exception $e) {
                            $this->command->error("Error inserting address batch: " . $e->getMessage());
                            throw $e;
                        }
                    }
                }
                $processedUsers++;
                $bar->advance();
            }
        });
        
        if (!empty($addressBatch)) {
            try {
                Address::insert($addressBatch);
            } catch (\Exception $e) {
                $this->command->error("Error inserting final address batch: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($totalAddresses) . " addresses");
    }

    private function createProducts(): void
    {
        $this->command->info('📦 Creating products...');
        
        $totalProducts = 200000;
        $batchSize = 2000;
        $created = 0;
        
        $bar = $this->command->getOutput()->createProgressBar($totalProducts);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% products');
        $bar->setMessage('0');
        
        for ($i = 0; $i < $totalProducts; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalProducts - $i);
            
            try {
                Product::factory($currentBatch)->create();
                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating products batch: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " products");
    }

    private function createProductCategoryRelations(): void
    {
        $this->command->info('🔗 Creating product-category relationships...');
        
        $categories = Category::all();
        $pivotData = [];
        $totalRelations = 0;
        $processedProducts = 0;
        $totalProducts = Product::count();
        
        $bar = $this->command->getOutput()->createProgressBar($totalProducts);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% relations');
        $bar->setMessage('0');
        
        Product::chunk(2000, function ($products) use ($categories, &$pivotData, &$totalRelations, &$processedProducts, &$bar) {
            foreach ($products as $product) {
                $categoryCount = rand(1, 3); // 1-3 categories per product
                $selectedCategories = $categories->random($categoryCount);
                
                foreach ($selectedCategories as $category) {
                    $pivotData[] = [
                        'product_id' => $product->id,
                        'category_id' => $category->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $totalRelations++;
                }
                
                if (count($pivotData) >= 1000) {
                    try {
                        DB::table('product_category')->insert($pivotData);
                        $pivotData = [];
                        $bar->setMessage(number_format($totalRelations));
                    } catch (\Exception $e) {
                        $this->command->error("Error inserting product-category relations: " . $e->getMessage());
                        throw $e;
                    }
                }
                
                $processedProducts++;
                $bar->advance();
            }
        });
        
        if (!empty($pivotData)) {
            try {
                DB::table('product_category')->insert($pivotData);
            } catch (\Exception $e) {
                $this->command->error("Error inserting final product-category relations: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($totalRelations) . " product-category relations");
    }

    private function createProductVariants(): void
    {
        $this->command->info('🎨 Creating product variants...');
        
        $variantBatch = [];
        $totalVariants = 0;
        $processedProducts = 0;
        $totalProducts = Product::count();
        
        $bar = $this->command->getOutput()->createProgressBar($totalProducts);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% variants');
        $bar->setMessage('0');
        
        Product::chunk(2000, function ($products) use (&$variantBatch, &$totalVariants, &$processedProducts, &$bar) {
            foreach ($products as $product) {
                $variantCount = rand(2, 4); // 2-4 variants per product
                for ($j = 0; $j < $variantCount; $j++) {
                    try {
                        $variant = ProductVariant::factory()->make(['product_id' => $product->id]);
                        $variantBatch[] = $variant->toArray();
                        $totalVariants++;
                    } catch (\Exception $e) {
                        $this->command->error("Error creating variant for product {$product->id}: " . $e->getMessage());
                        throw $e;
                    }
                    
                    if (count($variantBatch) >= 1000) {
                        try {
                            ProductVariant::insert($variantBatch);
                            $variantBatch = [];
                            $bar->setMessage(number_format($totalVariants));
                        } catch (\Exception $e) {
                            $this->command->error("Error inserting product variants: " . $e->getMessage());
                            throw $e;
                        }
                    }
                }
                $processedProducts++;
                $bar->advance();
            }
        });
        
        if (!empty($variantBatch)) {
            try {
                ProductVariant::insert($variantBatch);
            } catch (\Exception $e) {
                $this->command->error("Error inserting final product variants: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($totalVariants) . " product variants");
    }

    private function createOrders(): void
    {
        $this->command->info('🛒 Creating orders...');
        
        // Get address mapping for efficient lookup
        $this->command->info('   → Loading address mappings...');
        $addressMapping = Address::select('id', 'user_id')->get()->groupBy('user_id');
        $userIds = $addressMapping->keys()->toArray();
        
        $totalOrders = 200000;
        $batchSize = 2000;
        $created = 0;
        
        $bar = $this->command->getOutput()->createProgressBar($totalOrders);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% orders');
        $bar->setMessage('0');
        
        for ($i = 0; $i < $totalOrders; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalOrders - $i);
            $orderBatch = [];
            
            for ($j = 0; $j < $currentBatch; $j++) {
                try {
                    // Get random user and their address
                    $userId = $userIds[array_rand($userIds)];
                    $userAddresses = $addressMapping[$userId];
                    $addressId = $userAddresses->random()->id;
                    
                    $order = Order::factory()->make([
                        'user_id' => $userId,
                        'address_id' => $addressId,
                    ]);
                    $orderBatch[] = $order->toArray();
                } catch (\Exception $e) {
                    $this->command->error("Error creating order: " . $e->getMessage());
                    throw $e;
                }
            }
            
            try {
                Order::insert($orderBatch);
                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error inserting orders batch: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " orders");
    }

    private function createOrderRelatedData(): void
    {
        $this->command->info('📋 Creating order items, payments, and shippings...');
        
        // Get variant data for efficient lookup
        $this->command->info('   → Loading product variants...');
        $variants = ProductVariant::select('id', 'price')->get()->keyBy('id');
        $variantIds = $variants->keys()->toArray();
        
        $orderItemBatch = [];
        $paymentBatch = [];
        $shippingBatch = [];
        $totalItems = 0;
        $processedOrders = 0;
        $totalOrders = Order::count();
        
        $bar = $this->command->getOutput()->createProgressBar($totalOrders);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Items: %message%');
        $bar->setMessage('0');
        
        Order::chunk(1000, function ($orders) use ($variants, $variantIds, &$orderItemBatch, &$paymentBatch, &$shippingBatch, &$totalItems, &$processedOrders, &$bar) {
            foreach ($orders as $order) {
                try {
                    // Create order items (1-2 per order on average)
                    $itemCount = rand(1, 2);
                    $orderTotal = 0;
                    
                    for ($k = 0; $k < $itemCount; $k++) {
                        $variantId = $variantIds[array_rand($variantIds)];
                        $variant = $variants[$variantId];
                        $quantity = rand(1, 2);
                        $price = $variant->price;
                        $total = $quantity * $price;
                        $orderTotal += $total;
                        
                        $orderItemBatch[] = [
                            'order_id' => $order->id,
                            'product_variant_id' => $variantId,
                            'quantity' => $quantity,
                            'price' => $price,
                            'total' => $total,
                            'created_at' => $order->created_at,
                            'updated_at' => $order->updated_at,
                        ];
                        $totalItems++;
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
                    
                } catch (\Exception $e) {
                    $this->command->error("Error processing order {$order->id}: " . $e->getMessage());
                    throw $e;
                }
                
                // Insert in batches
                if (count($orderItemBatch) >= 1000) {
                    try {
                        OrderItem::insert($orderItemBatch);
                        Payment::insert($paymentBatch);
                        Shipping::insert($shippingBatch);
                        
                        $orderItemBatch = [];
                        $paymentBatch = [];
                        $shippingBatch = [];
                        
                        $bar->setMessage(number_format($totalItems));
                    } catch (\Exception $e) {
                        $this->command->error("Error inserting order-related data batch: " . $e->getMessage());
                        throw $e;
                    }
                }
                
                $processedOrders++;
                $bar->advance();
            }
        });
        
        // Insert remaining batches
        if (!empty($orderItemBatch)) {
            try {
                OrderItem::insert($orderItemBatch);
                Payment::insert($paymentBatch);
                Shipping::insert($shippingBatch);
            } catch (\Exception $e) {
                $this->command->error("Error inserting final order-related data: " . $e->getMessage());
                throw $e;
            }
        }
        
        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($totalItems) . " order items");
        $this->command->info("   ✓ Successfully created " . number_format($processedOrders) . " payments");
        $this->command->info("   ✓ Successfully created " . number_format($processedOrders) . " shippings");
    }

    private function printSummary(): void
    {
        $this->command->info("\n📊 Final Data Summary:");
        $this->command->info('┌─────────────────────────────┬──────────────┐');
        $this->command->info('│ Table                       │ Row Count    │');
        $this->command->info('├─────────────────────────────┼──────────────┤');
        $this->command->info('│ Categories                  │ ' . str_pad(number_format(Category::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Users                       │ ' . str_pad(number_format(User::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Addresses                   │ ' . str_pad(number_format(Address::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Products                    │ ' . str_pad(number_format(Product::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Product Variants            │ ' . str_pad(number_format(ProductVariant::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Product-Category Relations  │ ' . str_pad(number_format(DB::table('product_category')->count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Orders                      │ ' . str_pad(number_format(Order::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Order Items                 │ ' . str_pad(number_format(OrderItem::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Payments                    │ ' . str_pad(number_format(Payment::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('│ Shippings                   │ ' . str_pad(number_format(Shipping::count()), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('├─────────────────────────────┼──────────────┤');
        
        $totalRows = User::count() + Address::count() + Category::count() + 
                    Product::count() + ProductVariant::count() + 
                    DB::table('product_category')->count() + Order::count() + 
                    OrderItem::count() + Payment::count() + Shipping::count();
                    
        $this->command->info('│ TOTAL ROWS                  │ ' . str_pad(number_format($totalRows), 12, ' ', STR_PAD_LEFT) . ' │');
        $this->command->info('└─────────────────────────────┴──────────────┘');
        
        // Memory usage
        $memoryUsage = memory_get_peak_usage(true) / 1024 / 1024;
        $this->command->info("\n💾 Peak Memory Usage: " . round($memoryUsage, 2) . " MB");
        
        if ($totalRows >= 2000000) {
            $this->command->info("\n🎯 SUCCESS: Generated over 2 million rows!");
        } else {
            $this->command->warn("\n⚠️  Generated " . number_format($totalRows) . " rows (target: 2,000,000)");
        }
    }

    private function disableForeignKeyChecks(): void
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

    private function enableForeignKeyChecks(): void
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