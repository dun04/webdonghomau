<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'order_number',
        'subtotal',
        'shipping_fee',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'shipping_method',
        'shipping_city',
        'shipping_ward',
        'shipping_street',
        'shipping_note',
        'pickup_store_choice',
        'other_receiver_salutation',
        'other_receiver_name',
        'other_receiver_phone',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }
}