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
        Schema::create('stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->foreignId('carton_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('lpn_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('holder_key', 24)->storedAs(<<<'SQL'
            CASE
                WHEN carton_id IS NOT NULL THEN CONCAT('C', carton_id)
                WHEN lpn_id IS NOT NULL THEN CONCAT('L', lpn_id)
                WHEN location_id IS NOT NULL THEN CONCAT('B', location_id)
            END
            SQL)->nullable(false);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['article_id', 'holder_key']);
        });

        DB::statement('ALTER TABLE stock ADD CONSTRAINT chk_stock_holder CHECK (
        (`carton_id` IS NOT NULL) + (`lpn_id` IS NOT NULL) + (`location_id` IS NOT NULL) = 1)');
        DB::statement('ALTER TABLE stock ADD CONSTRAINT chk_stock_qty CHECK (`qty` > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
