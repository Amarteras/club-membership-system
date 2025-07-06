<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'points_cost',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'points_cost' => 'integer'
    ];

    /**
     * Get the redemptions for this product.
     */
    public function redemptions()
    {
        return $this->hasMany(ProductRedemption::class);
    }
}
