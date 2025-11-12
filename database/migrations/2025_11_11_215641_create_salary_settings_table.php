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
        Schema::create('salary_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('period_start_date')->default(29);
            $table->decimal('daily_wage', 10, 2)->default(120000);
            $table->decimal('standard_hours', 5, 2)->default(9);
            $table->decimal('overtime_rate', 10, 2)->default(15000);
            $table->decimal('sunday_multiplier', 3, 2)->default(2);
            $table->decimal('half_day_threshold', 5, 2)->default(4);
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_settings');
    }
};
