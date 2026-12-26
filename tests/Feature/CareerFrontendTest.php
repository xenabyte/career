<?php

namespace Tests\Feature;

use App\Models\JobLevel;
use App\Models\JobVacancy;
use App\Support\SafeProfileHtml;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CareerFrontendTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_vacancies');
        Schema::dropIfExists('job_levels');

        Schema::create('job_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('hourly_rate')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->date('application_deadline')->nullable();
            $table->string('type')->nullable();
            $table->string('status')->nullable();
            $table->decimal('cgpa', 4, 2)->nullable();
            $table->unsignedBigInteger('level_id')->nullable();
            $table->string('employment_letter')->nullable();
            $table->string('slug')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_vacancy_id');
            $table->unsignedBigInteger('career_id')->nullable();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->string('status')->default('applied');
            $table->string('appointment_letter')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function test_homepage_renders_cleanly_when_no_vacancies_exist(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('No Open Vacancies Right Now');
        $response->assertSee(config('career.portal_url') . '/career/register');
    }

    public function test_homepage_shows_only_open_vacancies_and_supports_search_and_type_filters(): void
    {
        $level = JobLevel::create([
            'name' => 'Level 1',
            'hourly_rate' => 150000,
            'description' => 'Student assistant',
        ]);

        JobVacancy::create([
            'title' => 'Senior Software Engineer',
            'description' => '<p>Build university systems.</p>',
            'requirements' => '<p>PHP and Laravel.</p>',
            'application_deadline' => now()->addDays(10)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'senior-software-engineer',
        ]);

        JobVacancy::create([
            'title' => 'Library Work Study Assistant',
            'description' => '<p>Assist students in the library.</p>',
            'requirements' => '<p>Minimum CGPA 3.5</p>',
            'application_deadline' => now()->addDays(5)->toDateString(),
            'type' => JobVacancy::TYPE_WORKSTUDY,
            'status' => 'active',
            'cgpa' => 3.5,
            'level_id' => $level->id,
            'slug' => 'library-work-study',
        ]);

        JobVacancy::create([
            'title' => 'Expired Lecturer Role',
            'description' => '<p>Expired listing.</p>',
            'requirements' => '<p>PhD</p>',
            'application_deadline' => now()->subDay()->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'expired-lecturer-role',
        ]);

        JobVacancy::create([
            'title' => 'Closed Accountant Role',
            'description' => '<p>Closed listing.</p>',
            'requirements' => '<p>ICAN</p>',
            'application_deadline' => now()->addDays(10)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'closed',
            'slug' => 'closed-accountant-role',
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Senior Software Engineer');
        $response->assertSee('Library Work Study Assistant');
        $response->assertSee('Expired Lecturer Role');
        $response->assertSee('Deadline Passed');
        $response->assertDontSee('Closed Accountant Role');

        $openOnly = $this->get('/?open_only=1');
        $openOnly->assertOk();
        $openOnly->assertSee('Senior Software Engineer');
        $openOnly->assertSee('Library Work Study Assistant');
        $openOnly->assertDontSee('Expired Lecturer Role');
        $openOnly->assertDontSee('Closed Accountant Role');

        $filteredByType = $this->get('/?type=' . urlencode(JobVacancy::TYPE_WORKSTUDY));
        $filteredByType->assertOk();
        $filteredByType->assertSee('Library Work Study Assistant');
        $filteredByType->assertDontSee('Senior Software Engineer');

        $filteredBySearch = $this->get('/?q=Software');
        $filteredBySearch->assertOk();
        $filteredBySearch->assertSee('Senior Software Engineer');
        $filteredBySearch->assertDontSee('Library Work Study Assistant');
    }

    public function test_job_vacancy_details_renders_sanitized_html_and_deep_link(): void
    {
        JobVacancy::create([
            'title' => 'SIWES Network Intern',
            'description' => '<p>Manage campus WiFi.</p><script>alert("xss")</script>',
            'requirements' => '<ul><li>Computer Science student</li></ul>',
            'application_deadline' => now()->addDays(7)->toDateString(),
            'type' => JobVacancy::TYPE_JOB_SIWES,
            'status' => 'active',
            'slug' => 'siwes-network-intern',
        ]);

        $response = $this->get('/jobVacancy/siwes-network-intern');

        $response->assertOk();
        $response->assertSee('SIWES Network Intern');
        $response->assertSee('Manage campus WiFi.');
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee(config('career.portal_url') . '/career/home?vacancy=siwes-network-intern', false);
    }

    public function test_closed_or_expired_vacancy_details_shows_closed_notice(): void
    {
        JobVacancy::create([
            'title' => 'Past Deadline Position',
            'description' => '<p>Old role.</p>',
            'requirements' => '<p>Any.</p>',
            'application_deadline' => now()->subDays(2)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'past-deadline-position',
        ]);

        $response = $this->get('/jobVacancy/past-deadline-position');

        $response->assertOk();
        $response->assertSee('This vacancy is no longer accepting applications.');
        $response->assertSee('Applications Closed');
    }

    public function test_invalid_slug_returns_404(): void
    {
        $response = $this->get('/jobVacancy/non-existent-slug');

        $response->assertNotFound();
    }

    public function test_vacancy_preview_endpoint_returns_sanitized_json(): void
    {
        JobVacancy::create([
            'title' => 'Campus Systems Analyst',
            'description' => '<p>Maintain portal.</p><script>alert(1)</script>',
            'requirements' => '<ul><li>B.Sc Computer Science</li></ul>',
            'application_deadline' => now()->addDays(4)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'campus-systems-analyst',
        ]);

        $response = $this->getJson('/jobVacancy/campus-systems-analyst/preview');

        $response->assertOk()
            ->assertJson([
                'title' => 'Campus Systems Analyst',
                'type' => JobVacancy::TYPE_JOB,
                'is_open' => true,
            ]);

        $this->assertStringNotContainsString('<script>', (string) $response->json('description'));
        $this->assertStringContainsString('?vacancy=campus-systems-analyst', (string) $response->json('apply_url'));
    }

    public function test_sorting_options_render_without_error(): void
    {
        JobVacancy::create([
            'title' => 'Role A',
            'description' => '<p>Desc A</p>',
            'requirements' => '<p>Req A</p>',
            'application_deadline' => now()->addDays(15)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'role-a',
        ]);

        JobVacancy::create([
            'title' => 'Role B',
            'description' => '<p>Desc B</p>',
            'requirements' => '<p>Req B</p>',
            'application_deadline' => now()->addDays(2)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'role-b',
        ]);

        $this->get('/?sort=deadline')->assertOk()->assertSeeInOrder(['Role B', 'Role A']);
        $this->get('/?sort=newest')->assertOk()->assertSee('Role A')->assertSee('Role B');
    }

    public function test_job_details_includes_job_posting_json_ld_and_sitemap_lists_active_vacancies(): void
    {
        JobVacancy::create([
            'title' => 'Lecturer in Computer Science',
            'description' => '<p>Teach undergraduate courses.</p>',
            'requirements' => '<p>PhD in Computer Science.</p>',
            'application_deadline' => now()->addDays(10)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'lecturer-computer-science',
        ]);

        JobVacancy::create([
            'title' => 'Closed Hidden Role',
            'description' => '<p>Closed.</p>',
            'requirements' => '<p>Closed.</p>',
            'application_deadline' => now()->addDays(10)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'closed',
            'slug' => 'closed-hidden-role',
        ]);

        $detailResponse = $this->get('/jobVacancy/lecturer-computer-science');
        $detailResponse->assertOk();
        $detailResponse->assertSee('application/ld+json', false);
        $detailResponse->assertSee('"@type":"JobPosting"', false);

        $sitemapResponse = $this->get('/sitemap.xml');
        $sitemapResponse->assertOk();
        $sitemapResponse->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemapResponse->assertSee('/jobVacancy/lecturer-computer-science', false);
        $sitemapResponse->assertDontSee('/jobVacancy/closed-hidden-role', false);
    }

    public function test_safe_profile_html_strips_dangerous_tags_and_attributes(): void
    {
        $dirty = '<p onclick="evil()">Hello</p><script>steal()</script><style>body{display:none}</style><strong style="color:red">World</strong>';
        $clean = SafeProfileHtml::sanitize($dirty);

        $this->assertSame('<p>Hello</p><strong>World</strong>', $clean);
    }

    public function test_security_headers_and_rate_limiting_and_bot_blocking(): void
    {
        $response = $this->get('/');
        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-RateLimit-Limit', '60');

        $this->withHeader('User-Agent', 'sqlmap/1.7')
            ->get('/')
            ->assertForbidden();
    }

    public function test_search_escapes_sql_like_wildcards(): void
    {
        JobVacancy::create([
            'title' => 'Regular Lecturer',
            'description' => '<p>Teach classes.</p>',
            'requirements' => '<p>MSc</p>',
            'application_deadline' => now()->addDays(5)->toDateString(),
            'type' => JobVacancy::TYPE_JOB,
            'status' => 'active',
            'slug' => 'regular-lecturer',
        ]);

        $response = $this->get('/?q=%25');
        $response->assertOk();
        $response->assertDontSee('Regular Lecturer');
    }
}
