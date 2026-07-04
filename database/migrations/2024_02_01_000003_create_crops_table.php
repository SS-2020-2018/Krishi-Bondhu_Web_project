<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->date('planting_date');
            $table->date('harvest_date')->nullable();
            $table->decimal('land_area', 8, 2)->comment('in decimal acres/bigha');
            $table->enum('status', ['planted', 'growing', 'harvested'])->default('planted');
            $table->timestamps();

            $table->index(['farmer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
