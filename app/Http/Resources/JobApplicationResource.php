<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * @mixin \App\Models\JobApplication
 */
final class JobApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'job_posting_id' => $this->job_posting_id,
            'applicant_id' => $this->applicant_id,
            'resume_link' => $this->resume_link,
            'cover_letter_link' => $this->whenNotNull($this->cover_letter_link),
            'status' => $this->status->label(),
            'created_at' => $this->created_at->toAtomString(),
            'updated_at' => $this->whenNotNull($this->updated_at?->toAtomString()),
        ];
    }
}
