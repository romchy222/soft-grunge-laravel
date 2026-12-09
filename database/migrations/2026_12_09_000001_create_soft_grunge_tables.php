<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('moysklad_id')->unique();
            $table->string('article')->nullable()->index();
            $table->string('moysklad_group')->nullable()->index();
            $table->string('original_name');
            $table->string('display_name')->nullable();
            $table->text('search_synonyms')->nullable();
            $table->text('description')->nullable();
            $table->text('materials')->nullable();
            $table->string('category')->nullable()->index();
            $table->string('sub_category')->nullable()->index();
            $table->integer('price')->nullable()->index();
            $table->integer('old_price')->nullable();
            $table->boolean('is_new')->default(false)->index();
            $table->json('images')->nullable();
            $table->string('transparent_image')->nullable();
            $table->json('sizes')->nullable();
            $table->integer('total_stock')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('idempotency_key')->unique();
            $table->enum('type', ['order', 'preorder'])->default('order');
            $table->string('customer_name');
            $table->string('customer_phone')->index();
            $table->text('comment')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('items');
            $table->integer('total_amount')->default(0);
            $table->enum('status', ['new', 'confirmed', 'paid', 'shipped', 'completed', 'cancelled'])->default('new');
            $table->enum('sync_status', ['pending', 'synced', 'failed'])->default('pending');
            $table->string('moysklad_order_id')->nullable();
            $table->integer('sync_attempts')->default(0);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image_url');
            $table->string('link')->default('/catalog');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('outfits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->json('items');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->enum('source', ['instagram', 'tiktok', 'telegram', 'search', 'direct'])->default('direct');
            $table->timestamp('last_active_at')->index();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('collection');
            $table->string('document_id');
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('phone_challenges', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->index();
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->integer('attempts')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('staff_2fa_challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_2fa_challenges');
        Schema::dropIfExists('phone_challenges');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('outfits');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
