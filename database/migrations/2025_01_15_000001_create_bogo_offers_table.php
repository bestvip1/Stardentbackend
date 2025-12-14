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
        // جدول عروض BOGO الرئيسي
        Schema::create('bogo_offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_ar')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('banner_image_storage_type')->default('public');
            $table->integer('buy_quantity')->default(1);
            $table->integer('get_quantity')->default(1);
            $table->enum('discount_type', ['percentage', 'fixed', 'free'])->default('free');
            $table->decimal('discount_value', 10, 2)->default(100);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->boolean('status')->default(1);
            $table->enum('apply_type', ['all', 'category', 'sub_category', 'sub_sub_category', 'product', 'tag'])->default('product');
            $table->integer('min_purchase_amount')->nullable();
            $table->integer('max_discount_amount')->nullable();
            $table->integer('usage_limit')->nullable();
            $table->integer('usage_count')->default(0);
            $table->boolean('customer_limit_per_offer')->default(0);
            $table->integer('customer_usage_limit')->nullable();
            $table->timestamps();
        });

        // جدول ربط العروض بالأقسام
        Schema::create('bogo_offer_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bogo_offer_id')->constrained('bogo_offers')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->enum('category_type', ['main', 'sub', 'sub_sub'])->default('main');
            $table->timestamps();
        });

        // جدول ربط العروض بالمنتجات
        Schema::create('bogo_offer_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bogo_offer_id')->constrained('bogo_offers')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->timestamps();
        });

        // جدول ربط العروض بالتاقات
        Schema::create('bogo_offer_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bogo_offer_id')->constrained('bogo_offers')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('tags')->onDelete('cascade');
            $table->timestamps();
        });

        // جدول سجل استخدام العروض للعملاء
        Schema::create('bogo_offer_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bogo_offer_id')->constrained('bogo_offers')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('cascade');
            $table->integer('usage_count')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bogo_offer_usages');
        Schema::dropIfExists('bogo_offer_tags');
        Schema::dropIfExists('bogo_offer_products');
        Schema::dropIfExists('bogo_offer_categories');
        Schema::dropIfExists('bogo_offers');
    }
};
