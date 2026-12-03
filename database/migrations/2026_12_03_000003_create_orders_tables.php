<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) { $t->id(); $t->string('order_number')->unique(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('customer_name'); $t->string('phone'); $t->text('address'); $t->string('district'); $t->string('payment_method')->default('cod'); $t->string('payment_status')->default('unpaid'); $t->string('status')->default('placed'); $t->unsignedInteger('subtotal'); $t->unsignedInteger('delivery_fee')->default(0); $t->unsignedInteger('total'); $t->text('notes')->nullable(); $t->timestamps(); });
        Schema::create('order_items', function (Blueprint $t) { $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->string('product_name'); $t->string('variant_label')->nullable(); $t->unsignedInteger('unit_price'); $t->unsignedInteger('quantity'); $t->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); }
};
