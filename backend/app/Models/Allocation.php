<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Allocation extends Model
{
    use HasFactory;

    protected $table = 'allocations';

    protected $primaryKey = 'id';

    protected $fillable = [
        'order_line_id',
        'carton_id',
        'qty',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function orderLine(): BelongsTo
    {
        return $this->belongsTo(OrderLine::class, 'order_line_id', 'id');
    }

    public function carton(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'carton_id', 'id');
    }
}
