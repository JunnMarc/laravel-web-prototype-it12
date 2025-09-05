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
        Schema::create('table_componentmaster', function (Blueprint $table) {
            $table->id('ComponentId');
            $table->string('ComponentName');
            $table->enum('ItemType', ['Consumable', 'Non-Consumable']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_componentmaster');
    }
};
