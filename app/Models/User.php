<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','role','avatar','phone','address','bio',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function products() { return $this->hasMany(Product::class); }
    public function orders()   { return $this->hasMany(Order::class); }
    public function reviews()  { return $this->hasMany(Review::class); }
    public function wishlist() { return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps(); }

    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function getAvatarUrlAttribute(): string
    {
        // If user has avatar stored AND the file actually exists
        if ($this->avatar) {
            // Try storage path
            $storagePath = storage_path('app/public/' . $this->avatar);
            $publicPath  = public_path('storage/' . $this->avatar);

            if (file_exists($storagePath) || file_exists($publicPath)) {
                return asset('storage/' . $this->avatar);
            }
        }

        // Fallback: SVG avatar with initials — zero external request
        $initials = strtoupper(mb_substr($this->name ?? 'U', 0, 1));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32">';
        $svg .= '<rect width="32" height="32" rx="16" fill="#FF2D20"/>';
        $svg .= '<text x="16" y="22" font-family="Arial,sans-serif" font-size="14" font-weight="bold" fill="white" text-anchor="middle">';
        $svg .= htmlspecialchars($initials);
        $svg .= '</text></svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
