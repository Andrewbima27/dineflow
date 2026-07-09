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
        Schema::table("users", function (Blueprint $table) {
            $table->integer("otp_attempts")->default(0)->after("last_login_at");

            $table
                ->timestamp("otp_locked_until")
                ->nullable()
                ->after("otp_attempts");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("users", function (Blueprint $table) {
            $table->dropColumn(["otp_attempts", "otp_locked_until"]);
        });
    }
};
