<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TYPES = ['damage', 'discrepancy', 'missing', 'misplaced', 'unidentified', 'quality_hold'];

    private const array STATUSES = ['open', 'in_progress', 'resolved', 'closed'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->enum('type', self::TYPES);
            $table->enum('status', self::STATUSES)->default('open');
            $table->unsignedBigInteger('task_line_id')->nullable(); // Foreign key that will be constrained in a separate migration due to mutual dependencies between the 'issues', 'tasks', and 'task_lines' tables.
            $table->foreignId('opened_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('note')->nullable();
            $table->foreignId('order_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('carton_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('lpn_id')->nullable()->constrained()->restrictOnDelete();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->index('status');
        });

        DB::statement("ALTER TABLE issues ADD CONSTRAINT chk_issues_resolution CHECK (
        ( (`status` IN ('resolved', 'closed')) AND (`resolved_by` IS NOT NULL) )
        OR ( (`status` IN ('open', 'in_progress')) AND (`resolved_by` IS NULL) ))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
