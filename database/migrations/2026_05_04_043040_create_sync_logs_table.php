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
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('device_id', 100);
            $table->timestamp('last_sync_at');
            $table->unsignedInteger('records_pulled')->default(0);
            $table->unsignedInteger('records_pushed')->default(0);
            $table->string('status', 20)->default('success');
            $table->text('error_message')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'device_id'], 'sync_logs_user_device_unique');
            $table->index('last_sync_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
