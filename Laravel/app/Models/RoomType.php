<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $fillable = ['name', 'description', 'price_per_night', 'capacity'];

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function __toString(): string
    {
        return (string) $this->name;
    }
}
