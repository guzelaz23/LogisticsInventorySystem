<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->bigIncrements('master_id');
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->unsignedBigInteger('categories_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->string('brand', 100)->nullable();
            $table->string('unit', 30)->default('pcs');
            $table->integer('min_stock')->default(0);
            $table->integer('current_stock')->default(0);
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->foreign('categories_id')->references('categories_id')->on('categories')->nullOnDelete();
            $table->foreign('supplier_id')->references('id')->on('suppliers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
