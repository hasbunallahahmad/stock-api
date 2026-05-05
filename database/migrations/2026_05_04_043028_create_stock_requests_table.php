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
        Schema::create('stock_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 50)->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('item_id')
                ->constrained('items')
                ->restrictOnDelete();
            $table->unsignedInteger('quantity_requested');
            $table->string('status', 20)->default('pending');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->uuid('client_uuid')->nullable()->unique();
            $table->boolean('is_synced')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index('user_id');
            $table->index('item_id');
            $table->index('client_uuid');
            $table->index('updated_at');
            $table->index(['user_id', 'status'],     'requests_user_status_index');
            $table->index(['status', 'created_at'],  'requests_status_date_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_requests');
    }
};
