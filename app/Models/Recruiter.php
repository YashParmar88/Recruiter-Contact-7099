<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recruiter extends Model
{
    use HasFactory, SoftDeletes;

    // Allowed source options
    public const SOURCES = [
        'LinkedIn',
        'Placement Cell',
        'Referral',
        'Job Fair',
        'Other',
    ];

    // Allowed status options
    public const STATUSES = [
        'New',
        'Active',
        'Cold',
    ];

    // Columns allowed for mass assignment
    protected $fillable = [
        'user_id',
        'company_id',
        'name',
        'email',
        'phone',
        'designation',
        'linkedin_url',
        'city',
        'source',
        'status',
        'notes',
    ];

    // Recruiter belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Recruiter optionally belongs to one company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // Recruiter has many interactions
    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    // Calculate latest non-deleted interaction date
    public function getLastContactDateAttribute(): ?Carbon
    {
        $latest = $this->relationLoaded('interactions')
            ? $this->interactions->max('interaction_date')
            : $this->interactions()->max('interaction_date');

        if (! $latest) {
            return null;
        }

        return $latest instanceof Carbon ? $latest : Carbon::parse($latest);
    }

    // Calculate Freshness label dynamically (never stored in DB)
    public function getFreshnessAttribute(): string
    {
        $lastContact = $this->last_contact_date;

        if (! $lastContact) {
            return 'Inactive';
        }

        $days = $lastContact->copy()->startOfDay()->diffInDays(now()->startOfDay());

        if ($days <= 7) {
            return 'Recently Contacted';
        }

        if ($days <= 30) {
            return 'Needs Follow-up';
        }

        return 'Inactive';
    }

    // Format last contact label (e.g. Today, 2 days ago, Never)
    public function getLastContactLabelAttribute(): string
    {
        $lastContact = $this->last_contact_date;

        if (! $lastContact) {
            return 'Never';
        }

        $days = $lastContact->copy()->startOfDay()->diffInDays(now()->startOfDay());

        if ($days === 0) {
            return 'Today';
        }

        if ($days === 1) {
            return '1 day ago';
        }

        return $days . ' days ago';
    }
}