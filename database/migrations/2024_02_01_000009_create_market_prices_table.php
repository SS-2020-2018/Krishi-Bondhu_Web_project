<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_prices', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name');
            $table->decimal('price_per_unit', 10, 2);
            $table->string('unit')->default('kg');
            $table->string('market_name')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('crop_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_prices');
    }
};
