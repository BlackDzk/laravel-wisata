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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            //name
            $table->string('name')->unique();
            //description
            $table->text('description')->nullable();
            //price
            $table->decimal('price', 10, 2);
            //stock
            $table->integer('stock')->default(0);
            //category_id
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            //image
            $table->string('image')->nullable();
            //status string draft, published, archived
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            //criteria enum perorangan rombongan
            $table->enum('criteria', ['perorangan', 'rombongan'])->default('perorangan');
            //favorite boolean
            $table->boolean('favorite')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
