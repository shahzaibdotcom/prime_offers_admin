<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('user_cards', function (Blueprint $table) {
            // Ensure schema matches User model relationship
            if (!Schema::hasColumn('user_cards', 'card_number_masked')) {
                $table->string('card_number_masked')->nullable()->after('card_id');
            }
            if (!Schema::hasColumn('user_cards', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('card_number_masked');
            }
            if (!Schema::hasColumn('user_cards', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('is_verified');
            }
            // Remove old column if it exists and is inconsistent
            if (Schema::hasColumn('user_cards', 'card_number')) {
                $table->dropColumn('card_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_cards', function (Blueprint $table) {
            $table->dropColumn(['card_number_masked', 'is_verified', 'activated_at']);
        });
    }
};
