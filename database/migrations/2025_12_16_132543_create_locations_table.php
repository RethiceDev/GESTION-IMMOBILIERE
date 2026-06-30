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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('pays');
            $table->string('departement');
            $table->string('type');
            $table->string('numero');
            $table->string('commune');
            $table->string('arrondissement');
            $table->string('loyer');
            $table->string('avance');
            $table->string('description');
            $table->string('photo');
            $table->string('video');
            $table->string('paiement');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
