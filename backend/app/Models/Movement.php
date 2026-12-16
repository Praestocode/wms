<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movement extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $table = 'movements';

    protected $primaryKey = 'id';

    protected $fillable = [
        'task_id',
        'task_line_id',
        'user_id',
        'carton_id',
        'lpn_id',
        'article_id',
        'qty',
        'origin_carton_id',
        'origin_location_id',
        'origin_lpn_id',
        'dest_carton_id',
        'dest_location_id',
        'dest_lpn_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'task_id', 'id');
    }

    public function taskLine(): BelongsTo
    {
        return $this->belongsTo(TaskLine::class, 'task_line_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function carton(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'carton_id', 'id');
    }

    public function lpn(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'lpn_id', 'id');
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_id', 'id');
    }

    public function cartonOrigin(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'origin_carton_id', 'id');
    }

    public function locationOrigin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id', 'id');
    }

    public function lpnOrigin(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'origin_lpn_id', 'id');
    }

    public function cartonDest(): BelongsTo
    {
        return $this->belongsTo(Carton::class, 'dest_carton_id', 'id');
    }

    public function locationDest(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'dest_location_id', 'id');
    }

    public function lpnDest(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'dest_lpn_id', 'id');
    }
}
