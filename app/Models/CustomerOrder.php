<?php

namespace App\Models;

use Database\Factories\CustomerOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerOrder extends Model
{
    /** @use HasFactory<CustomerOrderFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'customer_orders';

    protected $fillable = [
        'reason',
        'price_at_that_time',
        'currency',
        'quantity',
        'product_id',
        'cart_id',
    ];

    protected function casts(): array
    {
        return [
            'price_at_that_time' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }
}
