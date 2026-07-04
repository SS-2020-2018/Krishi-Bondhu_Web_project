<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_tips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('tip_id')->constrained('tips')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['farmer_id', 'tip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_tips');
    }
};
