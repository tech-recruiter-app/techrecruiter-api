<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\JobApplicationStatus;
use App\Models\JobPosting;
use App\Models\User;
use App\Traits\MocksLinkVerifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Override;
use Tests\TestCase;

final class JobApplicationSubmissionTest extends TestCase
{
    use MocksLinkVerifier, RefreshDatabase;

    /**
     * The data for submitting a job application.
     *
     * @var array<string, mixed>
     */
    private array $jobApplicationData;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->jobApplicationData = [
            'job_posting_id' => JobPosting::published()->pluck('id')->random(),
            'resume_link' => fake()->imageUrl(),
            'cover_letter_link' => fake()->imageUrl(),
            'status' => collect(JobApplicationStatus::cases())->random()->value,
        ];
    }

    public function test_a_verified_jobseeker_can_submit_a_job_application(): void
    {
        // ARRANGE
        $this->mockLinkVerifier();
        $jobseeker = User::jobseekers()->scopes('verified')->get()->random();

        // ACT
        $response = $this->actingAs($jobseeker)->post(route('job-applications.store'), $this->jobApplicationData);

        // ASSERT
        $response->assertCreated();
    }

    public function test_an_unverified_jobseeker_cannot_submit_a_job_application(): void
    {
        // ARRANGE
        $jobseeker = User::jobseekers()->scopes('unverified')->get()->random();

        // ACT
        $response = $this->actingAs($jobseeker)->post(route('job-applications.store'), $this->jobApplicationData);

        // ASSERT
        $response->assertForbidden();
    }

    public function test_a_employer_cannot_submit_a_job_application(): void
    {
        // ARRANGE
        $employer = User::employers()->get()->random();

        // ACT
        $response = $this->actingAs($employer)->post(route('job-applications.store'), $this->jobApplicationData);

        // ASSERT
        $response->assertForbidden();
    }
}
