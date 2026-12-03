<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('coupons', function (Blueprint $t) { $t->id(); $t->string('code')->unique(); $t->string('type')->default('percent'); $t->unsignedInteger('value'); $t->unsignedInteger('min_subtotal')->default(0); $t->unsignedInteger('max_discount')->nullable(); $t->boolean('is_active')->default(true); $t->timestamp('expires_at')->nullable(); $t->timestamps(); });
        Schema::create('wishlists', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->timestamps(); $t->unique(['user_id','product_id']); });
        Schema::table('orders', function (Blueprint $t) { $t->string('coupon_code')->nullable(); $t->unsignedInteger('discount')->default(0); });
    }
    public function down(): void { Schema::dropIfExists('wishlists'); Schema::dropIfExists('coupons'); Schema::table('orders', function (Blueprint $t) { $t->dropColumn(['coupon_code','discount']); }); }
};
