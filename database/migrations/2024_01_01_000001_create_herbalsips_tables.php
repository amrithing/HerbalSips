<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable(); $t->text('address')->nullable(); $t->boolean('is_admin')->default(false);
        });
        Schema::create('categories', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('tagline')->nullable(); $t->timestamps(); });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('blend_notes')->nullable(); $t->string('benefit')->nullable();
            $t->text('description')->nullable(); $t->decimal('price', 10, 2);
            $t->unsignedInteger('stock')->default(0); $t->string('image')->nullable();
            $t->boolean('is_new')->default(true); $t->string('card_tone', 16)->nullable(); $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->unsignedInteger('quantity')->default(1); $t->timestamps();
        });
        Schema::create('wishlists', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained(); $t->decimal('total', 10, 2);
            $t->string('status')->default('pending'); $t->string('payment_method'); $t->string('payment_status')->default('unpaid');
            $t->string('phone'); $t->text('address'); $t->string('transaction_uuid')->nullable()->unique(); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity'); $t->decimal('price', 10, 2); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->string('method');
            $t->decimal('amount', 10, 2); $t->string('transaction_code')->nullable(); $t->string('status'); $t->timestamps();
        });
    }
};
