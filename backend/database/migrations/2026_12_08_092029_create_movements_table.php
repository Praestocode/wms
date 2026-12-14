<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->restrictOnDelete();
            $table->foreignId('task_line_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('carton_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('lpn_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('article_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty')->nullable();
            $table->foreignId('origin_carton_id')->nullable()->constrained('cartons')->restrictOnDelete();
            $table->foreignId('origin_location_id')->nullable()->constrained('locations')->restrictOnDelete();
            $table->foreignId('origin_lpn_id')->nullable()->constrained('lpns')->restrictOnDelete();
            $table->foreignId('dest_carton_id')->nullable()->constrained('cartons')->restrictOnDelete();
            $table->foreignId('dest_location_id')->nullable()->constrained('locations')->restrictOnDelete();
            $table->foreignId('dest_lpn_id')->nullable()->constrained('lpns')->restrictOnDelete();
            $table->dateTime('created_at')->useCurrent();

            $table->index(['carton_id', 'created_at']);
            $table->index(['origin_carton_id', 'created_at']);
            $table->index(['dest_carton_id', 'created_at']);
            $table->index(['lpn_id', 'created_at']);
            $table->index(['article_id', 'created_at']);
        });

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_subject CHECK (
        (`carton_id` IS NOT NULL) + (`lpn_id` IS NOT NULL) + (`article_id` IS NOT NULL) = 1)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_payload CHECK (
        (`article_id` IS NULL AND `qty` IS NULL) OR (`article_id` IS NOT NULL AND `qty` IS NOT NULL AND `qty` > 0))');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_origin CHECK (
        (`origin_carton_id` IS NOT NULL) + (`origin_location_id` IS NOT NULL) + (`origin_lpn_id` IS NOT NULL) <= 1)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_dest CHECK (
        (`dest_carton_id` IS NOT NULL) + (`dest_location_id` IS NOT NULL) + (`dest_lpn_id` IS NOT NULL) <= 1)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_carton_sides CHECK (
        `article_id` IS NOT NULL OR (`origin_carton_id` IS NULL AND `dest_carton_id` IS NULL))');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_sides CHECK (
        COALESCE(`origin_carton_id`, `origin_location_id`, `origin_lpn_id`, `dest_carton_id`, `dest_location_id`, `dest_lpn_id`) IS NOT NULL)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_carton_distinct CHECK (
        `origin_carton_id` <> `dest_carton_id`)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_lpn_distinct CHECK (
        `origin_lpn_id` <> `dest_lpn_id`)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_location_distinct CHECK (
        `origin_location_id` <> `dest_location_id`)');

        DB::statement('ALTER TABLE movements ADD CONSTRAINT chk_movements_lpn_sides CHECK (
        (`lpn_id` IS NULL)
        OR (`origin_lpn_id` IS NULL AND `dest_lpn_id` IS NULL))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};
