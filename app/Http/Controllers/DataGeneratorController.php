<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{User, Address, Category, Product, ProductVariant, Order, OrderItem, Payment, Shipping};

class DataGeneratorController extends Controller
{
    public function index()
    {
        $stats = $this->getDataStats();
        return view('data-generator.index', compact('stats'));
    }

    public function stats()
    {
        return response()->json($this->getDataStats());
    }



    private function getDataStats()
    {
        return [
            'users' => User::count(),
            'addresses' => Address::count(),
            'categories' => Category::count(),
            'products' => Product::count(),
            'product_variants' => ProductVariant::count(),
            'product_categories' => DB::table('product_category')->count(),
            'orders' => Order::count(),
            'order_items' => OrderItem::count(),
            'payments' => Payment::count(),
            'shippings' => Shipping::count(),
            'total_rows' => User::count() + Address::count() + Category::count() + 
                           Product::count() + ProductVariant::count() + 
                           DB::table('product_category')->count() + Order::count() + 
                           OrderItem::count() + Payment::count() + Shipping::count(),
        ];
    }

    public function sampleData()
    {
        $data = [
            'recent_users' => User::latest()->take(5)->get(),
            'recent_products' => Product::with('variants')->latest()->take(5)->get(),
            'recent_orders' => Order::with(['user', 'items.productVariant.product'])
                                   ->latest()->take(5)->get(),
        ];

        return response()->json($data);
    }
}