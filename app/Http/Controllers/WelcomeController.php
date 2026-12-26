<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Support\SafeProfileHtml;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class WelcomeController extends Controller
{
    public function welcome(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);
        $selectedType = trim((string) $request->query('type', ''));
        $onlyOpen = $request->boolean('open_only');
        $sort = trim((string) $request->query('sort', 'recommended'));

        $allowedTypes = array_keys(JobVacancy::TYPES);
        if (!in_array($selectedType, $allowedTypes, true)) {
            $selectedType = '';
        }

        $allowedSorts = ['recommended', 'deadline', 'newest'];
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'recommended';
        }

        $today = today()->toDateString();

        // Single aggregate query with short cache (3 minutes)
        $stats = Cache::remember('career.vacancy_stats.' . $today, 180, function () use ($today) {
            $rawStats = JobVacancy::where('status', 'active')
                ->selectRaw('COUNT(*) as total')
                ->selectRaw('SUM(CASE WHEN application_deadline IS NULL OR application_deadline >= ? THEN 1 ELSE 0 END) as open_count', [$today])
                ->selectRaw('SUM(CASE WHEN type = ? THEN 1 ELSE 0 END) as jobs_count', [JobVacancy::TYPE_JOB])
                ->selectRaw('SUM(CASE WHEN type = ? THEN 1 ELSE 0 END) as work_study_count', [JobVacancy::TYPE_WORKSTUDY])
                ->selectRaw('SUM(CASE WHEN type = ? THEN 1 ELSE 0 END) as siwes_count', [JobVacancy::TYPE_JOB_SIWES])
                ->first();

            return [
                'total' => (int) ($rawStats->total ?? 0),
                'open' => (int) ($rawStats->open_count ?? 0),
                'jobs' => (int) ($rawStats->jobs_count ?? 0),
                'work_study' => (int) ($rawStats->work_study_count ?? 0),
                'siwes' => (int) ($rawStats->siwes_count ?? 0),
            ];
        });

        $query = ($onlyOpen ? JobVacancy::open() : JobVacancy::where('status', 'active'))
            ->select([
                'id',
                'title',
                'description',
                'application_deadline',
                'type',
                'status',
                'cgpa',
                'level_id',
                'slug',
                'image',
                'created_at',
            ])
            ->with('jobLevel:id,name,hourly_rate')
            ->withCount('applications')
            ->when($selectedType !== '', fn ($q) => $q->where('type', $selectedType))
            ->when($search !== '', function ($q) use ($search) {
                $escaped = addcslashes($search, '%_\\');
                $q->where(function ($subQuery) use ($escaped) {
                    $subQuery->where('title', 'like', "%{$escaped}%")
                        ->orWhere('description', 'like', "%{$escaped}%")
                        ->orWhere('requirements', 'like', "%{$escaped}%");
                });
            });

        if ($sort === 'deadline') {
            $query->orderByRaw('CASE WHEN application_deadline IS NULL OR application_deadline >= ? THEN 0 ELSE 1 END ASC', [$today])
                ->orderByRaw('CASE WHEN application_deadline IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('application_deadline', 'asc')
                ->orderBy('id', 'desc');
        } elseif ($sort === 'newest') {
            $query->orderBy('id', 'desc');
        } else {
            $query->orderByRaw('CASE WHEN application_deadline IS NULL OR application_deadline >= ? THEN 0 ELSE 1 END ASC', [$today])
                ->orderBy('id', 'desc');
        }

        $jobVacancies = $query->paginate(9)->withQueryString();

        $featuredVacancy = null;
        if ($search === '' && $selectedType === '' && !$onlyOpen && $jobVacancies->currentPage() === 1) {
            $featuredVacancy = $jobVacancies->first();
        }

        return view('welcome', [
            'jobVacancies' => $jobVacancies,
            'featuredVacancy' => $featuredVacancy,
            'stats' => $stats,
            'search' => $search,
            'selectedType' => $selectedType,
            'onlyOpen' => $onlyOpen,
            'sort' => $sort,
            'vacancyTypes' => JobVacancy::TYPES,
        ]);
    }

    public function jobVacancy(string $slug)
    {
        $jobVacancy = JobVacancy::with('jobLevel:id,name,hourly_rate')
            ->withCount('applications')
            ->where('slug', $slug)
            ->firstOrFail();

        $today = today()->toDateString();

        $jobVacancies = JobVacancy::where('status', 'active')
            ->select([
                'id',
                'title',
                'description',
                'application_deadline',
                'type',
                'status',
                'cgpa',
                'level_id',
                'slug',
                'image',
                'created_at',
            ])
            ->with('jobLevel:id,name,hourly_rate')
            ->withCount('applications')
            ->where('id', '!=', $jobVacancy->id)
            ->orderByRaw('CASE WHEN application_deadline IS NULL OR application_deadline >= ? THEN 0 ELSE 1 END ASC', [$today])
            ->orderBy('id', 'desc')
            ->take(3)
            ->get();

        return view('jobVacancyDetails', [
            'jobVacancy' => $jobVacancy,
            'jobVacancies' => $jobVacancies,
        ]);
    }

    public function preview(string $slug): JsonResponse
    {
        $vacancy = JobVacancy::with('jobLevel:id,name,hourly_rate')
            ->withCount('applications')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'id' => $vacancy->id,
            'title' => $vacancy->title,
            'type' => $vacancy->type,
            'type_badge_class' => $vacancy->typeBadgeClass(),
            'is_open' => $vacancy->isOpen(),
            'deadline' => $vacancy->application_deadline?->format('F j, Y'),
            'days_remaining' => $vacancy->daysRemaining(),
            'cgpa' => $vacancy->type === JobVacancy::TYPE_WORKSTUDY ? $vacancy->cgpa : null,
            'job_level' => $vacancy->jobLevel?->name,
            'hourly_rate' => $vacancy->formattedHourlyRate(),
            'applications_count' => $vacancy->applications_count ?? 0,
            'description' => SafeProfileHtml::sanitize($vacancy->description),
            'requirements' => SafeProfileHtml::sanitize($vacancy->requirements),
            'details_url' => route('jobVacancy', $vacancy->slug),
            'apply_url' => $vacancy->applyUrl(),
        ]);
    }

    public function sitemap(): Response
    {
        $xml = Cache::remember('career.sitemap.v1', 300, function () {
            $vacancies = JobVacancy::where('status', 'active')
                ->whereNotNull('slug')
                ->select(['slug', 'updated_at', 'created_at'])
                ->orderBy('id', 'desc')
                ->get();

            return view('sitemap', [
                'vacancies' => $vacancies,
            ])->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
