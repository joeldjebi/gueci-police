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
        Schema::table('prefecture_de_polices', function (Blueprint $table) {
            $table->unsignedBigInteger('police_id')->nullable()->after('status');
            $table->foreign('police_id')
                  ->references('id')
                  ->on('police')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prefecture_de_polices', function (Blueprint $table) {
            $table->dropForeign(['police_id']);
            $table->dropColumn('police_id');
        });
    }
};
