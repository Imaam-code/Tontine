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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_id')->constrained()->onDelete('cascade');
            $table->integer('numero_tour');
            $table->date('date_tour');
             $table->foreignId('beneficiaire_id')
          ->nullable()
          ->constrained('membres')
          ->nullOnDelete();
            $table->decimal('montant_total', 10, 2);
            $table->enum('statut',['a_venir', 'en_cours', 'termine'])->default('a_venir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
