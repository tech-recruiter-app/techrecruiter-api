<?php

declare(strict_types=1);

namespace App\Data;

final readonly class NewJobApplicationData
{
    /**
     * @param  non-empty-string  $jobPostingId
     * @param  non-empty-string  $applicantId
     * @param  non-empty-string  $resumeLink
     * @param  non-empty-string  $status
     * @param  non-empty-string|null  $coverLetterLink
     */
    public function __construct(
        public string $jobPostingId,
        public string $applicantId,
        public string $resumeLink,
        public string $status,
        public ?string $coverLetterLink = null,
    ) {}
}
