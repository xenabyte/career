<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobVacancy extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_JOB = 'Job Vacancy';
    public const TYPE_WORKSTUDY = 'Work Study';
    public const TYPE_JOB_SIWES = 'SIWES';

    public const TYPES = [
        self::TYPE_JOB => 'Full-Time / Staff',
        self::TYPE_WORKSTUDY => 'Work Study',
        self::TYPE_JOB_SIWES => 'SIWES / Internship',
    ];

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'application_deadline',
        'type',
        'status',
        'cgpa',
        'level_id',
        'employment_letter',
        'slug',
        'image',
    ];

    protected $casts = [
        'application_deadline' => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get the jobLevel that owns the JobVacancy.
     */
    public function jobLevel()
    {
        return $this->belongsTo(JobLevel::class, 'level_id', 'id');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $q) {
                $q->whereNull('application_deadline')
                    ->orWhereDate('application_deadline', '>=', today());
            });
    }

    public function isExpired(): bool
    {
        return $this->application_deadline !== null
            && now()->startOfDay()->gt($this->application_deadline->copy()->startOfDay());
    }

    public function isOpen(): bool
    {
        return strtolower((string) $this->status) === 'active' && !$this->isExpired();
    }

    public function daysRemaining(): ?int
    {
        if ($this->application_deadline === null) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->application_deadline->copy()->startOfDay(), false);
    }

    public function flyerUrl(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }

            return config('career.portal_url') . '/' . ltrim($this->image, '/');
        }

        return asset('assets/images/about.png');
    }

    public function applyUrl(): string
    {
        $portalUrl = config('career.portal_url');
        $query = $this->slug ? '?vacancy=' . urlencode($this->slug) : '';

        if ($this->type === self::TYPE_WORKSTUDY) {
            return $portalUrl . '/student/vacancies' . $query;
        }

        return $portalUrl . '/career/home' . $query;
    }

    public function typeBadgeClass(): string
    {
        return match ($this->type) {
            self::TYPE_WORKSTUDY => 'bg-success-subtle text-success',
            self::TYPE_JOB_SIWES => 'bg-warning-subtle text-warning',
            default => 'bg-info-subtle text-info',
        };
    }

    public function formattedHourlyRate(): ?string
    {
        if (!$this->jobLevel || $this->jobLevel->hourly_rate === null) {
            return null;
        }

        return '₦' . number_format(((float) $this->jobLevel->hourly_rate) / 100, 2) . '/hr';
    }
}
