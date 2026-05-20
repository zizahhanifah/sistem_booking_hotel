<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'room_id',
        'check_in', 'check_out', 'total_nights', 'total_guests',
        'total_price', 'status', 'special_request', 'paid_at',
    ];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
        'paid_at'   => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'checked_in']);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public static function generateCode(): string
    {
        return 'BK-' . strtoupper(uniqid());
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'warning',
            'confirmed'   => 'info',
            'checked_in'  => 'success',
            'checked_out' => 'secondary',
            'cancelled'   => 'danger',
            default       => 'secondary',
        };
    }
}