<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array STATUSES = ['active', 'exhausted'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lpns', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->enum('status', self::STATUSES)->default('active');
            $table->foreignId('operator_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->restrictOnDelete();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        DB::statement('ALTER TABLE lpns ADD CONSTRAINT chk_lpns_position CHECK (
        (`operator_id` IS NOT NULL) + (`location_id` IS NOT NULL) = 1)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lpns');
    }
};
