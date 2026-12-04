<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    protected $fillable = [
        'user_id', 'name', 'slug', 'email', 'phone', 'website', 'address_line1', 'address_line2', 
        'city', 'state_id', 'country_id', 'zip', 'description', 'status', 'rating', 'logo', 
        'dot_number', 'mc_number', 'license_number', 'service_type', 'is_active', 'is_featured', 'is_lead_active', 'is_claimed', 'claimed_by_user_id',
        'meta_title', 'meta_description'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($company) {
            if (empty($company->slug)) $company->slug = Str::slug($company->name);
        });
    }

    public function owner() { return $this->belongsTo(User::class, 'user_id'); }
    public function state() { return $this->belongsTo(State::class); }
    public function country() { return $this->belongsTo(Country::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function claims() { return $this->hasMany(CompanyClaim::class); }
    public function leads() { return $this->hasMany(ContactMoverLead::class); }
    public function quoteLeads() { return $this->hasMany(Lead::class); }

    public function averageRating(): float
    {
        $avg = $this->reviews()->where('status', 'approved')->avg('rating');
        return $avg ? round((float)$avg, 1) : 0.0;
    }

    public function getAddressAttribute(): ?string
    {
        return $this->address_line1;
    }

    public function getZipCodeAttribute(): ?string
    {
        return $this->zip;
    }

    public function getUsdotNumberAttribute(): ?string
    {
        return $this->dot_number;
    }

    public function getMetaTitleAttribute(): string
    {
        $manualTitle = $this->getRawOriginal('meta_title');
        if (!empty($manualTitle)) {
            return Str::limit($manualTitle, 60, '');
        }

        $location = '';
        if ($this->city) {
            $location .= $this->city;
        }
        if ($this->state) {
            $location .= ($location ? ', ' : '') . ($this->state->code ?? $this->state->name);
        }
        $locationStr = $location ?: 'US';

        $ratingVal = (float)$this->rating;
        $hasRating = $ratingVal > 0;
        
        $id = $this->id ?: 1;
        $pattern = $id % 3;

        if ($pattern === 0) {
            $candidate = $hasRating
                ? "{$this->name} ({$locationStr}) | {$ratingVal}★ Reviews"
                : "{$this->name} - Movers in {$locationStr} | Move Smoth";
        } elseif ($pattern === 1) {
            $candidate = $hasRating
                ? "{$this->name} in {$locationStr} | Reviews & Quotes"
                : "{$this->name} | {$locationStr} Movers | Move Smoth";
        } else {
            $candidate = $this->dot_number
                ? "{$this->name} | {$locationStr} | USDOT #{$this->dot_number}"
                : "{$this->name} | {$locationStr} Movers | Move Smoth";
        }

        if (strlen($candidate) > 60) {
            $candidate = Str::limit("{$this->name} | {$locationStr}", 47, '') . ' | Move Smoth';
        }
        if (strlen($candidate) > 60) {
            $candidate = Str::limit($this->name, 47, '') . ' | Move Smoth';
        }

        return Str::limit($candidate, 60, '');
    }

    public function getMetaDescriptionAttribute(): string
    {
        $manualDesc = $this->getRawOriginal('meta_description');
        if (!empty($manualDesc)) {
            return Str::limit($manualDesc, 155, '');
        }

        $location = '';
        if ($this->city) {
            $location .= $this->city;
        }
        if ($this->state) {
            $location .= ($location ? ', ' : '') . ($this->state->code ?? $this->state->name);
        }
        $locationStr = $location ?: 'your area';

        $reviewCount = $this->reviews->where('status', 'approved')->count();
        $ratingVal = (float)$this->rating;
        if ($ratingVal > 0 && $reviewCount > 0) {
            $reviewsStr = "Rated {$ratingVal}/5 across {$reviewCount} verified reviews.";
        } else {
            $reviewsStr = "Compare services, USDOT licensing, and customer reviews.";
        }

        $dotStr = $this->dot_number ? " (USDOT #{$this->dot_number})" : "";

        $id = $this->id ?: 1;
        $pattern = $id % 3;

        if ($pattern === 0) {
            $desc = "Read verified reviews for {$this->name} in {$locationStr}{$dotStr}. {$reviewsStr} Request a free quote on Move Smoth today.";
        } elseif ($pattern === 1) {
            $desc = "Verified profile for {$this->name} in {$locationStr}{$dotStr}. {$reviewsStr} Compare movers and request free quotes on Move Smoth.";
        } else {
            $desc = "Need licensed movers in {$locationStr}? Check {$this->name}{$dotStr} ratings, services, and reviews—then request a free quote on Move Smoth.";
        }

        return Str::limit(trim(preg_replace('/\s+/', ' ', $desc)), 155, '');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        
        // Auto fallback to slug-based filename inside the public companies storage
        $slug = $this->slug ?: Str::slug($this->name);
        $extensions = ['png', 'jpg', 'jpeg', 'webp', 'svg', 'gif'];
        foreach ($extensions as $ext) {
            $filename = "companies/{$slug}.{$ext}";
            if (file_exists(public_path('storage/' . $filename))) {
                return asset('storage/' . $filename);
            }
        }
        
        return null;
    }
}
