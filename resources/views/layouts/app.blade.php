<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Careers | ' . config('app.name'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', config('career.description'))" />
    <meta name="theme-color" content="#0b1f4b" />

    <meta property="og:title" content="@yield('title', 'Careers | ' . config('app.name'))" />
    <meta property="og:description" content="@yield('meta_description', config('career.description'))" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />

    <link rel="shortcut icon" href="{{ asset('favicon.png') }}">

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Core Styles (Lean: Bootstrap + Icons + Dedicated Career Portal CSS) -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/career-portal.css') }}" rel="stylesheet" type="text/css" />

    @stack('styles')
</head>

<body>
    @php
        $logoUrl = config('career.logo');
        $resolvedLogo = (str_starts_with($logoUrl, 'http://') || str_starts_with($logoUrl, 'https://'))
            ? $logoUrl
            : asset($logoUrl);
        $portalUrl = config('career.portal_url');
        $schoolUrl = config('career.school_url');
        $isHome = request()->routeIs('welcome');
    @endphp

    <a href="#main-content" class="skip-link">Skip to main content</a>

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top cp-navbar" id="cpNavbar" aria-label="Primary navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 py-0" href="{{ route('welcome') }}">
                    <img src="{{ $resolvedLogo }}" alt="{{ config('app.name') }}" height="40" width="40" style="object-fit: contain;">
                    <span class="d-none d-sm-flex flex-column">
                        <span class="cp-brand-text">TAU Careers</span>
                        <span class="cp-brand-sub">HR Recruitment Portal</span>
                    </span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMain">
                    <ul class="navbar-nav mx-auto gap-lg-1 my-3 my-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ $isHome ? 'active' : '' }}" href="{{ $isHome ? '#hero' : route('welcome') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $isHome ? '#findJob' : route('welcome') . '#findJob' }}">Vacancies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $isHome ? '#process' : route('welcome') . '#process' }}">How to Apply</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_WORKSTUDY]) }}#findJob">Work Study</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ $portalUrl }}/career/login" class="btn btn-outline-light btn-sm px-3" target="_blank" rel="noopener">
                            Sign In
                        </a>
                        <a href="{{ $portalUrl }}/career/register" class="btn btn-primary btn-sm px-3 fw-semibold" target="_blank" rel="noopener">
                            Create Profile
                        </a>
                        <a href="{{ $portalUrl }}/student/vacancies" class="btn btn-success btn-sm px-3 fw-semibold" target="_blank" rel="noopener">
                            Student Work Study
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="cp-footer">
        <div class="container">
            <div class="row gy-4 pb-4 border-bottom border-white border-opacity-10">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ $resolvedLogo }}" alt="{{ config('app.name') }}" height="48" loading="lazy">
                        <div>
                            <h6 class="text-white fw-bold mb-0">{{ config('app.name') }}</h6>
                            <small class="text-white-50">{{ config('career.school_name') }}</small>
                        </div>
                    </div>
                    <p class="small mb-0" style="max-width: 420px;">
                        {{ config('career.description') }}
                    </p>
                </div>

                <div class="col-6 col-lg-2 offset-lg-1">
                    <h6 class="text-white fw-semibold mb-3">Opportunities</h6>
                    <ul class="list-unstyled d-grid gap-2 small mb-0">
                        <li><a href="{{ route('welcome') }}#findJob">All Vacancies</a></li>
                        <li><a href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_JOB]) }}#findJob">Staff / Full-Time</a></li>
                        <li><a href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_WORKSTUDY]) }}#findJob">Work Study</a></li>
                        <li><a href="{{ route('welcome', ['type' => \App\Models\JobVacancy::TYPE_JOB_SIWES]) }}#findJob">SIWES</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-semibold mb-3">Applicant Portals</h6>
                    <ul class="list-unstyled d-grid gap-2 small mb-0">
                        <li><a href="{{ $portalUrl }}/career/register" target="_blank" rel="noopener">Job Seeker Register</a></li>
                        <li><a href="{{ $portalUrl }}/career/login" target="_blank" rel="noopener">Job Seeker Login</a></li>
                        <li><a href="{{ $portalUrl }}/student/vacancies" target="_blank" rel="noopener">Student Work Study</a></li>
                    </ul>
                </div>

                <div class="col-lg-2">
                    <h6 class="text-white fw-semibold mb-3">University</h6>
                    <ul class="list-unstyled d-grid gap-2 small mb-0">
                        <li><a href="{{ $schoolUrl }}" target="_blank" rel="noopener">University Website</a></li>
                        <li><a href="{{ $portalUrl }}" target="_blank" rel="noopener">University Portal</a></li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-4 small">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                <span class="text-white-50">Powered by TAU HR &amp; ICT Directorate</span>
            </div>
        </div>
    </footer>

    <!-- Single Reusable Quick-View Modal (Loaded On-Demand) -->
    <div class="modal fade" id="vacancyQuickViewModal" tabindex="-1" aria-labelledby="qvTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-bottom px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold mb-1" id="qvTitle">Loading vacancy...</h5>
                        <div class="d-flex flex-wrap gap-2" id="qvBadges"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4" id="qvBody" aria-live="polite"></div>
                <div class="modal-footer border-top px-4 py-3 d-flex justify-content-between flex-wrap gap-2">
                    <button type="button" class="btn btn-light btn-sm" id="qvCopyBtn">
                        <i class="ri-file-copy-line align-middle me-1"></i> Copy Link
                    </button>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary btn-sm" id="qvDetailsBtn">Full Details</a>
                        <a href="#" class="btn btn-primary btn-sm fw-semibold" id="qvApplyBtn" target="_blank" rel="noopener">
                            Apply Now <i class="ri-external-link-line align-middle ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button type="button" class="cp-back-to-top" id="cpBackToTop" aria-label="Scroll to top">
        <i class="ri-arrow-up-line fs-18"></i>
    </button>

    <div class="cp-toast" id="cpToast" role="status" aria-live="polite"></div>

    @yield('extra_elements')

    <!-- Lean Deferred JS -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script>
        (function () {
            var previewCache = new Map();
            var toastTimer = null;

            window.showCareerToast = function (message) {
                var toast = document.getElementById('cpToast');
                if (!toast) return;
                toast.textContent = message;
                toast.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toast.classList.remove('is-visible');
                }, 2400);
            };

            window.copyVacancyLink = function (url) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(function () {
                        window.showCareerToast('Vacancy link copied to clipboard');
                    });
                }
            };

            function renderQuickView(data) {
                var titleEl = document.getElementById('qvTitle');
                var badgesEl = document.getElementById('qvBadges');
                var bodyEl = document.getElementById('qvBody');
                var detailsBtn = document.getElementById('qvDetailsBtn');
                var applyBtn = document.getElementById('qvApplyBtn');
                var copyBtn = document.getElementById('qvCopyBtn');

                titleEl.textContent = data.title || 'Job Vacancy';

                var badgesHtml = '<span class="badge ' + (data.type_badge_class || 'bg-info-subtle text-info') + '">' + data.type + '</span>';
                badgesHtml += data.is_open
                    ? '<span class="badge bg-success-subtle text-success">Open</span>'
                    : '<span class="badge bg-danger-subtle text-danger">Deadline Passed</span>';
                if (data.deadline) {
                    badgesHtml += '<span class="badge bg-light text-muted">Deadline: ' + data.deadline + '</span>';
                }
                if (data.cgpa) {
                    badgesHtml += '<span class="badge bg-warning-subtle text-warning">Min CGPA: ' + data.cgpa + '</span>';
                }
                if (data.hourly_rate) {
                    badgesHtml += '<span class="badge bg-primary-subtle text-primary">' + (data.job_level ? data.job_level + ' · ' : '') + data.hourly_rate + '</span>';
                }
                badgesEl.innerHTML = badgesHtml;

                bodyEl.innerHTML =
                    '<div class="mb-4">' +
                        '<h6 class="text-uppercase text-muted fw-bold small mb-2">Job Description</h6>' +
                        '<div class="cp-rich-text">' + (data.description || '<p class="text-muted">No description provided.</p>') + '</div>' +
                    '</div>' +
                    '<div>' +
                        '<h6 class="text-uppercase text-muted fw-bold small mb-2">Requirements</h6>' +
                        '<div class="cp-rich-text">' + (data.requirements || '<p class="text-muted">No requirements listed.</p>') + '</div>' +
                    '</div>';

                detailsBtn.href = data.details_url;
                copyBtn.onclick = function () {
                    window.copyVacancyLink(data.details_url);
                };

                if (data.is_open) {
                    applyBtn.href = data.apply_url;
                    applyBtn.classList.remove('disabled', 'btn-secondary');
                    applyBtn.classList.add('btn-primary');
                    applyBtn.innerHTML = 'Apply Now <i class="ri-external-link-line align-middle ms-1"></i>';
                    applyBtn.removeAttribute('aria-disabled');
                } else {
                    applyBtn.removeAttribute('href');
                    applyBtn.classList.remove('btn-primary');
                    applyBtn.classList.add('btn-secondary', 'disabled');
                    applyBtn.textContent = 'Applications Closed';
                    applyBtn.setAttribute('aria-disabled', 'true');
                }
            }

            window.openVacancyQuickView = function (previewUrl, fallbackTitle) {
                var modalEl = document.getElementById('vacancyQuickViewModal');
                if (!modalEl || typeof bootstrap === 'undefined') return;

                var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                document.getElementById('qvTitle').textContent = fallbackTitle || 'Loading vacancy...';
                document.getElementById('qvBadges').innerHTML = '';
                document.getElementById('qvBody').innerHTML =
                    '<div class="cp-skeleton mb-3" style="height: 18px; width: 45%;"></div>' +
                    '<div class="cp-skeleton mb-2" style="height: 14px; width: 100%;"></div>' +
                    '<div class="cp-skeleton mb-2" style="height: 14px; width: 92%;"></div>' +
                    '<div class="cp-skeleton mb-4" style="height: 14px; width: 78%;"></div>' +
                    '<div class="cp-skeleton mb-2" style="height: 18px; width: 35%;"></div>' +
                    '<div class="cp-skeleton mb-2" style="height: 14px; width: 88%;"></div>';
                modal.show();

                if (previewCache.has(previewUrl)) {
                    renderQuickView(previewCache.get(previewUrl));
                    return;
                }

                fetch(previewUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (res) {
                        if (!res.ok) throw new Error('Failed');
                        return res.json();
                    })
                    .then(function (data) {
                        previewCache.set(previewUrl, data);
                        renderQuickView(data);
                    })
                    .catch(function () {
                        document.getElementById('qvBody').innerHTML =
                            '<p class="text-danger mb-0">Unable to load vacancy preview right now. Please open Full Details.</p>';
                    });
            };

            document.addEventListener('DOMContentLoaded', function () {
                var navbar = document.getElementById('cpNavbar');
                var backBtn = document.getElementById('cpBackToTop');

                function onScroll() {
                    var y = window.scrollY || document.documentElement.scrollTop;
                    if (navbar) navbar.classList.toggle('is-scrolled', y > 24);
                    if (backBtn) backBtn.classList.toggle('is-visible', y > 360);
                }

                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                if (backBtn) {
                    backBtn.addEventListener('click', function () {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
