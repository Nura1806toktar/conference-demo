<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'surname',
        'name',
        'patronymic',
        'degree',
        'academic_title',
        'science_field',
        'workplace',
        'department',
        'position',
        'country',
        'city_id',
        'postal_code',
        'address',
        'work_phone',
        'home_phone',
        'email',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
}

