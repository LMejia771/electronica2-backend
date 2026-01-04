<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectRecording extends Model
{
    protected $fillable = ['subject_id', 'vod_name', 'recorded_at'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}