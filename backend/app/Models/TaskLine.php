<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskLine extends Model
{
    use HasFactory;

    protected $table = 'task_lines';

    protected $primaryKey = 'id';

    protected $fillable = [
        'task_id',
        'origin_location_id',
        'dest_location_id',
        'carton_id',
        'lpn_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id', 'id');
    }

    public function locationOrigin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id', 'id');
    }

    public function locationDest(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'dest_location_id', 'id');
    }

    public function carton(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'carton_id', 'id');
    }

    public function lpn(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'lpn_id', 'id');
    }

    public function fulfillments(): HasMany
    {
        return $this->hasMany(Fulfillment::class, 'task_line_id', 'id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class, 'task_line_id', 'id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'task_line_id', 'id');
    }
}
