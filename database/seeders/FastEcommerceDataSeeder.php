<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{User, Address, Category, Product, ProductVariant, Order, OrderItem, Payment, Shipping};

class FastEcommerceDataSeeder extends Seeder
{
    /**
     * Fast version for 2+ million rows using raw SQL
     * Target distribution:
     * - Categories: 200 rows
     * - Users: 100,000 rows  
     * - Addresses: 300,000 rows (3 per user avg)
     * - Products: 200,000 rows
     * - Product Variants: 600,000 rows (3 per product avg)
     * - Product-Category Relations: 400,000 rows (2 per product avg)
     * - Orders: 200,000 rows
     * - Order Items: 300,000 rows (1.5 per order avg)
     * - Payments: 200,000 rows (1 per order)
     * - Shippings: 200,000 rows (1 per order)
     * Total: ~2,400,200 rows
     */

    public function run(): void
    {
        $this->command->info('🚀 Starting Fast E-commerce Data Generation...');
        $startTime = microtime(true);

        // Disable foreign key checks for better performance
        $this->disableForeignKeyChecks();

        try {
            // Step 1: Create Categories (200 rows)
            // $this->createCategories();

            // Step 2: Create Users (100,000 rows)
            // $this->createUsersRaw();

            // Step 3: Create Addresses (300,000 rows)
            // $this->createAddressesRaw();
            // 
            // Step 4: Create Products (200,000 rows)
            $this->createProductsRaw();

            // Step 5: Create Product-Category relationships (400,000 rows)
            $this->createProductCategoryRelationsRaw();

            // Step 6: Create Product Variants (600,000 rows)
            $this->createProductVariantsRaw();

            // Step 7: Create Orders (200,000 rows)
            $this->createOrdersRaw();

            // Step 8: Create Order Items, Payments, and Shippings (700,000 rows)
            $this->createOrderRelatedDataRaw();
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
        $this->command->info('🎉 Fast E-commerce data generation completed!');
        $this->command->info("⏱️  Total time: {$duration} seconds");
        $this->printSummary();
    }

    private function createCategories(): void
    {
        $this->command->info('📂 Creating categories...');

        // Check if categories already exist
        $existingCount = Category::count();
        if ($existingCount >= 200) {
            $this->command->info("   ✓ Skipping - {$existingCount} categories already exist");
            return;
        }

        try {
            Category::factory(200)->create();
            $this->command->info('   ✓ Successfully created 200 categories');
        } catch (\Exception $e) {
            $this->command->error("Error creating categories: " . $e->getMessage());
            throw $e;
        }
    }

    private function createUsersRaw(): void
    {
        $this->command->info('👥 Creating users with raw SQL...');

        $totalUsers = 100000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalUsers);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% users');
        $bar->setMessage('0');

        for ($i = 0; $i < $totalUsers; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalUsers - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $timestamp = microtime(true);
                $random = str_pad($i + $j, 8, '0', STR_PAD_LEFT);
                $email = "user_{$timestamp}_{$random}@example.com";
                $name = "User " . ($i + $j + 1);
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "('$name', '$email', '$now', '\$2y\$12\$WPy7osaozbj74CJQ2RxsX.kokv4fxX3Ur5bjyfa2PsXtWACMb4ypi', 'huGTqdQLAq', '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO users (name, email, email_verified_at, password, remember_token, updated_at, created_at) VALUES " . implode(',', $values);
                DB::statement($sql);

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

    private function createAddressesRaw(): void
    {
        $this->command->info('🏠 Creating addresses with raw SQL...');

        $userIds = DB::table('users')->pluck('id')->toArray();
        $totalAddresses = 300000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalAddresses);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% addresses');
        $bar->setMessage('0');

        for ($i = 0; $i < $totalAddresses; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalAddresses - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $userId = $userIds[array_rand($userIds)];
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "($userId, 'Jl. Test No. " . ($i + $j + 1) . "', 'Jakarta', 'DKI Jakarta', '12345', 'Indonesia', '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO addresses (user_id, street, city, state, postal_code, country, created_at, updated_at) VALUES " . implode(',', $values);
                DB::statement($sql);

                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating addresses batch: " . $e->getMessage());
                throw $e;
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " addresses");
    }

    private function createProductsRaw(): void
    {
        $this->command->info('📦 Creating products with raw SQL...');

        $totalProducts = 200000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalProducts);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% products');
        $bar->setMessage('0');

        for ($i = 0; $i < $totalProducts; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalProducts - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $name = "Product " . ($i + $j + 1);
                $description = "Description for product " . ($i + $j + 1);
                $price = rand(10000, 1000000);
                $stock = rand(0, 1000);
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "('$name', '$description', $price, $stock, '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO products (name, description, price, stock, created_at, updated_at) VALUES " . implode(',', $values);
                DB::statement($sql);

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

    private function createProductCategoryRelationsRaw(): void
    {
        $this->command->info('🔗 Creating product-category relationships with raw SQL...');

        $productIds = DB::table('products')->pluck('id')->toArray();
        $categoryIds = DB::table('categories')->pluck('id')->toArray();

        $totalRelations = 400000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalRelations);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% relations');
        $bar->setMessage('0');

        for ($i = 0; $i < $totalRelations; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalRelations - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $productId = $productIds[array_rand($productIds)];
                $categoryId = $categoryIds[array_rand($categoryIds)];
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "($productId, $categoryId, '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO product_category (product_id, category_id, created_at, updated_at) VALUES " . implode(',', $values) . " ON CONFLICT DO NOTHING";
                DB::statement($sql);

                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating product-category relations batch: " . $e->getMessage());
                throw $e;
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " product-category relations");
    }

    private function createProductVariantsRaw(): void
    {
        $this->command->info('🎨 Creating product variants with raw SQL...');

        $productIds = DB::table('products')->pluck('id')->toArray();
        $totalVariants = 600000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalVariants);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% variants');
        $bar->setMessage('0');

        $colors = ['Red', 'Blue', 'Green', 'Yellow', 'Black', 'White', 'Purple', 'Orange', 'Pink', 'Gray'];
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '32GB', '64GB', '128GB', '256GB', '512GB'];

