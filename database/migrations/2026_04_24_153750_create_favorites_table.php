<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('landmark_id')->constrained('landmarks')->onDelete('cascade');
            $table->timestamps();

            // منع تكرار نفس المستخدم لنفس المعلم
            $table->unique(['user_id', 'landmark_id']);

            // إضافة فهارس للبحث السريع
            $table->index('user_id');
            $table->index('landmark_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
