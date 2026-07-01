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
        Schema::table('police', function (Blueprint $table) {
            $table->unsignedBigInteger('prefecture_de_police_id')->nullable()->after('created_by');
            $table->foreign('prefecture_de_police_id')
                  ->references('id')
                  ->on('prefecture_de_polices')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('police', function (Blueprint $table) {
            $table->dropForeign(['prefecture_de_police_id']);
            $table->dropColumn('prefecture_de_police_id');
        });
    }
};
