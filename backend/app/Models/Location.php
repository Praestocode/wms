<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $primaryKey = 'id';

    protected $fillable = [
        'zone_id',
        'code',
        'type',
        'capacity',
        'aisle',
        'bay',
        'level',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_id', 'id');
    }

    public function lpns(): HasMany
    {
        return $this->hasMany(Lpn::class, 'location_id', 'id');
    }

    public function cartons(): HasMany
    {
        return $this->hasMany(Carton::class, 'location_id', 'id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'location_id', 'id');
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'location_id', 'id');
    }

    public function taskLinesOrigin(): HasMany
    {
        return $this->hasMany(TaskLine::class, 'origin_location_id', 'id');
    }

    public function taskLinesDest(): HasMany
    {
        return $this->hasMany(TaskLine::class, 'dest_location_id', 'id');
    }

    public function movementsOrigin(): HasMany
    {
        return $this->hasMany(Movement::class, 'origin_location_id', 'id');
    }

    public function movementsDest(): HasMany
    {
        return $this->hasMany(Movement::class, 'dest_location_id', 'id');
    }
}
