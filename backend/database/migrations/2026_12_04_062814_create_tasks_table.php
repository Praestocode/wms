<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TYPES = ['receiving', 'putaway', 'picking', 'break_pack', 'packing', 'shipping', 'transfer', 'adjustment'];

    private const array STATUSES = ['unassigned', 'assigned', 'in_progress', 'completed', 'suspended', 'standby', 'cancelled'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->foreignId('issue_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete(); // Having this column set to NULL means that the task was created automatically by the system.
            $table->enum('type', self::TYPES);
            $table->enum('status', self::STATUSES)->default('unassigned');
            $table->text('note')->nullable();
            $table->dateTime('assigned_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->index(['user_id', 'status']);
            $table->index(['type', 'status']);
        });

        DB::statement("ALTER TABLE tasks ADD CONSTRAINT chk_tasks_assignment CHECK (
        `status` = 'cancelled'
        OR (`status` = 'unassigned' AND `user_id` IS NULL)
        OR (`status` <> 'unassigned' AND `user_id` IS NOT NULL))");

        DB::statement("ALTER TABLE tasks ADD CONSTRAINT chk_tasks_adjustment_note CHECK (
        `type` <> 'adjustment' OR `note` IS NOT NULL)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
