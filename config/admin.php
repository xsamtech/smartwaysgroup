<?php

use App\CategoryType;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Pricing;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;

return [
    'sections' => [
        'role' => [
            'model' => Role::class,
            'columns' => ['role_name', 'role_description'],
            'fields' => [
                'role_name' => ['type' => 'translated', 'required' => true],
                'role_description' => ['type' => 'translated', 'required' => false],
            ],
        ],
        'user' => [
            'model' => User::class,
            'columns' => ['firstname', 'lastname', 'email', 'status'],
            'filter' => 'status',
            'fields' => [
                'firstname' => ['type' => 'text', 'required' => false, 'max' => 255],
                'lastname' => ['type' => 'text', 'required' => false, 'max' => 255],
                'surname' => ['type' => 'text', 'required' => false, 'max' => 255],
                'partner_name' => ['type' => 'text', 'required' => false, 'max' => 255],
                'about_me' => ['type' => 'textarea', 'required' => false],
                'gender' => ['type' => 'radio', 'required' => false, 'options' => ['M', 'F']],
                'birthdate' => ['type' => 'date', 'required' => false],
                'country' => ['type' => 'country', 'required' => false],
                'city' => ['type' => 'text', 'required' => false, 'max' => 255],
                'address_1' => ['type' => 'textarea', 'required' => false],
                'address_2' => ['type' => 'textarea', 'required' => false],
                'p_o_box' => ['type' => 'text', 'required' => false, 'max' => 45],
                'currency' => ['type' => 'currency', 'required' => false, 'default' => 'USD'],
                'email' => ['type' => 'email', 'required' => false, 'max' => 255],
                'phone' => ['type' => 'tel', 'required' => false, 'max' => 45],
                'username' => ['type' => 'text', 'required' => false, 'max' => 255],
                'password' => ['type' => 'password', 'required' => false],
                'avatar_url' => ['type' => 'crop', 'required' => false],
                'cover_url' => ['type' => 'crop', 'required' => false],
                'status' => ['type' => 'select', 'required' => false, 'options' => ['created', 'activated', 'disabled', 'blocked', 'deleted'], 'default' => 'created'],
            ],
        ],
        'category' => [
            'model' => Category::class,
            'columns' => ['category_name', 'for_type', 'color'],
            'filter' => 'for_type',
            'fields' => [
                'category_name' => ['type' => 'translated', 'required' => true],
                'category_description' => ['type' => 'translated', 'required' => false],
                'icon' => ['type' => 'text', 'required' => false, 'max' => 45],
                'color' => ['type' => 'color', 'required' => false, 'max' => 45],
                'for_type' => ['type' => 'select', 'required' => true, 'options' => array_column(CategoryType::cases(), 'value')],
            ],
        ],
        'pricing' => [
            'model' => Pricing::class,
            'columns' => ['pricing_name', 'pricing_cost', 'currency'],
            'fields' => [
                'pricing_name' => ['type' => 'translated', 'required' => true],
                'pricing_cost' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9999999999.99],
                'currency' => ['type' => 'text', 'required' => false, 'max' => 45],
                'image_url' => ['type' => 'file', 'required' => false],
                'icon' => ['type' => 'text', 'required' => false, 'max' => 45],
                'color' => ['type' => 'color', 'required' => false, 'max' => 45],
            ],
        ],
        'product' => [
            'model' => Product::class,
            'columns' => ['product_name', 'quantity', 'price', 'currency'],
            'product_type' => 'product',
            'fields' => [
                'product_name' => ['type' => 'translated', 'required' => true],
                'product_description' => ['type' => 'translated', 'required' => false],
                'quantity' => ['type' => 'number', 'required' => false],
                'price' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9999999999.99],
                'currency' => ['type' => 'text', 'required' => false, 'max' => 45],
                'is_shared' => ['type' => 'checkbox', 'required' => false, 'default' => 0],
                'price_reduction_start' => ['type' => 'datetime-local', 'required' => false],
                'price_reduction_end' => ['type' => 'datetime-local', 'required' => false],
                'reduction_rate' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9.99],
                'category_id' => ['type' => 'relation', 'required' => false, 'table' => 'categories'],
                'user_id' => ['type' => 'relation', 'required' => false, 'table' => 'users'],
            ],
        ],
        'service' => [
            'model' => Product::class,
            'columns' => ['product_name', 'price', 'currency'],
            'product_type' => 'service',
            'fields' => [
                'product_name' => ['type' => 'translated', 'required' => true],
                'product_description' => ['type' => 'translated', 'required' => false],
                'quantity' => ['type' => 'number', 'required' => false],
                'price' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9999999999.99],
                'currency' => ['type' => 'text', 'required' => false, 'max' => 45],
                'is_shared' => ['type' => 'checkbox', 'required' => false, 'default' => 0],
                'price_reduction_start' => ['type' => 'datetime-local', 'required' => false],
                'price_reduction_end' => ['type' => 'datetime-local', 'required' => false],
                'reduction_rate' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9.99],
                'category_id' => ['type' => 'relation', 'required' => false, 'table' => 'categories'],
                'user_id' => ['type' => 'relation', 'required' => false, 'table' => 'users'],
            ],
        ],
        'post' => [
            'model' => Post::class,
            'columns' => ['post_title', 'type', 'visibility'],
            'filter' => 'type',
            'fields' => [
                'post_title' => ['type' => 'textarea', 'required' => false],
                'post_content' => ['type' => 'textarea', 'required' => false],
                'answered_for' => ['type' => 'relation', 'required' => false, 'table' => 'posts'],
                'type' => ['type' => 'select', 'required' => false, 'options' => ['app_info', 'news', 'comment'], 'default' => 'app_info'],
                'allow_comment' => ['type' => 'checkbox', 'required' => false, 'default' => 0],
                'allow_share' => ['type' => 'checkbox', 'required' => false, 'default' => 0],
                'visibility' => ['type' => 'select', 'required' => false, 'options' => ['public', 'customers', 'team'], 'default' => 'public'],
                'publish_at' => ['type' => 'datetime-local', 'required' => false],
                'product_id' => ['type' => 'relation', 'required' => false, 'table' => 'products'],
                'user_id' => ['type' => 'relation', 'required' => false, 'table' => 'users'],
            ],
        ],
        'payment' => [
            'model' => Payment::class,
            'columns' => ['reference', 'amount', 'currency', 'status'],
            'fields' => [
                'reference' => ['type' => 'text', 'required' => false, 'max' => 45],
                'provider_reference' => ['type' => 'text', 'required' => false, 'max' => 45],
                'order_number' => ['type' => 'textarea', 'required' => false],
                'amount' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9999999999.99],
                'amount_customer' => ['type' => 'number', 'required' => false, 'step' => '0.01', 'limit' => 9999999999.99],
                'phone' => ['type' => 'text', 'required' => false, 'max' => 45],
                'currency' => ['type' => 'text', 'required' => false, 'max' => 45],
                'channel' => ['type' => 'text', 'required' => false, 'max' => 45],
                'type' => ['type' => 'number', 'required' => true],
                'status' => ['type' => 'number', 'required' => false],
                'cart_id' => ['type' => 'number', 'required' => false, 'table' => 'carts'],
                'user_id' => ['type' => 'relation', 'required' => false, 'table' => 'users'],
            ],
        ],
    ],
    'description_fields' => [
        'description_title' => ['type' => 'translated', 'required' => true],
        'description_content' => ['type' => 'translated', 'required' => false],
    ],
];
