<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename', 'path', 'mime_type', 'size',
        'user_id', 'imageable_type', 'imageable_id'
    ];

    // علاقة polymorphic (إذا أردت ربط الصور بأي موديل آخر)
    public function imageable()
    {
        return $this->morphTo();
    }

    // علاقة مع المستخدم (إذا كان هناك مستخدمين)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
