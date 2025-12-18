<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'amount',
        'payment_date',
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}
