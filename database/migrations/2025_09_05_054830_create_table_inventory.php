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
        Schema::create('table_inventory', function (Blueprint $table) {
            $table->id('InventoryId');
            $table->foreignId('ItemId')->constrained();
            $table->integer('Quantity');
            $table->decimal('Value', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_inventory');
    }
};
