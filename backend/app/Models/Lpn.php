<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lpn extends Model
{
    use HasFactory;

    protected $table = 'lpns';

    protected $primaryKey = 'id';

    protected $fillable = [
        'code',
        'status',
        'operator_id',
        'location_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id', 'id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function cartons(): HasMany
    {
        return $this->hasMany(Carton::class, 'lpn_id', 'id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'lpn_id', 'id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'lpn_id', 'id');
    }

    public function taskLines(): HasMany
    {
        return $this->hasMany(TaskLine::class, 'lpn_id', 'id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class, 'lpn_id', 'id');
    }

    public function movementsOrigin(): HasMany
    {
        return $this->hasMany(Movement::class, 'origin_lpn_id', 'id');
    }

    public function movementsDest(): HasMany
    {
        return $this->hasMany(Movement::class, 'dest_lpn_id', 'id');
    }
}
