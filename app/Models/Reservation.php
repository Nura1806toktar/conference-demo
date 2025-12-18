<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'hotel_id',
        'check_in',
        'check_out',
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
