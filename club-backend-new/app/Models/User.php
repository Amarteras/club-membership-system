<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'is_admin',
        'points',
        'monthly_bookings',
        'monthly_bookings_reset_date'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Auto-hash with Laravel 11+
            'is_admin' => 'boolean',
            'points' => 'integer',
            'monthly_bookings' => 'integer',
            'monthly_bookings_reset_date' => 'datetime'
        ];
    }

    /**
     * Get the user's current active membership.
     */
    public function membership()
    {
        return $this->hasOne(Member::class)->where('status', 'active');
    }

    /**
     * Get all memberships for the user.
     */
    public function memberships()
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Get the user's product redemptions.
     */
    public function productRedemptions()
    {
        return $this->hasMany(ProductRedemption::class);
    }

    /**
     * Get the user's bookings.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the monthly booking limit based on membership tier.
     */
    public function getMonthlyBookingLimit()
    {
        $membership = $this->membership;
        if (!$membership) {
            return 0;
        }

        switch ($membership->membership->type) {
            case 'silver':
                return 5;
            case 'gold':
                return 10;
            case 'platinum':
                return 30;
            default:
                return 0;
        }
    }

    /**
     * Check if user can make a booking this month.
     */
    public function canMakeBooking()
    {
        $this->resetMonthlyBookingsIfNeeded();
        return $this->monthly_bookings < $this->getMonthlyBookingLimit();
    }

    /**
     * Reset monthly bookings if it's a new month.
     */
    public function resetMonthlyBookingsIfNeeded()
    {
        $now = now();
        $resetDate = $this->monthly_bookings_reset_date ? $this->monthly_bookings_reset_date->format('Y-m') : null;
        
        if (!$resetDate || $resetDate !== $now->format('Y-m')) {
            $this->update([
                'monthly_bookings' => 0,
                'monthly_bookings_reset_date' => $now->startOfMonth()
            ]);
        }
    }

    /**
     * Increment monthly bookings count.
     */
    public function incrementMonthlyBookings()
    {
        $this->resetMonthlyBookingsIfNeeded();
        $this->increment('monthly_bookings');
    }
}
