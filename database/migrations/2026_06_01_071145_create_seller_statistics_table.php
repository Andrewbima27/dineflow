<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_statistics', function (Blueprint $table) {

            $table->id();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->integer('total_products')
                ->default(0);

            $table->integer('total_orders')
                ->default(0);

            $table->decimal('total_revenue', 12, 2)
                ->default(0);

            $table->float('average_rating')
                ->default(0);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_statistics');
    }
};