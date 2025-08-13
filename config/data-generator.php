<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Data Generation Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the e-commerce data generator.
    | You can adjust these settings to optimize performance based on your
    | hardware specifications and requirements.
    |
    */

    'batch_sizes' => [
        'users' => env('DATA_GEN_USER_BATCH_SIZE', 10000),
        'products' => env('DATA_GEN_PRODUCT_BATCH_SIZE', 5000),
        'orders' => env('DATA_GEN_ORDER_BATCH_SIZE', 5000),
        'addresses' => env('DATA_GEN_ADDRESS_BATCH_SIZE', 5000),
        'variants' => env('DATA_GEN_VARIANT_BATCH_SIZE', 10000),
        'order_items' => env('DATA_GEN_ORDER_ITEM_BATCH_SIZE', 10000),
        'pivot_relations' => env('DATA_GEN_PIVOT_BATCH_SIZE', 10000),
    ],

    'scales' => [
        'small' => [
            'users' => 1000,
            'products' => 500,
            'orders' => 2000,
            'description' => 'Perfect for development and testing',
            'estimated_time' => '1-2 minutes',
            'estimated_rows' => '~15K',
        ],
        'medium' => [
            'users' => 10000,
            'products' => 5000,
            'orders' => 50000,
            'description' => 'Good for staging environments',
            'estimated_time' => '5-10 minutes',
            'estimated_rows' => '~200K',
        ],
        'large' => [
            'users' => 100000,
            'products' => 50000,
            'orders' => 500000,
            'description' => 'Production-like data volume',
            'estimated_time' => '30-60 minutes',
            'estimated_rows' => '~2M',
        ],
        'massive' => [
            'users' => 1000000,
            'products' => 100000,
            'orders' => 5000000,
            'description' => 'Big data testing',
            'estimated_time' => '2-4 hours',
            'estimated_rows' => '~20M+',
        ],
    ],

    'relationships' => [
        'addresses_per_user' => [
            'min' => 1,
            'max' => 4,
        ],
        'variants_per_product' => [
            'min' => 2,
            'max' => 5,
        ],
        'categories_per_product' => [
            'min' => 1,
            'max' => 3,
        ],
        'items_per_order' => [
            'min' => 1,
            'max' => 5,
        ],
        'quantity_per_item' => [
            'min' => 1,
            'max' => 3,
        ],
    ],

    'data_ranges' => [
        'product_price' => [
            'min' => 50000,
            'max' => 5000000,
        ],
        'variant_price' => [
            'min' => 25000,
            'max' => 7500000,
        ],
        'order_total' => [
            'min' => 50000,
            'max' => 2000000,
        ],
        'shipping_cost' => [
            'min' => 10000,
            'max' => 50000,
        ],
        'stock_quantity' => [
            'min' => 0,
            'max' => 1000,
        ],
    ],

    'performance' => [
        'disable_foreign_keys' => env('DATA_GEN_DISABLE_FK', true),
        'use_transactions' => env('DATA_GEN_USE_TRANSACTIONS', false),
        'memory_limit' => env('DATA_GEN_MEMORY_LIMIT', '2G'),
        'time_limit' => env('DATA_GEN_TIME_LIMIT', 0), // 0 = no limit
    ],

    'localization' => [
        'locale' => env('DATA_GEN_LOCALE', 'id_ID'),
        'currency' => env('DATA_GEN_CURRENCY', 'IDR'),
        'timezone' => env('DATA_GEN_TIMEZONE', 'Asia/Jakarta'),
    ],
];