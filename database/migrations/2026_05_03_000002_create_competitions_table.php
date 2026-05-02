<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('type');
            $table->string('name');
            $table->string('title');
            $table->string('sub_title')->nullable();
            $table->string('background_image')->nullable();
            $table->text('about')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->date('last_day_of_join');
            $table->unsignedInteger('total_goal');
            $table->unsignedInteger('daily_goal');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->index(['type', 'is_enabled']);
            $table->index(['start_date', 'end_date']);
            $table->index('last_day_of_join');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
