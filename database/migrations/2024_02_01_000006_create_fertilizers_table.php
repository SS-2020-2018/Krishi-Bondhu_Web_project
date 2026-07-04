<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fertilizers', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name');
            $table->string('fertilizer_name');
            $table->string('application_stage')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('crop_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fertilizers');
    }
};
