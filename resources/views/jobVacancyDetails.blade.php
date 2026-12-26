@extends('layouts.app')

@section('title', $jobVacancy->title . ' | ' . config('app.name'))
@section('meta_description', \Illuminate\Support\Str::limit(trim(strip_tags((string) $jobVacancy->description)), 200))

@push('styles')
    @php
        $employmentType = match ($jobVacancy->type) {
            \App\Models\JobVacancy::TYPE_WORKSTUDY => 'PART_TIME',
            \App\Models\JobVacancy::TYPE_JOB_SIWES => 'INTERN',
            default => 'FULL_TIME',
        };
        $jobPostingSchema = array_filter([
            '@context' => 'https://schema.org/',
            '@type' => 'JobPosting',
            'title' => $jobVacancy->title,
            'description' => trim(strip_tags((string) $jobVacancy->description)),
            'datePosted' => ($jobVacancy->created_at ?? now())->toDateString(),
            'validThrough' => $jobVacancy->application_deadline?->endOfDay()->toIso8601String(),
            'employmentType' => $employmentType,
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => config('career.school_name'),
                'sameAs' => config('career.school_url'),
                'logo' => config('career.logo'),
            ],
            'jobLocation' => [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Oko',
                    'addressRegion' => 'Kwara State',
                    'addressCountry' => 'NG',
                ],
            ],
            'directApply' => true,
        ], static fn ($value) => $value !== null && $value !== '');
    @endphp
    <script type="application/ld+json">{!! json_encode($jobPostingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $isOpen = $jobVacancy->isOpen();
        $daysLeft = $jobVacancy->daysRemaining();
        $fallbackImg = asset('assets/images/about.png');
    @endphp

    <!-- Detail Hero -->
    <section class="cp-detail-hero">
        <div class="container">
            <nav aria-label="Breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('welcome') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('welcome') }}#findJob" class="text-white-50 text-decoration-none">Vacancies</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">{{ \Illuminate\Support\Str::limit($jobVacancy->title, 48) }}</li>
                </ol>
            </nav>

            <div class="row align-items-center gy-4">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-white text-dark px-3 py-2">{{ $jobVacancy->type }}</span>
                        @if($isOpen)
                            <span class="badge bg-success px-3 py-2">Open for Applications</span>
                        @else
                            <span class="badge bg-danger px-3 py-2">Applications Closed</span>
                        @endif
                        @if($jobVacancy->application_deadline)
                            <span class="badge bg-white bg-opacity-10 text-white px-3 py-2">
                                <i class="ri-calendar-event-line align-middle me-1"></i>
                                Deadline: {{ $jobVacancy->application_deadline->format('F j, Y') }}
                            </span>
                        @endif
                    </div>

                    <h1 class="display-6 fw-bold mb-3 lh-sm">{{ $jobVacancy->title }}</h1>
                    <p class="text-white-50 mb-4" style="max-width: 640px;">
                        {{ config('career.school_name') }}
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        @if($isOpen)
                            <a href="{{ $jobVacancy->applyUrl() }}" class="btn btn-primary px-4 fw-semibold" target="_blank" rel="noopener">
                                Apply Now <i class="ri-external-link-line align-middle ms-1"></i>
                            </a>
                        @else
                            <button type="button" class="btn btn-secondary px-4" disabled>Applications Closed</button>
                        @endif
                        <button type="button" class="btn btn-outline-light px-3" onclick="copyVacancyLink('{{ route('jobVacancy', $jobVacancy->slug) }}')">
                            <i class="ri-share-line align-middle me-1"></i> Share Link
                        </button>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block">
                    <div class="rounded-4 overflow-hidden shadow-lg border border-white border-opacity-10" style="aspect-ratio: 16/10; background: rgba(255,255,255,0.06);">
                        <img
                            src="{{ $jobVacancy->flyerUrl() }}"
                            alt="{{ $jobVacancy->title }}"
                            class="w-100 h-100"
                            style="object-fit: cover;"
                            onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Details -->
    <section class="cp-section pb-5" id="details">
        <div class="container">
            @if(!$isOpen)
                <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 mb-4 rounded-3" role="alert">
                    <i class="ri-error-warning-line fs-22 text-warning mt-1"></i>
                    <div>
                        <strong class="d-block">This vacancy is no longer accepting applications.</strong>
                        <span class="small">
                            @if($jobVacancy->isExpired() && $jobVacancy->application_deadline)
                                The application deadline ({{ $jobVacancy->application_deadline->format('F j, Y') }}) has passed.
                            @else
                                This listing has been closed by HR.
                            @endif
                        </span>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="cp-detail-card p-4 p-md-5 mb-4">
                        <h4 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="ri-file-text-line text-primary"></i> Job Description
                        </h4>
                        <div class="cp-rich-text">
                            {!! \App\Support\SafeProfileHtml::sanitize($jobVacancy->description) !!}
                        </div>
                    </div>

                    <div class="cp-detail-card p-4 p-md-5">
                        <h4 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="ri-checkbox-multiple-line text-success"></i> Requirements &amp; Qualifications
                        </h4>
                        <div class="cp-rich-text">
                            {!! \App\Support\SafeProfileHtml::sanitize($jobVacancy->requirements) !!}
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="cp-detail-card p-4 sticky-top" style="top: 88px; z-index: 1;">
                        <h5 class="fw-bold mb-3 pb-3 border-bottom">Vacancy Summary</h5>

                        <ul class="list-unstyled d-grid gap-3 mb-4 small">
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Category</span>
                                <span class="badge {{ $jobVacancy->typeBadgeClass() }}">{{ $jobVacancy->type }}</span>
                            </li>
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status</span>
                                <span class="badge {{ $isOpen ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ $isOpen ? 'Open' : 'Closed' }}
                                </span>
                            </li>
                            @if($jobVacancy->application_deadline)
                                <li class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Deadline</span>
                                    <span class="fw-semibold">{{ $jobVacancy->application_deadline->format('F j, Y') }}</span>
                                </li>
                                @if($isOpen && $daysLeft !== null)
                                    <li class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Time Left</span>
                                        <span class="fw-semibold {{ $daysLeft <= 3 ? 'text-danger' : 'text-success' }}">
                                            {{ $daysLeft === 0 ? 'Closes today' : $daysLeft . ' ' . \Illuminate\Support\Str::plural('day', $daysLeft) }}
                                        </span>
                                    </li>
                                @endif
                            @endif
                            @if($jobVacancy->type === \App\Models\JobVacancy::TYPE_WORKSTUDY && !empty($jobVacancy->cgpa))
                                <li class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Minimum CGPA</span>
                                    <span class="fw-semibold">{{ $jobVacancy->cgpa }}</span>
                                </li>
                            @endif
                            @if($jobVacancy->jobLevel)
                                <li class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Compensation</span>
                                    <span class="fw-semibold text-success">{{ $jobVacancy->jobLevel->name }} ({{ $jobVacancy->formattedHourlyRate() }})</span>
                                </li>
                            @endif
                            <li class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Applicants</span>
                                <span class="fw-semibold">{{ $jobVacancy->applications_count ?? 0 }}</span>
                            </li>
                        </ul>

                        <div class="d-grid gap-2">
                            @if($isOpen)
                                <a href="{{ $jobVacancy->applyUrl() }}" class="btn btn-primary fw-semibold" target="_blank" rel="noopener">
                                    Apply on Portal <i class="ri-external-link-line align-middle ms-1"></i>
                                </a>
                                <p class="text-muted text-center small mb-1">
                                    @if($jobVacancy->type === \App\Models\JobVacancy::TYPE_WORKSTUDY)
                                        Current TAU students apply via the Student Portal.
                                    @else
                                        Complete your Career Portal profile and upload your CV to apply.
                                    @endif
                                </p>
                            @else
                                <button type="button" class="btn btn-secondary" disabled>Applications Closed</button>
                            @endif

                            <button type="button" class="btn btn-light fw-semibold" onclick="copyVacancyLink('{{ route('jobVacancy', $jobVacancy->slug) }}')">
                                <i class="ri-file-copy-line align-middle me-1"></i> Copy Vacancy Link
                            </button>
                            <a href="{{ route('welcome') }}#findJob" class="btn btn-outline-secondary btn-sm">
                                <i class="ri-arrow-left-line align-middle me-1"></i> Back to All Vacancies
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    @if($jobVacancies->isNotEmpty())
        <section class="cp-section bg-white border-top">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
                    <div>
                        <span class="text-uppercase fw-bold text-primary small">Keep Exploring</span>
                        <h3 class="cp-section-title mb-0 mt-1">Other Opportunities</h3>
                    </div>
                    <a href="{{ route('welcome') }}#findJob" class="btn btn-outline-primary btn-sm fw-semibold">
                        View All <i class="ri-arrow-right-line align-middle ms-1"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach($jobVacancies as $singleJobVacancy)
                        @include('partials.vacancy-card', ['vacancy' => $singleJobVacancy])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@section('extra_elements')
    <!-- Mobile Sticky Apply Bar -->
    <div class="cp-mobile-apply-bar d-lg-none">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="text-truncate">
                <div class="fw-bold small text-truncate">{{ $jobVacancy->title }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">
                    {{ $isOpen ? 'Open for applications' : 'Applications closed' }}
                </div>
            </div>
            @if($isOpen)
                <a href="{{ $jobVacancy->applyUrl() }}" class="btn btn-primary btn-sm px-3 fw-semibold flex-shrink-0" target="_blank" rel="noopener">
                    Apply Now
                </a>
            @else
                <button type="button" class="btn btn-secondary btn-sm px-3 flex-shrink-0" disabled>Closed</button>
            @endif
        </div>
    </div>
@endsection
