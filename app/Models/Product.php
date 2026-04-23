<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','category_id','title','slug','description',
        'price','stock','image','is_active',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn($p) => $p->slug = Str::slug($p->title).'-'.Str::random(5));
    }

    // ── Relations ──
    public function user()       { return $this->belongsTo(User::class); }
    public function category()   { return $this->belongsTo(Category::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function wishedBy()   { return $this->belongsToMany(User::class, 'wishlists')->withTimestamps(); }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function allReviews() { return $this->hasMany(Review::class)->latest(); }

    // ── Scopes ──
    public function scopeActive($q)     { return $q->where('is_active', true); }
    public function scopeSearch($q, $t) { return $q->where(fn($q) => $q->where('title','LIKE',"%{$t}%")->orWhere('description','LIKE',"%{$t}%")); }
    public function scopeByCategory($q,$id) { return $q->when($id, fn($q) => $q->where('category_id', $id)); }
    public function scopeSorted($q, $sort)
    {
        return match($sort) {
            'price_asc'  => $q->orderBy('price','asc'),
            'price_desc' => $q->orderBy('price','desc'),
            'oldest'     => $q->orderBy('created_at','asc'),
            default      => $q->orderBy('created_at','desc'),
        };
    }

    // ── Accessors — use eager loaded values ONLY, never lazy load ──
    public function getImageUrlAttribute(): string
    {
        if ($this->image) return asset('storage/'.$this->image);
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300">';
        $svg .= '<rect width="400" height="300" fill="#1e293b"/>';
        $svg .= '<text x="200" y="140" font-family="Arial" font-size="14" fill="#94a3b8" text-anchor="middle">Pas d\'image</text>';
        $svg .= '<text x="200" y="165" font-family="Arial" font-size="13" fill="#FF2D20" text-anchor="middle">'.htmlspecialchars(mb_substr($this->title,0,30)).'</text></svg>';
        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    // IMPORTANT: Only use eager-loaded values — never trigger lazy queries
    public function getAverageRatingAttribute(): float
    {
        // Only use withAvg() pre-loaded value
        if (array_key_exists('reviews_avg_rating', $this->attributes)) {
            return round((float)($this->attributes['reviews_avg_rating'] ?? 0), 1);
        }
        return 0.0; // Never lazy load
    }

    public function getReviewsCountAttribute(): int
    {
        // Only use withCount() pre-loaded value
        if (array_key_exists('reviews_count', $this->attributes)) {
            return (int)($this->attributes['reviews_count'] ?? 0);
        }
        return 0; // Never lazy load
    }

    public function getFormattedPriceAttribute(): string { return number_format($this->price, 2, ',', ' ').' DT'; }
    public function getInStockAttribute(): bool          { return $this->stock > 0; }
}