        for ($i = 0; $i < $totalVariants; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalVariants - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $productId = $productIds[array_rand($productIds)];
                $color = $colors[array_rand($colors)];
                $size = $sizes[array_rand($sizes)];
                $price = rand(10000, 8000000);
                $stock = rand(0, 1000);
                $sku = strtoupper(substr(md5($productId . $i . $j), 0, 15));
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "('{}', '$color', $price, $productId, '$size', '$sku', $stock, '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO product_variants (attributes, color, price, product_id, size, sku, stock, created_at, updated_at) VALUES " . implode(',', $values);
                DB::statement($sql);

                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating product variants batch: " . $e->getMessage());
                throw $e;
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " product variants");
    }

    private function createOrdersRaw(): void
    {
        $this->command->info('🛒 Creating orders with raw SQL...');

        $userIds = DB::table('users')->pluck('id')->toArray();
        $addressIds = DB::table('addresses')->pluck('id')->toArray();

        $totalOrders = 200000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalOrders);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% orders');
        $bar->setMessage('0');

        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

        for ($i = 0; $i < $totalOrders; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalOrders - $i);
            $values = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $userId = $userIds[array_rand($userIds)];
                $addressId = $addressIds[array_rand($addressIds)];
                $status = $statuses[array_rand($statuses)];
                $subtotal = rand(50000, 2000000);
                $taxAmount = $subtotal * 0.11;
                $shippingCost = rand(10000, 50000);
                $total = $subtotal + $taxAmount + $shippingCost;
                $now = now()->format('Y-m-d H:i:s');

                $values[] = "($userId, $addressId, '$status', $subtotal, $taxAmount, $shippingCost, $total, '$now', '$now')";
            }

            try {
                $sql = "INSERT INTO orders (user_id, address_id, status, subtotal, tax_amount, shipping_cost, total, created_at, updated_at) VALUES " . implode(',', $values);
                DB::statement($sql);

                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating orders batch: " . $e->getMessage());
                throw $e;
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created " . number_format($created) . " orders");
    }

    private function createOrderRelatedDataRaw(): void
    {
        $this->command->info('📋 Creating order items, payments, and shippings with raw SQL...');

        $orderIds = DB::table('orders')->pluck('id')->toArray();
        $variantIds = DB::table('product_variants')->pluck('id')->toArray();

        $totalItems = 300000;
        $batchSize = 1000;
        $created = 0;

        $bar = $this->command->getOutput()->createProgressBar($totalItems);
        $bar->setFormat('   %current%/%max% [%bar%] %percent:3s%% - Created: %message% items');
        $bar->setMessage('0');

        // Create order items
        for ($i = 0; $i < $totalItems; $i += $batchSize) {
            $currentBatch = min($batchSize, $totalItems - $i);
            $itemValues = [];
            $paymentValues = [];
            $shippingValues = [];

            for ($j = 0; $j < $currentBatch; $j++) {
                $orderId = $orderIds[array_rand($orderIds)];
                $variantId = $variantIds[array_rand($variantIds)];
                $quantity = rand(1, 3);
                $price = rand(10000, 500000);
                $total = $quantity * $price;
                $now = now()->format('Y-m-d H:i:s');

                $itemValues[] = "($orderId, $variantId, $quantity, $price, $total, '$now', '$now')";

                // Create payment for this order (if not exists)
                if ($j % 2 == 0) { // Create payment for every other item to avoid duplicates
                    $paymentMethods = ['credit_card', 'bank_transfer', 'e_wallet', 'cash_on_delivery'];
                    $paymentStatuses = ['pending', 'completed', 'failed', 'refunded'];
                    $method = $paymentMethods[array_rand($paymentMethods)];
                    $status = $paymentStatuses[array_rand($paymentStatuses)];
                    $amount = rand(50000, 2000000);

                    $paymentValues[] = "($orderId, '$status', '$now', '$method', $amount, 'TXN" . str_pad($i + $j, 10, '0', STR_PAD_LEFT) . "', '$now', '$now')";

                    // Create shipping
                    $carriers = ['JNE', 'TIKI', 'POS Indonesia', 'J&T Express', 'SiCepat'];
                    $shippingStatuses = ['pending', 'shipped', 'in_transit', 'delivered'];
                    $carrier = $carriers[array_rand($carriers)];
                    $shippingStatus = $shippingStatuses[array_rand($shippingStatuses)];
                    $trackingNumber = 'TRK' . str_pad($i + $j, 10, '0', STR_PAD_LEFT);

                    $shippingValues[] = "($orderId, '$carrier', '$trackingNumber', '$now', '$now', '$shippingStatus', '$now', '$now')";
                }
            }

            try {
                // Insert order items
                if (!empty($itemValues)) {
                    $sql = "INSERT INTO order_items (order_id, product_variant_id, quantity, price, total, created_at, updated_at) VALUES " . implode(',', $itemValues);
                    DB::statement($sql);
                }

                // Insert payments
                if (!empty($paymentValues)) {
                    $sql = "INSERT INTO payments (order_id, status, paid_at, method, amount, transaction_id, created_at, updated_at) VALUES " . implode(',', $paymentValues) . " ON CONFLICT DO NOTHING";
                    DB::statement($sql);
                }

                // Insert shippings
                if (!empty($shippingValues)) {
                    $sql = "INSERT INTO shippings (order_id, courier, tracking_number, shipped_at, delivered_at, status, created_at, updated_at) VALUES " . implode(',', $shippingValues) . " ON CONFLICT DO NOTHING";
                    DB::statement($sql);
                }

                $created += $currentBatch;
                $bar->setMessage(number_format($created));
                $bar->advance($currentBatch);
            } catch (\Exception $e) {
                $this->command->error("Error creating order-related data batch: " . $e->getMessage());
                throw $e;
            }
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("   ✓ Successfully created order items, payments, and shippings");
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
