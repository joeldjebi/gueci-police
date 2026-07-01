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
        Schema::create('rdv_promoteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prefecture_de_police_id')->constrained('prefecture_de_polices')->onDelete('cascade');
            $table->foreignId('promoteur_id')->constrained('promoteurs')->onDelete('cascade');
            $table->string('date_et_heure', 50);
            $table->text('description');
            $table->string('fichier', 200);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rdv_promoteurs');
    }
};
