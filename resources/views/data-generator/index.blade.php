<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Data Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">E-commerce Data Generator</h1>
            <p class="text-gray-600">Monitor dan kelola data simulasi e-commerce Anda</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Users</p>
                        <p class="text-2xl font-semibold text-gray-900" id="users-count">{{ number_format($stats['users']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Products</p>
                        <p class="text-2xl font-semibold text-gray-900" id="products-count">{{ number_format($stats['products']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Addresses</p>
                        <p class="text-2xl font-semibold text-gray-900" id="products-count">{{ number_format($stats['addresses']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Orders</p>
                        <p class="text-2xl font-semibold text-gray-900" id="orders-count">{{ number_format($stats['orders']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Order Items</p>
                        <p class="text-2xl font-semibold text-gray-900" id="order-items-count">{{ number_format($stats['order_items']) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Rows</p>
                        <p class="text-2xl font-semibold text-gray-900" id="total-rows">{{ number_format($stats['total_rows']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Data Distribution</h2>
            <canvas id="dataChart" width="400" height="200"></canvas>
        </div>

        <!-- Commands Section -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Generate Data Commands</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-700 mb-3">Predefined Scales</h3>
                    <div class="space-y-2">
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --scale=small</code>
                            <p class="text-xs text-gray-600 mt-1">1K users, 500 products, 2K orders</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --scale=medium</code>
                            <p class="text-xs text-gray-600 mt-1">10K users, 5K products, 50K orders</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --scale=large</code>
                            <p class="text-xs text-gray-600 mt-1">100K users, 50K products, 500K orders</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --scale=massive</code>
                            <p class="text-xs text-gray-600 mt-1">1M users, 100K products, 5M orders</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-700 mb-3">Custom Parameters</h3>
                    <div class="space-y-2">
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --users=50000</code>
                            <p class="text-xs text-gray-600 mt-1">Custom number of users</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --products=25000</code>
                            <p class="text-xs text-gray-600 mt-1">Custom number of products</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan ecommerce:generate-data --orders=250000</code>
                            <p class="text-xs text-gray-600 mt-1">Custom number of orders</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded">
                            <code class="text-sm">php artisan db:seed</code>
                            <p class="text-xs text-gray-600 mt-1">Run default seeder</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Stats -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Detailed Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-700 mb-3">Core Tables</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Users:</span>
                            <span class="font-medium">{{ number_format($stats['users']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Addresses:</span>
                            <span class="font-medium">{{ number_format($stats['addresses']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Categories:</span>
                            <span class="font-medium">{{ number_format($stats['categories']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Products:</span>
                            <span class="font-medium">{{ number_format($stats['products']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Product Variants:</span>
                            <span class="font-medium">{{ number_format($stats['product_variants']) }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-700 mb-3">Transaction Tables</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span>Orders:</span>
                            <span class="font-medium">{{ number_format($stats['orders']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Order Items:</span>
                            <span class="font-medium">{{ number_format($stats['order_items']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Payments:</span>
                            <span class="font-medium">{{ number_format($stats['payments']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shippings:</span>
                            <span class="font-medium">{{ number_format($stats['shippings']) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Product-Categories:</span>
                            <span class="font-medium">{{ number_format($stats['product_categories']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart configuration
        const ctx = document.getElementById('dataChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Users', 'Products', 'Orders', 'Order Items', 'Payments', 'Shippings'],
                datasets: [{
                    label: 'Record Count',
                    data: [
                        {{ $stats['users'] }},
                        {{ $stats['products'] }},
                        {{ $stats['orders'] }},
                        {{ $stats['order_items'] }},
                        {{ $stats['payments'] }},
                        {{ $stats['shippings'] }}
                    ],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(107, 114, 128, 0.8)'
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)',
                        'rgba(139, 92, 246, 1)',
                        'rgba(239, 68, 68, 1)',
                        'rgba(107, 114, 128, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Auto-refresh stats every 30 seconds
        setInterval(function() {
            fetch('/api/stats')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('users-count').textContent = data.users.toLocaleString();
                    document.getElementById('products-count').textContent = data.products.toLocaleString();
                    document.getElementById('orders-count').textContent = data.orders.toLocaleString();
                    document.getElementById('order-items-count').textContent = data.order_items.toLocaleString();
                    document.getElementById('total-rows').textContent = data.total_rows.toLocaleString();
                    
                    // Update chart
                    chart.data.datasets[0].data = [
                        data.users,
                        data.products,
                        data.orders,
                        data.order_items,
                        data.payments,
                        data.shippings
                    ];
                    chart.update();
                });
        }, 30000);
    </script>
</body>
</html>