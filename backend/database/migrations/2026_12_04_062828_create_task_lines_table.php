<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array STATUSES = ['pending', 'skipped', 'done', 'blocked', 'cancelled'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->restrictOnDelete();
            $table->foreignId('origin_location_id')->nullable()->constrained('locations')->restrictOnDelete();
            $table->foreignId('dest_location_id')->nullable()->constrained('locations')->restrictOnDelete();
            $table->foreignId('carton_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('lpn_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('status', self::STATUSES)->default('pending');
            $table->dateTime('completed_at')->nullable();
            // '->nullable()' is omitted on the generated columns below: they are nullable by default.
            $table->unsignedBigInteger('active_carton_id')->storedAs(<<<'SQL'
            IF(`status` IN ('done', 'cancelled'), NULL, `carton_id`)
            SQL);
            $table->unsignedBigInteger('active_lpn_id')->storedAs(<<<'SQL'
            IF(`status` IN ('done', 'cancelled'), NULL, `lpn_id`)
            SQL);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique('active_carton_id');
            $table->unique('active_lpn_id');
            $table->index(['task_id', 'status']);
        });

        DB::statement('ALTER TABLE task_lines ADD CONSTRAINT chk_task_lines_subject CHECK (
        (`carton_id` IS NOT NULL) + (`lpn_id` IS NOT NULL) = 1)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_lines');
    }
};
