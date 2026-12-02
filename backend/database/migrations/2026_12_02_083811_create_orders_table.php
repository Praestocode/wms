<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array ORDER_TYPES = ['inbound', 'outbound'];

    private const array STATUSES = ['new', 'in_progress', 'partially_fulfilled', 'fulfilled', 'cancelled'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('external_ref', 64)->unique();
            $table->string('code', 64)->unique();
            $table->enum('type', self::ORDER_TYPES);
            $table->enum('status', self::STATUSES)->default('new');
            $table->foreignId('partner_id')->constrained()->restrictOnDelete();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->index('status');
            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
