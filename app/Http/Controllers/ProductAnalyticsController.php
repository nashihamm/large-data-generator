<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

class ProductAnalyticsController extends Controller
{
    /**
     * Get order count per user for a specific product
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderCountPerUser(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'limit' => 'nullable|integer|min:1|max:1000',
            'page' => 'nullable|integer|min:1'
        ]);

        $productId = $request->input('product_id');
        $limit = $request->input('limit', 50);
        $page = $request->input('page', 1);

        // Get product info
        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }

        // Get users who have ordered this product with their order statistics
        $usersQuery = User::whereHas('orders.items.productVariant', function ($query) use ($productId) {
            $query->where('product_id', $productId);
        })
        ->withCount(['orders as total_orders' => function ($query) use ($productId) {
            $query->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                $subQuery->where('product_id', $productId);
            });
        }])
        ->with(['orders' => function ($query) use ($productId) {
            $query->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                $subQuery->where('product_id', $productId);
            })
            ->with(['items' => function ($itemQuery) use ($productId) {
                $itemQuery->whereHas('productVariant', function ($variantQuery) use ($productId) {
                    $variantQuery->where('product_id', $productId);
                });
            }])
            ->select('id', 'user_id', 'created_at');
        }]);

        // Get total count for pagination
        $totalCount = $usersQuery->count();

        // Apply pagination and get results
        $users = $usersQuery->orderBy('total_orders', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();

        // Calculate detailed statistics for each user
        $customers = $users->map(function ($user) {
            $totalQuantity = 0;
            $totalAmount = 0;
            $orderDates = [];

            foreach ($user->orders as $order) {
                foreach ($order->items as $item) {
                    $totalQuantity += $item->quantity;
                    $totalAmount += $item->total;
                }
                $orderDates[] = $order->created_at;
            }

            return [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'total_orders' => $user->total_orders,
                'total_quantity' => $totalQuantity,
                'total_amount' => $totalAmount,
                'avg_amount_per_order' => $user->total_orders > 0 ? round($totalAmount / $user->total_orders, 2) : 0,
                'first_order_date' => !empty($orderDates) ? min($orderDates) : null,
                'last_order_date' => !empty($orderDates) ? max($orderDates) : null
            ];
        })->sortByDesc('total_orders')->sortByDesc('total_amount')->values();

        // Calculate summary statistics
        $allOrderItems = OrderItem::whereHas('productVariant', function ($query) use ($productId) {
            $query->where('product_id', $productId);
        })->with('order.user')->get();

        $uniqueCustomers = $allOrderItems->pluck('order.user.id')->unique()->count();
        $totalOrders = $allOrderItems->pluck('order.id')->unique()->count();
        $totalQuantitySold = $allOrderItems->sum('quantity');
        $totalRevenue = $allOrderItems->sum('total');
        $avgQuantityPerOrder = $totalOrders > 0 ? round($totalQuantitySold / $totalOrders, 2) : 0;
        $avgAmountPerOrder = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'brand' => $product->brand,
                    'base_price' => $product->base_price
                ],
                'summary' => [
                    'unique_customers' => $uniqueCustomers,
                    'total_orders' => $totalOrders,
                    'total_quantity_sold' => $totalQuantitySold,
                    'total_revenue' => $totalRevenue,
                    'avg_quantity_per_order' => $avgQuantityPerOrder,
                    'avg_amount_per_order' => $avgAmountPerOrder
                ],
                'customers' => $customers,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $totalCount,
                    'last_page' => ceil($totalCount / $limit),
                    'from' => ($page - 1) * $limit + 1,
                    'to' => min($page * $limit, $totalCount)
                ]
            ]
        ]);
    }

    /**
     * Get top customers for a specific product
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTopCustomers(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'sort_by' => 'nullable|in:orders,quantity,amount',
            'limit' => 'nullable|integer|min:1|max:100'
        ]);

        $productId = $request->input('product_id');
        $sortBy = $request->input('sort_by', 'amount');
        $limit = $request->input('limit', 10);

        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }

        // Get users who have ordered this product
        $users = User::whereHas('orders.items.productVariant', function ($query) use ($productId) {
            $query->where('product_id', $productId);
        })
        ->withCount(['orders as total_orders' => function ($query) use ($productId) {
            $query->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                $subQuery->where('product_id', $productId);
            });
        }])
        ->with(['orders' => function ($query) use ($productId) {
            $query->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                $subQuery->where('product_id', $productId);
            })
            ->with(['items' => function ($itemQuery) use ($productId) {
                $itemQuery->whereHas('productVariant', function ($variantQuery) use ($productId) {
                    $variantQuery->where('product_id', $productId);
                });
            }])
            ->select('id', 'user_id', 'created_at');
        }])
        ->get();

        // Calculate statistics and sort
        $topCustomers = $users->map(function ($user) {
            $totalQuantity = 0;
            $totalAmount = 0;
            $orderDates = [];

            foreach ($user->orders as $order) {
                foreach ($order->items as $item) {
                    $totalQuantity += $item->quantity;
                    $totalAmount += $item->total;
                }
                $orderDates[] = $order->created_at;
            }

            return [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'total_orders' => $user->total_orders,
                'total_quantity' => $totalQuantity,
                'total_amount' => $totalAmount,
                'avg_amount_per_order' => $user->total_orders > 0 ? round($totalAmount / $user->total_orders, 2) : 0,
                'first_order_date' => !empty($orderDates) ? min($orderDates) : null,
                'last_order_date' => !empty($orderDates) ? max($orderDates) : null
            ];
        });

        // Sort based on the requested criteria
        $sortedCustomers = match($sortBy) {
            'orders' => $topCustomers->sortByDesc('total_orders'),
            'quantity' => $topCustomers->sortByDesc('total_quantity'),
            'amount' => $topCustomers->sortByDesc('total_amount'),
            default => $topCustomers->sortByDesc('total_amount')
        };

        $topCustomers = $sortedCustomers->take($limit)->values()->map(function ($customer, $index) {
            return array_merge($customer, ['rank' => $index + 1]);
        });

        return response()->json([
            'success' => true,
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'brand' => $product->brand
                ],
                'sort_by' => $sortBy,
                'top_customers' => $topCustomers
            ]
        ]);
    }

    /**
     * Get product analytics summary
     * 
     * @param int $productId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductSummary($productId)
    {
        $product = Product::with(['variants', 'categories'])->find($productId);
        
        if (!$product) {
            return response()->json([
                'error' => 'Product not found'
            ], 404);
        }

        // Get all order items for this product
        $orderItems = OrderItem::whereHas('productVariant', function ($query) use ($productId) {
            $query->where('product_id', $productId);
        })->with(['order', 'productVariant'])->get();

        // Calculate analytics
        $totalOrders = $orderItems->pluck('order.id')->unique()->count();
        $uniqueCustomers = $orderItems->pluck('order.user_id')->unique()->count();
        $totalQuantitySold = $orderItems->sum('quantity');
        $totalRevenue = $orderItems->sum('total');
        $avgQuantityPerOrder = $totalOrders > 0 ? round($totalQuantitySold / $totalOrders, 2) : 0;
        $avgRevenuePerOrder = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;
        
        $firstSaleDate = $orderItems->min('order.created_at');
        $lastSaleDate = $orderItems->max('order.created_at');

        // Get variant performance using ORM
        $variants = ProductVariant::where('product_id', $productId)
            ->with(['orderItems.order'])
            ->get();

        $variantPerformance = $variants->map(function ($variant) {
            $orderItems = $variant->orderItems;
            $quantitySold = $orderItems->sum('quantity');
            $revenue = $orderItems->sum('total');
            $ordersCount = $orderItems->pluck('order.id')->unique()->count();
            
            $conversionRate = ($variant->stock + $quantitySold) > 0 
                ? round(($quantitySold / ($variant->stock + $quantitySold)) * 100, 2) 
                : 0;

            return [
                'id' => $variant->id,
                'sku' => $variant->sku,
                'color' => $variant->color,
                'size' => $variant->size,
                'price' => (float) $variant->price,
                'stock' => (int) $variant->stock,
                'quantity_sold' => $quantitySold,
                'revenue' => $revenue,
                'orders_count' => $ordersCount,
                'conversion_rate' => $conversionRate
            ];
        })->sortByDesc('quantity_sold')->values();

        return response()->json([
            'success' => true,
            'data' => [
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'base_price' => $product->base_price,
                    'brand' => $product->brand,
                    'is_active' => $product->is_active,
                    'categories' => $product->categories->pluck('name'),
                    'total_variants' => $product->variants->count()
                ],
                'analytics' => [
                    'total_orders' => $totalOrders,
                    'unique_customers' => $uniqueCustomers,
                    'total_quantity_sold' => $totalQuantitySold,
                    'total_revenue' => $totalRevenue,
                    'avg_quantity_per_order' => $avgQuantityPerOrder,
                    'avg_revenue_per_order' => $avgRevenuePerOrder,
                    'first_sale_date' => $firstSaleDate,
                    'last_sale_date' => $lastSaleDate
                ],
                'variant_performance' => $variantPerformance
            ]
        ]);
    }
}