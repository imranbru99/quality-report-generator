<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0210_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->date('due_on')->nullable();
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->string('method_name');
            $table->date('chase_on')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0210_cash');
    }
};
