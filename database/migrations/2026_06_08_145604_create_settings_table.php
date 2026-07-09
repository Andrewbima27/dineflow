<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("settings", function (Blueprint $table) {
            $table->id();

            $table->string("marketplace_name")->default("DineFlow");

            $table->string("support_email")->default("support@dineflow.test");

            $table->integer("delivery_fee")->default(12000);

            $table->string("delivery_time")->default("30 - 45 Minutes");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("settings");
    }
};
