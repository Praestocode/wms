<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    use HasFactory;

    protected $table = 'partners';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'role',
        'type',
        'email',
        'phone',
        'mobile',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'partner_id', 'id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'partner_id', 'id');
    }
}
