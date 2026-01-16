<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('mobile')->nullable();
            $table->string('profile_pic')->nullable();
            $table->date('dob')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Admins
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['super_admin', 'content_manager', 'company_admin'])->default('content_manager');
            $table->timestamps();
        });

        // Banks
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('primary_color')->default('#000000');
            $table->timestamps();
        });

        // Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable(); // URL or icon name
            $table->timestamps();
        });

        // Cards (e.g. HBL Gold, SCB Platinum)
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g. "Visa Platinum"
            $table->string('image')->nullable();
            $table->string('bin_ranges')->nullable(); // JSON of BINs for validation
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Companies (Merchants)
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Offers
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title'); // e.g. "20% Off on Food"
            $table->text('description')->nullable();
            $table->string('discount_type')->default('percentage'); // percentage, flat, bogo
            $table->decimal('discount_value', 8, 2)->default(0);
            $table->text('terms_conditions')->nullable();
            $table->dateTime('valid_from')->nullable();
            $table->dateTime('valid_until')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Offer Applicability (If offer is restricted to specific cards/banks)
        // If empty, applies to all? Usually strict.
        Schema::create('offer_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('card_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // User Cards (Wallet)
        Schema::create('user_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('card_id')->constrained()->cascadeOnDelete();
            $table->string('card_number_masked'); // ************1234
            $table->boolean('is_verified')->default(false);
            $table->timestamp('activated_at')->nullable();
            $table->timestamps();
        });

        // App Config
        Schema::create('app_configs', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, boolean
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_configs');
        Schema::dropIfExists('user_cards');
        Schema::dropIfExists('offer_cards');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('cards');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('banks');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('users');
    }
};
