<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TYPES = ['rack', 'bay', 'staging', 'dock'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->constrained()->restrictOnDelete();
            $table->string('code', 64)->unique();
            $table->enum('type', self::TYPES);
            $table->unsignedSmallInteger('capacity');
            $table->unsignedSmallInteger('aisle')->nullable();
            $table->unsignedSmallInteger('bay')->nullable();
            $table->unsignedSmallInteger('level')->nullable();
            $table->boolean('active')->default(true);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['aisle', 'bay', 'level']);
            $table->index(['zone_id', 'type']);
        });

        DB::statement("ALTER TABLE locations ADD CONSTRAINT chk_locations_coordinates
        CHECK (
        ( (`type` <> 'rack') AND (`aisle` IS NULL AND `bay` IS NULL AND `level` IS NULL) )
        OR ( (`type` = 'rack') AND (`aisle` IS NOT NULL AND `bay` IS NOT NULL AND `level` IS NOT NULL) ))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
