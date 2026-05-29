<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();

            // الحقول الأساسية للتقييم
            $table->morphs('rateable'); // هذا ينشئ rateable_id و rateable_type تلقائياً

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->integer('rating'); // قيمة التقييم (مثلاً 1-5)
            $table->text('review')->nullable(); // تعليق اختياري

            $table->timestamps();

            // لمنع تكرار التقييم لنفس المستخدم لنفس العنصر
            $table->unique(['user_id', 'rateable_id', 'rateable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
