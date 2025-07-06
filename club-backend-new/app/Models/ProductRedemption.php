<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'points_spent',
        'status'
    ];

    protected $casts = [
        'points_spent' => 'integer'
    ];

    /**
     * Get the user who made the redemption.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that was redeemed.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
