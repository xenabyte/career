@extends('layouts.app')

@section('title', 'Careers | ' . config('app.name'))
@section('meta_description', config('career.description'))

@section('content')
    @php
        $portalUrl = config('career.portal_url');
    @endphp

    <!-- Hero -->
    <section class="cp-hero" id="hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10 col-xl-9">
                    <span class="cp-hero-badge mb-3">
                        <i class="ri-sparkling-2-line text-info"></i>
                        @if($stats['open'] > 0)
                            {{ $stats['open'] }} Open {{ \Illuminate\Support\Str::plural('Opportunity', $stats['open']) }} Accepting Applications
                        @else
                            {{ $stats['total'] }} Posted {{ \Illuminate\Support\Str::plural('Opportunity', $stats['total']) }} at {{ config('career.school_name') }}
                        @endif
                    </span>

                    <h1 class="display-5 cp-hero-title mb-3">
                        Build Your Career at Thomas Adewumi University
                    </h1>
                    <p class="lead text-white-50 mx-auto mb-4" style="max-width: 680px;">
                        Explore academic, administrative, work-study, and SIWES opportunities connected directly to our official HR recruitment portal.
                    </p>

                    <!-- Unified Search Bar -->
                    <form action="{{ route('welcome') }}#findJob" method="GET" class="cp-search-bar text-start mx-auto mb-4" style="max-width: 820px;">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-5">
                                <div class="d-flex align-items-center ps-3">
                                    <i class="ri-search-2-line text-muted fs-18"></i>
                                    <input
                                        type="search"
                                        name="q"
                                        value="{{ $search }}"
                                        class="form-control"
                                        placeholder="Search role, department, or keyword..."
                                        aria-label="Search vacancies"
                                    >
                                </div>
                            </div>
                            <div class="col-md-4 cp-search-divider">
                                <select class="form-select" name="type" aria-label="Filter by opportunity type">
                                    <option value="">All Categories</option>
                                    @foreach($vacancyTypes as $value => $label)
                                        <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 p-1">
                                <button class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius: 11px;" type="submit">
                                    Search Roles
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Quick Interactive Metric Pills -->
                    <div class="row g-2 g-md-3 justify-content-center mx-auto" style="max-width: 820px;">
                        <div class="col-6 col-md-3">
                            <a href="{{ route('welcome') }}#findJob" class="cp-stat-pill">
                                <i class="ri-briefcase-4-line fs-22 text-info"></i>
                                <div class="text-start">
                                    <div class="cp-stat-value">{{ $stats['total'] }}</div>
                                    <div class="cp-stat-label">Posted Roles</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('welcome', ['open_only' => 1]) }}#findJob" class="cp-stat-pill">
                                <i class="ri-checkbox-circle-line fs-22 text-success"></i>
                                <div class="text-start">
                                    <div class="cp-stat-value">{{ $stats['open'] }}</div>
                                    <div class="cp-stat-label">Open Now</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_JOB]) }}#findJob" class="cp-stat-pill">
                                <i class="ri-building-2-line fs-22 text-warning"></i>
                                <div class="text-start">
                                    <div class="cp-stat-value">{{ $stats['jobs'] }}</div>
                                    <div class="cp-stat-label">Staff Jobs</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_WORKSTUDY]) }}#findJob" class="cp-stat-pill">
                                <i class="ri-graduation-cap-line fs-22 text-info"></i>
                                <div class="text-start">
                                    <div class="cp-stat-value">{{ $stats['work_study'] }}</div>
                                    <div class="cp-stat-label">Work Study</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vacancies Grid -->
    <section class="cp-section" id="findJob">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="text-uppercase fw-bold text-primary small">Explore Openings</span>
                    <h2 class="cp-section-title mb-1 mt-1">Career Opportunities</h2>
                    <p class="text-muted mb-0">Open positions appear first. Click any card for full details or quick preview.</p>
                </div>

                <!-- Sort Selector -->
                <form action="{{ route('welcome') }}#findJob" method="GET" class="d-flex align-items-center gap-2">
                    @if($search !== '')
                        <input type="hidden" name="q" value="{{ $search }}">
                    @endif
                    @if($selectedType !== '')
                        <input type="hidden" name="type" value="{{ $selectedType }}">
                    @endif
                    @if($onlyOpen)
                        <input type="hidden" name="open_only" value="1">
                    @endif
                    <label for="sortVacancies" class="small text-muted fw-semibold text-nowrap mb-0">Sort by:</label>
                    <select id="sortVacancies" name="sort" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="recommended" @selected($sort === 'recommended')>Open First</option>
                        <option value="deadline" @selected($sort === 'deadline')>Closing Soon</option>
                        <option value="newest" @selected($sort === 'newest')>Newest Posted</option>
                    </select>
                </form>
            </div>

            <!-- Filter Bar -->
            <div class="cp-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('welcome', array_filter(['q' => $search, 'sort' => $sort !== 'recommended' ? $sort : null])) }}#findJob"
                       class="cp-filter-pill {{ ($selectedType === '' && !$onlyOpen) ? 'is-active' : '' }}">
                        All Posted <span class="opacity-75">({{ $stats['total'] }})</span>
                    </a>
                    <a href="{{ route('welcome', array_filter(['q' => $search, 'type' => $selectedType, 'open_only' => $onlyOpen ? null : 1, 'sort' => $sort !== 'recommended' ? $sort : null])) }}#findJob"
                       class="cp-filter-pill {{ $onlyOpen ? 'is-active' : '' }}">
                        <i class="ri-checkbox-circle-line"></i> Open Only <span class="opacity-75">({{ $stats['open'] }})</span>
                    </a>
                    <a href="{{ route('welcome', array_filter(['q' => $search, 'type' => \App\Models\JobVacancy::TYPE_JOB, 'open_only' => $onlyOpen ? 1 : null, 'sort' => $sort !== 'recommended' ? $sort : null])) }}#findJob"
                       class="cp-filter-pill {{ $selectedType === \App\Models\JobVacancy::TYPE_JOB ? 'is-active' : '' }}">
                        Staff / Full-Time <span class="opacity-75">({{ $stats['jobs'] }})</span>
                    </a>
                    <a href="{{ route('welcome', array_filter(['q' => $search, 'type' => \App\Models\JobVacancy::TYPE_WORKSTUDY, 'open_only' => $onlyOpen ? 1 : null, 'sort' => $sort !== 'recommended' ? $sort : null])) }}#findJob"
                       class="cp-filter-pill {{ $selectedType === \App\Models\JobVacancy::TYPE_WORKSTUDY ? 'is-active' : '' }}">
                        Work Study <span class="opacity-75">({{ $stats['work_study'] }})</span>
                    </a>
                    <a href="{{ route('welcome', array_filter(['q' => $search, 'type' => \App\Models\JobVacancy::TYPE_JOB_SIWES, 'open_only' => $onlyOpen ? 1 : null, 'sort' => $sort !== 'recommended' ? $sort : null])) }}#findJob"
                       class="cp-filter-pill {{ $selectedType === \App\Models\JobVacancy::TYPE_JOB_SIWES ? 'is-active' : '' }}">
                        SIWES <span class="opacity-75">({{ $stats['siwes'] }})</span>
                    </a>
                </div>

                @if($search !== '' || $selectedType !== '' || $onlyOpen)
                    <a href="{{ route('welcome') }}#findJob" class="btn btn-light btn-sm fw-semibold">
                        <i class="ri-close-line align-middle"></i> Reset
                    </a>
                @endif
            </div>

            @if($search !== '' || $selectedType !== '' || $onlyOpen)
                <p class="small text-muted mb-3">
                    Showing <strong>{{ $jobVacancies->total() }}</strong> {{ \Illuminate\Support\Str::plural('result', $jobVacancies->total()) }}
                    @if($onlyOpen) <strong>(Open Only)</strong> @endif
                    @if($search !== '') for <strong>"{{ $search }}"</strong> @endif
                    @if($selectedType !== '') in <strong>{{ $selectedType }}</strong> @endif
                </p>
            @endif

            @if($jobVacancies->count() > 0)
                <div class="row g-4">
                    @foreach($jobVacancies as $jobVacancy)
                        @include('partials.vacancy-card', ['vacancy' => $jobVacancy])
                    @endforeach
                </div>

                @if($jobVacancies->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $jobVacancies->fragment('findJob')->links() }}
                    </div>
                @endif
            @else
                <div class="cp-detail-card text-center py-5 px-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background: var(--cp-primary-soft); color: var(--cp-primary);">
                        <i class="ri-briefcase-4-line fs-28"></i>
                    </div>
                    <h4 class="fw-bold mb-2">
                        {{ ($search !== '' || $selectedType !== '' || $onlyOpen) ? 'No Matching Vacancies Found' : 'No Open Vacancies Right Now' }}
                    </h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 480px;">
                        @if($search !== '' || $selectedType !== '' || $onlyOpen)
                            Try clearing your search or filter selection to browse all posted opportunities.
                        @else
                            There are currently no posted vacancies. Create a free candidate profile so you are ready when new roles open.
                        @endif
                    </p>
                    @if($search !== '' || $selectedType !== '' || $onlyOpen)
                        <a href="{{ route('welcome') }}#findJob" class="btn btn-primary px-4 fw-semibold">Show All Posted Vacancies</a>
                    @else
                        <a href="{{ $portalUrl }}/career/register" class="btn btn-primary px-4 fw-semibold" target="_blank" rel="noopener">Create Candidate Profile</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- How to Apply -->
    <section class="cp-section bg-white border-top border-bottom" id="process">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 660px;">
                <span class="text-uppercase fw-bold text-primary small">Simple Recruitment Flow</span>
                <h2 class="cp-section-title mt-1 mb-2">How to Apply</h2>
                <p class="text-muted mb-0">Whether you are applying as external staff, a SIWES intern, or a TAU work-study student, your application is tracked end-to-end on the university portal.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="cp-step-card">
                        <div class="cp-step-num">01</div>
                        <h6 class="fw-bold mb-2">Access Your Portal</h6>
                        <p class="text-muted small mb-0">Job &amp; SIWES applicants register on the Career Portal. TAU students sign in directly on the Student Portal.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="cp-step-card">
                        <div class="cp-step-num">02</div>
                        <h6 class="fw-bold mb-2">Complete Your Profile</h6>
                        <p class="text-muted small mb-0">Fill in biodata, education, professional history, publications, and upload your CV (or meet the CGPA threshold for Work Study).</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="cp-step-card">
                        <div class="cp-step-num">03</div>
                        <h6 class="fw-bold mb-2">Apply in One Click</h6>
                        <p class="text-muted small mb-0">Click Apply on any open vacancy here to jump straight to that role inside the portal and submit your application.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="cp-step-card">
                        <div class="cp-step-num">04</div>
                        <h6 class="fw-bold mb-2">Track Updates</h6>
                        <p class="text-muted small mb-0">Receive email updates for interviews, offers, and appointment letters directly from the HR recruitment team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="cp-section">
        <div class="container">
            <div class="cp-cta-banner">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-7">
                        <h3 class="fw-bold mb-2">Ready to Join {{ config('career.school_name') }}?</h3>
                        <p class="text-white-50 mb-0">Create your candidate profile on the official recruitment portal or sign in to the student work-study hub.</p>
                    </div>
                    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ $portalUrl }}/career/register" class="btn btn-light text-dark fw-semibold px-4" target="_blank" rel="noopener">
                            Create Candidate Account
                        </a>
                        <a href="{{ $portalUrl }}/student/vacancies" class="btn btn-outline-light fw-semibold px-4" target="_blank" rel="noopener">
                            Work Study Portal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
