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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('code', 50)->unique();
            $table->string('unit', 30);
            $table->unsignedInteger('stock_current')->default(0);
            $table->unsignedInteger('stock_minimum')->default(5);
            $table->unsignedInteger('stock_maximum')->nullable();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category_id');
            $table->index('code');
            $table->index('is_active');
            $table->index('stock_current');
            $table->index('updated_at');
            $table->index(['is_active', 'stock_current'], 'items_active_stock_index');
            $table->index(['category_id', 'is_active'], 'items_category_active_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
