<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('offer_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // Migrate existing data
        $offers = DB::table('offers')->whereNotNull('category_id')->get();
        foreach ($offers as $offer) {
            DB::table('offer_categories')->insert([
                'offer_id' => $offer->id,
                'category_id' => $offer->category_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Drop the old column
        Schema::table('offers', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained();
        });

        // Restore data (picking first category)
        $pivots = DB::table('offer_categories')->get();
        foreach ($pivots as $pivot) {
            DB::table('offers')->where('id', $pivot->offer_id)->update(['category_id' => $pivot->category_id]);
        }

        Schema::dropIfExists('offer_categories');
    }
};
