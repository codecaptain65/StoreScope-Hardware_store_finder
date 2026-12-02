<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Store extends Model
{
    use HasFactory;

    protected $fillable = ['town_id', 'name', 'slug', 'address', 'phone', 'email', 'whatsapp', 'opening_hours', 'closing_hours', 'status', 'image', 'rating', 'review_count',];


    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        
return $this->image ? asset('storage/' . $this->image) : null;
          
    }

    
    public function town():BelongsTo
    {
        return $this->belongsTo(Town::class);
    }


    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class,'store_product_category','store_id','product_category_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany('App\\Models\\Review'); 
    }

    public function refreshRating(): void
{
    $approved = $this->reviews()->where('status', 'approved');
    $this->update([
        'rating'       => round($approved->avg('rating') ?? 0, 1),
        'review_count' => $approved->count(),
    ]);
}
}
