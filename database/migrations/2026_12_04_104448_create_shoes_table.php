<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to create the `shoes` table in MySQL.
     */
    public function up(): void
    {
        Schema::create('shoes', function (Blueprint $table) {
            // Auto-incrementing primary key (BIGINT UNSIGNED)
            $table->id();

            // Core shoe attributes (varied data types for rich forms & validation)
            $table->string('name', 120);
            $table->string('brand', 80);
            $table->string('category', 60);
            // Precision 4, scale 1 supports sizes like 7.0 up to 18.5
            $table->decimal('size', 4, 1);
            $table->string('colorway', 100);
            // Precision 8, scale 2 supports prices up to $999,999.99
            $table->decimal('price', 8, 2);
            // Unsigned integer so stock cannot be negative at the database level
            $table->unsignedInteger('stock_quantity')->default(0);
            // Optional image URL/path so shoes can render visuals without requiring an upload first
            $table->string('image_url', 255)->nullable();
            // Boolean flag to highlight select pairs on the storefront
            $table->boolean('is_featured')->default(false);

            // Adds `created_at` and `updated_at` timestamp columns automatically
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations if rolled back (`php artisan migrate:rollback`).
     */
    public function down(): void
    {
        Schema::dropIfExists('shoes');
    }
};