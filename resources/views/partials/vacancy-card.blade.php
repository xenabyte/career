@php
    $daysLeft = $vacancy->daysRemaining();
    $isOpen = $vacancy->isOpen();
    $fallbackImg = asset('assets/images/about.png');
@endphp
<div class="col-lg-4 col-md-6">
    <article class="cp-vacancy-card">
        <a href="{{ route('jobVacancy', $vacancy->slug) }}" class="cp-vacancy-media d-block" aria-label="{{ $vacancy->title }}">
            <img
                src="{{ $vacancy->flyerUrl() }}"
                alt="{{ $vacancy->title }}"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
            >
            <div class="cp-vacancy-media-badges">
                <span class="cp-pill-overlay bg-white text-dark">{{ $vacancy->type }}</span>
                @if(!$isOpen)
                    <span class="cp-pill-overlay bg-danger text-white">Deadline Passed</span>
                @elseif($daysLeft === 0)
                    <span class="cp-pill-overlay bg-warning text-dark">Closes Today</span>
                @elseif($daysLeft !== null && $daysLeft > 0 && $daysLeft <= 3)
                    <span class="cp-pill-overlay bg-warning text-dark">{{ $daysLeft }}d left</span>
                @else
                    <span class="cp-pill-overlay bg-success text-white">Open</span>
                @endif
            </div>
        </a>

        <div class="cp-vacancy-body">
            <a href="{{ route('jobVacancy', $vacancy->slug) }}" class="cp-vacancy-title">
                {{ $vacancy->title }}
            </a>

            <div class="cp-meta-chips">
                @if($vacancy->application_deadline)
                    <span class="cp-meta-chip">
                        <i class="ri-calendar-event-line text-primary"></i>
                        {{ $vacancy->application_deadline->format('M j, Y') }}
                    </span>
                @endif
                @if($vacancy->type === \App\Models\JobVacancy::TYPE_WORKSTUDY && !empty($vacancy->cgpa))
                    <span class="cp-meta-chip">
                        <i class="ri-award-line text-warning"></i>
                        Min CGPA {{ $vacancy->cgpa }}
                    </span>
                @endif
                @if($vacancy->formattedHourlyRate())
                    <span class="cp-meta-chip">
                        <i class="ri-money-dollar-circle-line text-success"></i>
                        {{ $vacancy->formattedHourlyRate() }}
                    </span>
                @endif
                @if(isset($vacancy->applications_count))
                    <span class="cp-meta-chip">
                        <i class="ri-group-line text-secondary"></i>
                        {{ $vacancy->applications_count }} {{ \Illuminate\Support\Str::plural('applicant', $vacancy->applications_count) }}
                    </span>
                @endif
            </div>

            <p class="cp-vacancy-excerpt">
                {{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $vacancy->description)), 155) }}
            </p>

            <div class="cp-vacancy-footer">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('jobVacancy', $vacancy->slug) }}" class="btn btn-primary btn-sm px-3 fw-semibold">
                        View Details
                    </a>
                    @if($isOpen)
                        <a href="{{ $vacancy->applyUrl() }}" class="btn btn-outline-success btn-sm px-2 fw-semibold" target="_blank" rel="noopener">
                            Apply
                        </a>
                    @else
                        <button type="button" class="btn btn-light btn-sm px-2 text-muted" disabled>Closed</button>
                    @endif
                </div>

                <button
                    type="button"
                    class="btn btn-light btn-sm"
                    onclick="openVacancyQuickView('{{ route('jobVacancy.preview', $vacancy->slug) }}', @js($vacancy->title))"
                    title="Quick preview"
                    aria-label="Quick preview {{ $vacancy->title }}"
                >
                    <i class="ri-eye-line"></i>
                </button>
            </div>
        </div>
    </article>
</div>
