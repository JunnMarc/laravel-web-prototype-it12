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
        Schema::create('table_itemmaster', function (Blueprint $table) {
            $table->id('ItemId');
            $table->foreignId('CategoryId')->constrained();
            $table->integer('StockRef');
            $table->string('StockItem');
            $table->string('Unit');
            $table->decimal('StockPrice', 10, 2);
            $table->enum('ItemType', ['Consumable', 'Non-Consumable']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_itemmaster');
    }
};
