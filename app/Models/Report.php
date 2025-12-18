<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'participant_id',
        'title',
        'section_id',
        'report_type_id',
        'need_hotel',
    ];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function type()
    {
        return $this->belongsTo(ReportType::class, 'report_type_id');
    }
}
