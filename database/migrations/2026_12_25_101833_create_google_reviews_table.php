<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('review_id', 191)->unique();
            $table->string('name')->nullable();
            $table->text('photo')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->dateTime('reviewed_at');
            $table->dateTime('synced_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_reviews');
    }
};
