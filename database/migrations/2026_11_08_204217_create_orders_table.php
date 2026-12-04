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
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('client_id')->constrained();
            $table->foreignUuid('fixer_id')->constrained();
            $table->text('details');
            $table->integer('reviewing_cost');
            $table->dateTime('scheduled_at')->nullable();
            $table->decimal('fixer_cost', 10, 2)->nullable();
            $table->decimal('tools_cost', 10, 2)->nullable();
            $table->enum('status', ['pending', 'reviewing', 'priced', 'accepted', 'refused', 'finished'])->default('pending');
            $table->text('notes')->nullable();
            $table->enum('rate', [1, 2, 3, 4, 5])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
