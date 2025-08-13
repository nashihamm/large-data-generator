<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

class ProductAnalyticsORMController extends Controller
{
    /**
     * Get order count per user for a specific product using pure ORM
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

        // Get product with relationships
        $product = Product::select('id', 'name', 'slug', 'brand', 'base_price')->find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Get users who have ordered this product with eager loading
        $usersQuery = User::select('id', 'name', 'email')
            ->whereHas('orders.items.productVariant', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->with([
                'orders' => function ($query) use ($productId) {
                    $query->select('id', 'user_id', 'created_at')
                        ->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                            $subQuery->where('product_id', $productId);
                        })
                        ->with([
                            'items' => function ($itemQuery) use ($productId) {
                                $itemQuery->select('id', 'order_id', 'quantity', 'total')
                                    ->whereHas('productVariant', function ($variantQuery) use ($productId) {
                                        $variantQuery->where('product_id', $productId);
                                    });
                            }
                        ]);
                }
            ]);

        // Get total count for pagination
        $totalCount = User::whereHas('orders.items.productVariant', function ($query) use ($productId) {
            $query->where('product_id', $productId);
        })->count();

        // Apply pagination
        $users = $usersQuery->skip(($page - 1) * $limit)->take($limit)->get();

        // Process user data
        $customers = $users->map(function ($user) {
            $orders = $user->orders;
            $totalOrders = $orders->count();
            $totalQuantity = $orders->sum(function ($order) {
                return $order->items->sum('quantity');
            });
            $totalAmount = $orders->sum(function ($order) {
                return $order->items->sum('total');
            });
            
            $orderDates = $orders->pluck('created_at')->filter();
            
            return [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'total_orders' => $totalOrders,
                'total_quantity' => $totalQuantity,
                'total_amount' => $totalAmount,
                'avg_amount_per_order' => $totalOrders > 0 ? round($totalAmount / $totalOrders, 2) : 0,
                'first_order_date' => $orderDates->min(),
                'last_order_date' => $orderDates->max()
            ];
        })->sortByDesc('total_orders')->sortByDesc('total_amount')->values();

        // Calculate summary using collections
        $allOrderItems = OrderItem::select('quantity', 'total', 'order_id')
            ->whereHas('productVariant', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->with(['order:id,user_id'])
            ->get();

        $summary = [
            'unique_customers' => $allOrderItems->pluck('order.user_id')->unique()->count(),
            'total_orders' => $allOrderItems->pluck('order_id')->unique()->count(),
            'total_quantity_sold' => $allOrderItems->sum('quantity'),
            'total_revenue' => $allOrderItems->sum('total'),
        ];
        
        $summary['avg_quantity_per_order'] = $summary['total_orders'] > 0 
            ? round($summary['total_quantity_sold'] / $summary['total_orders'], 2) : 0;
        $summary['avg_amount_per_order'] = $summary['total_orders'] > 0 
            ? round($summary['total_revenue'] / $summary['total_orders'], 2) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->toArray(),
                'summary' => $summary,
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
     * Get top customers for a specific product using ORM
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

        $product = Product::select('id', 'name', 'slug', 'brand')->find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Get users with their order data for this product
        $users = User::select('id', 'name', 'email')
            ->whereHas('orders.items.productVariant', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->with([
                'orders' => function ($query) use ($productId) {
                    $query->select('id', 'user_id', 'created_at')
                        ->whereHas('items.productVariant', function ($subQuery) use ($productId) {
                            $subQuery->where('product_id', $productId);
                        })
                        ->with([
                            'items' => function ($itemQuery) use ($productId) {
                                $itemQuery->select('id', 'order_id', 'quantity', 'total')
                                    ->whereHas('productVariant', function ($variantQuery) use ($productId) {
                                        $variantQuery->where('product_id', $productId);
                                    });
                            }
                        ]);
                }
            ])
            ->get();

        // Process and sort customers
        $customers = $users->map(function ($user) {
            $orders = $user->orders;
            $totalOrders = $orders->count();
            $totalQuantity = $orders->sum(function ($order) {
                return $order->items->sum('quantity');
            });
            $totalAmount = $orders->sum(function ($order) {
                return $order->items->sum('total');
            });
            
            $orderDates = $orders->pluck('created_at')->filter();
            
            return [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'total_orders' => $totalOrders,
                'total_quantity' => $totalQuantity,
                'total_amount' => $totalAmount,
                'avg_amount_per_order' => $totalOrders > 0 ? round($totalAmount / $totalOrders, 2) : 0,
                'first_order_date' => $orderDates->min(),
                'last_order_date' => $orderDates->max()
            ];
        });

        // Sort based on criteria
        $sortedCustomers = match($sortBy) {
            'orders' => $customers->sortByDesc('total_orders'),
            'quantity' => $customers->sortByDesc('total_quantity'),
            'amount' => $customers->sortByDesc('total_amount'),
            default => $customers->sortByDesc('total_amount')
        };

        $topCustomers = $sortedCustomers->take($limit)->values()
            ->map(function ($customer, $index) {
                return array_merge($customer, ['rank' => $index + 1]);
            });

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->toArray(),
                'sort_by' => $sortBy,
                'top_customers' => $topCustomers
            ]
        ]);
    }

    /**
     * Get comprehensive product analytics using ORM
     * 
     * @param int $productId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductSummary($productId)
    {
        $product = Product::with([
            'variants:id,product_id,sku,color,size,price,stock',
            'categories:id,name'
        ])->find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Get order items for analytics
        $orderItems = OrderItem::select('id', 'order_id', 'product_variant_id', 'quantity', 'total')
            ->whereHas('productVariant', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->with([
                'order:id,user_id,created_at',
                'productVariant:id,product_id,sku,color,size,price,stock'
            ])
            ->get();

        // Calculate main analytics
        $analytics = [
            'total_orders' => $orderItems->pluck('order_id')->unique()->count(),
            'unique_customers' => $orderItems->pluck('order.user_id')->unique()->count(),
            'total_quantity_sold' => $orderItems->sum('quantity'),
            'total_revenue' => $orderItems->sum('total'),
            'first_sale_date' => $orderItems->min('order.created_at'),
            'last_sale_date' => $orderItems->max('order.created_at')
        ];
        
        $analytics['avg_quantity_per_order'] = $analytics['total_orders'] > 0 
            ? round($analytics['total_quantity_sold'] / $analytics['total_orders'], 2) : 0;
        $analytics['avg_revenue_per_order'] = $analytics['total_orders'] > 0 
            ? round($analytics['total_revenue'] / $analytics['total_orders'], 2) : 0;

        // Calculate variant performance
        $variantPerformance = $product->variants->map(function ($variant) use ($orderItems) {
            $variantItems = $orderItems->where('product_variant_id', $variant->id);
            $quantitySold = $variantItems->sum('quantity');
            $revenue = $variantItems->sum('total');
            $ordersCount = $variantItems->pluck('order_id')->unique()->count();
            
            $totalStock = $variant->stock + $quantitySold;
            $conversionRate = $totalStock > 0 ? round(($quantitySold / $totalStock) * 100, 2) : 0;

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
                'analytics' => $analytics,
                'variant_performance' => $variantPerformance
            ]
        ]);
    }

    /**
     * Get customer purchase history for a specific product
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCustomerPurchaseHistory(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $productId = $request->input('product_id');
        $userId = $request->input('user_id');

        $product = Product::select('id', 'name', 'brand')->find($productId);
        $user = User::select('id', 'name', 'email')->find($userId);

        if (!$product || !$user) {
            return response()->json(['error' => 'Product or User not found'], 404);
        }

        // Get user's orders for this product
        $orders = Order::select('id', 'user_id', 'status', 'total', 'created_at')
            ->where('user_id', $userId)
            ->whereHas('items.productVariant', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->with([
                'items' => function ($query) use ($productId) {
                    $query->select('id', 'order_id', 'product_variant_id', 'quantity', 'price', 'total')
                        ->whereHas('productVariant', function ($variantQuery) use ($productId) {
                            $variantQuery->where('product_id', $productId);
                        })
                        ->with('productVariant:id,sku,color,size,price');
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        // Process order history
        $purchaseHistory = $orders->map(function ($order) {
            $productItems = $order->items;
            
            return [
                'order_id' => $order->id,
                'order_date' => $order->created_at,
                'order_status' => $order->status,
                'order_total' => $order->total,
                'product_items' => $productItems->map(function ($item) {
                    return [
                        'variant_id' => $item->product_variant_id,
                        'sku' => $item->productVariant->sku,
                        'color' => $item->productVariant->color,
                        'size' => $item->productVariant->size,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->price,
                        'total_price' => $item->total
                    ];
                }),
                'product_quantity' => $productItems->sum('quantity'),
                'product_total' => $productItems->sum('total')
            ];
        });

        // Calculate summary
        $summary = [
            'total_orders' => $orders->count(),
            'total_quantity' => $purchaseHistory->sum('product_quantity'),
            'total_spent' => $purchaseHistory->sum('product_total'),
            'first_purchase' => $orders->max('created_at'),
            'last_purchase' => $orders->min('created_at'),
            'avg_order_value' => $orders->count() > 0 ? round($purchaseHistory->sum('product_total') / $orders->count(), 2) : 0
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->toArray(),
                'customer' => $user->toArray(),
                'summary' => $summary,
                'purchase_history' => $purchaseHistory
            ]
        ]);
    }
}