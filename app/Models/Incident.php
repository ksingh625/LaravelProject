<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'location',
        'incident_datetime',
        'image',
        'status',
        'is_anonymous',
        'user_id',
    ];

    protected $casts = [
        'incident_datetime' => 'datetime',
        'is_anonymous'      => 'boolean',
    ];

    /**
     * Eloquent Relationship: An incident belongs to one user.
     * Many-to-One: incidents -> users
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper: human-readable status label.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'      => 'Pending',
            'under_review' => 'Under Review',
            'resolved'     => 'Resolved',
            'dismissed'    => 'Dismissed',
            default        => ucfirst($this->status),
        };
    }

    /**
     * Helper: CSS class for status badge.
     */
    public function statusClass(): string
    {
        return match ($this->status) {
            'pending'      => 'badge-pending',
            'under_review' => 'badge-review',
            'resolved'     => 'badge-resolved',
            'dismissed'    => 'badge-dismissed',
            default        => '',
        };
    }
}
