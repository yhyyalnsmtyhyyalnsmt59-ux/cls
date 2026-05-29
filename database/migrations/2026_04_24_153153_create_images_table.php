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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->enum('type', ['main', 'secondary'])->default('secondary')->comment('main: رئيسي, secondary: فرعي');
            $table->foreignId('landmark_id')->constrained('landmarks')->onDelete('cascade');
            $table->timestamps();

            // إضافة فهرس للبحث السريع
            $table->index('landmark_id');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
