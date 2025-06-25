<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'description',
        'price',
        'benefits'
    ];

    protected $casts = [
        'benefits' => 'array',
        'price' => 'decimal:2'
    ];

    /**
     * Get the members for this membership type.
     */
    public function members()
    {
        return $this->hasMany(Member::class);
    }
} 