<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\NewJobApplicationData;
use App\Enums\JobApplicationStatus;
use App\Models\JobApplication;
use App\Values\Link;

final class CreateJobApplication
{
    /**
     * Execute the action.
     */
    public function handle(NewJobApplicationData $jobApplicationData): JobApplication
    {
        // Create the job application.
        $jobApplication = new JobApplication([
            'resume_link' => new Link($jobApplicationData->resumeLink),
            'cover_letter_link' => isset($jobApplicationData->coverLetterLink) ? new Link($jobApplicationData->coverLetterLink) : null,
        ]);
        $jobApplication->status = JobApplicationStatus::from($jobApplicationData->status);
        $jobApplication->applicant()->associate($jobApplicationData->applicantId);
        $jobApplication->jobPosting()->associate($jobApplicationData->jobPostingId);

        // Persist the job application.
        $jobApplication->saveOrFail();

        return $jobApplication;
    }
}
