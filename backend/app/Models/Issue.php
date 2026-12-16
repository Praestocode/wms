<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Issue extends Model
{
    use HasFactory;

    protected $table = 'issues';

    protected $primaryKey = 'id';

    protected $fillable = [
        'type',
        'status',
        'task_line_id',
        'opened_by',
        'resolved_by',
        'note',
        'order_id',
        'carton_id',
        'location_id',
        'lpn_id',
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

    public function openedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'opened_by', 'id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by', 'id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function carton(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'carton_id', 'id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function lpn(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'lpn_id', 'id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'issue_id', 'id');
    }
}
