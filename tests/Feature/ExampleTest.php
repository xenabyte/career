<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        if (!Schema::hasTable('job_levels')) {
            Schema::create('job_levels', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('hourly_rate')->default(0);
                $table->text('description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('job_vacancies')) {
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
        }

        if (!Schema::hasTable('job_applications')) {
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

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
