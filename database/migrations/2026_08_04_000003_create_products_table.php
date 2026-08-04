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
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('sku', 64)->unique()->nullable();
            $table->string('barcode', 64)->unique();
            $table->enum('barcode_type', ['barcode', 'qr'])->default('barcode');
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('sell_price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->string('unit', 20)->default('pcs');
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->string('image_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category_id');
            $table->index('is_active');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
