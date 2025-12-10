<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'quote_id',
        'order_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'status',
        'hours',
        'total',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'hours'      => 'decimal:2',
        'total'      => 'decimal:2',
    ];


    // Relaciones
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }
}