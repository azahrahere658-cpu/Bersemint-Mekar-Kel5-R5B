<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'user_id', 'name', 'rating', 'comment', 'photo', 'is_visible'];

    protected $casts = [
        'rating'     => 'integer',
        'is_visible' => 'boolean',
    ];

    /** URL foto ulasan (null kalau tidak ada atau filenya sudah hilang). */
    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (! \Illuminate\Support\Facades\Storage::disk('public')->exists($this->photo)) {
            return null;
        }

        // Pakai path relatif supaya tetap benar walau dibuka lewat host berbeda.
        return '/storage/' . ltrim($this->photo, '/');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_visible', true);
    }
}
