<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE payments
            MODIFY status ENUM(
                'pending',
                'pending_verification',
                'paid',
                'failed'
            )
            DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE payments
            MODIFY status ENUM(
                'pending',
                'paid',
                'failed'
            )
            DEFAULT 'pending'");
    }
};
