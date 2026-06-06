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
            $table->string('name');
            $table->text('description');
            $table->string('category', 100);
            $table->string('brand', 100)->nullable();
            $table->json('tags')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->string('sku', 100)->nullable()->unique();
            $table->string('image_url', 500)->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('category');
            $table->index('brand');
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};