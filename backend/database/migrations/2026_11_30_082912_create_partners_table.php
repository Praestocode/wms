<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array ROLES = ['customer', 'supplier', 'plant'];

    private const array TYPE = ['b2b', 'b2c'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->enum('role', self::ROLES);
            $table->enum('type', self::TYPE)->nullable();
            $table->string('email', 255)->unique();
            $table->string('phone', 255)->nullable();
            $table->string('mobile', 255)->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        DB::statement("ALTER TABLE partners ADD CONSTRAINT chk_partners_type CHECK (
        (`role` = 'customer' AND `type` IS NOT NULL)
        OR (`role` <> 'customer' AND `type` IS NULL))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
