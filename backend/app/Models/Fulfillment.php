<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fulfillment extends Model
{
    use HasFactory;

    protected $table = 'fulfillments';

    protected $primaryKey = 'id';

    protected $fillable = [
        'task_line_id',
        'order_line_id',
        'qty_requested',
        'qty_fulfilled',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function taskLine(): BelongsTo
    {
        return $this->belongsTo(TaskLine::class, 'task_line_id', 'id');
    }

    public function orderLine(): BelongsTo
    {
        return $this->belongsTo(OrderLine::class, 'order_line_id', 'id');
    }
}
