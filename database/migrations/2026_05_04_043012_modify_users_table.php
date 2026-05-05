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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->nullable()
                ->after('id')
                ->constrained('divisions')
                ->nullOnDelete();

            $table->string('employee_id')
                ->nullable()
                ->after('division_id')
                ->Comment('NIP karyawan');

            $table->string('role', 20)
                ->default('user')
                ->after('employee_id');

            $table->boolean('is_active')
                ->after('role')
                ->default(true);

            $table->index('role');
            $table->index('is_active');
            $table->index('employee_id');
            $table->index(['role', 'is_active'], 'users_role_active_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['division_id']);
            $table->dropIndex('users_role_active_index');
            $table->dropColumn(['division_id', 'employee_id', 'role', 'is_active']);
        });
    }
};
