<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0210_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->date('next_delivery')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0210_supply');
    }
};
