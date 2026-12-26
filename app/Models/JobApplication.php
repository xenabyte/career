<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_APPLIED = 'applied';
    public const STATUS_INTERVIEW = 'request_interview';
    public const STATUS_OFFERED = 'approved';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'job_vacancy_id',
        'career_id',
        'student_id',
        'status',
        'appointment_letter',
    ];

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }
}
