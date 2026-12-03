<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('name_bn')->nullable(); $t->string('slug')->unique(); $t->string('icon')->default('🛒'); $t->integer('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps(); });
        Schema::create('products', function (Blueprint $t) { $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->string('name_bn')->nullable(); $t->string('slug')->unique(); $t->text('description')->nullable(); $t->unsignedInteger('price'); $t->unsignedInteger('compare_price')->nullable(); $t->string('badge')->nullable(); $t->string('image')->nullable(); $t->integer('stock')->default(0); $t->boolean('is_featured')->default(false); $t->boolean('is_active')->default(true); $t->decimal('rating',2,1)->default(4.8); $t->integer('sold_count')->default(0); $t->timestamps(); });
        Schema::create('product_variants', function (Blueprint $t) { $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->string('label'); $t->unsignedInteger('price'); $t->integer('stock')->default(0); $t->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('product_variants'); Schema::dropIfExists('products'); Schema::dropIfExists('categories'); }
};
