<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desk extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'columns_count',
        'sort_order',
        'room_zone',
    ];

    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class)->orderBy('side')->orderBy('position_index');
    }
}
