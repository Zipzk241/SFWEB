<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = ['first_name', 'last_name', 'email', 'phone'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function __toString(): string
    {
        return $this->first_name.' '.$this->last_name;
    }
}
