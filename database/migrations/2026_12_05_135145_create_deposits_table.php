<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('waste_category_id')->constrained()->restrictOnDelete();
            $table->string('waste_category_name');
            $table->string('unit', 10);
            $table->decimal('quantity', 12, 3);
            $table->unsignedInteger('points_per_unit');
            $table->unsignedBigInteger('total_points');
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};