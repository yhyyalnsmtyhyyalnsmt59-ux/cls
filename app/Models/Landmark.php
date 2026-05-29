<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Landmark extends Model
{
    public function images(){
        return $this->hasMany(Image::class, 'landmark_id');
    }
}
