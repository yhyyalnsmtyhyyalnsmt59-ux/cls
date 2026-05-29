<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    // ... الحقول الموجودة

    // علاقة مع التقييمات
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // متوسط التقييم
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->approved()->avg('rating') ?? 0;
    }

    // عدد التقييمات
    public function getRatingsCountAttribute()
    {
        return $this->ratings()->approved()->count();
    }
}
