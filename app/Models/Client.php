<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'tax_id',
        'notes',   // CIF / NIF
    ];

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function quoteItems()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}