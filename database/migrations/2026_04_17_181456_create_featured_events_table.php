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
        Schema::create('featured_events', function (Blueprint $table) {
    $table->id();
    $table->string('title_ar');
    $table->string('title_en');
    $table->text('description_ar')->nullable();
    $table->text('description_en')->nullable();
    $table->string('image');              // صورة الحدث
    $table->date('start_date');
    $table->date('end_date')->nullable();
    $table->string('location_ar');
    $table->string('location_en');
    $table->string('button_text_ar');     // "اكتشف المزيد"
    $table->string('button_text_en');     // "Discover More"
    $table->string('button_link');        // رابط داخل التطبيق (place/1 أو event/5)
    $table->integer('order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('featured_events');
    }
};
