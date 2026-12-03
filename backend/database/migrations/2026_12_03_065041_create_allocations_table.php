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
        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_line_id')->constrained()->restrictOnDelete();
            $table->foreignId('carton_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['carton_id', 'order_line_id']);
        });

        DB::statement('ALTER TABLE allocations ADD CONSTRAINT chk_allocations_qty CHECK (`qty` > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
