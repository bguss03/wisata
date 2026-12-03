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
        if (! Schema::hasTable('wisata')) {
            Schema::create('wisata', function (Blueprint $table) {
                $table->increments('id_wisata');
                $table->string('kota', 10);
                $table->string('landmark', 100);
                $table->string('tarif', 10);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisata');
    }
};
