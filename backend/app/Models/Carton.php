<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carton extends Model
{
    use HasFactory;

    protected $table = 'cartons';

    protected $primaryKey = 'id';

    protected $fillable = [
        'code',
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

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function lpn(): BelongsTo
    {
        return $this->belongsTo(Lpn::class, 'lpn_id', 'id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'carton_id', 'id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class, 'carton_id', 'id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'carton_id', 'id');
    }

    public function taskLines(): HasMany
    {
        return $this->hasMany(TaskLine::class, 'carton_id', 'id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class, 'carton_id', 'id');
    }

    public function movementsOrigin(): HasMany
    {
        return $this->hasMany(Movement::class, 'origin_carton_id', 'id');
    }

    public function movementsDest(): HasMany
    {
        return $this->hasMany(Movement::class, 'dest_carton_id', 'id');
    }
}
