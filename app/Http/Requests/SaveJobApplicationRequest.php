<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Data\NewJobApplicationData;
use App\Enums\JobApplicationStatus;
use App\Models\JobApplication;
use App\Models\User;
use App\Rules\Link;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SaveJobApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->isMethod('POST') ?
            Gate::allows('create', JobApplication::class) :
            Gate::allows('update', $this->route('jobApplication'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'job_posting_id' => [Rule::excludeIf($this->isMethod('PATCH')), 'required', 'string', Rule::exists('job_postings', 'id')],
            'resume_link' => [Rule::when($this->isMethod('PATCH'), 'sometimes'), 'required', 'string', new Link],
            'cover_letter_link' => [Rule::when($this->isMethod('PATCH'), 'sometimes'), 'required', 'nullable', 'string', new Link],
            'status' => [Rule::when($this->isMethod('PATCH'), 'sometimes'), 'required', 'string', Rule::enum(JobApplicationStatus::class)],
        ];
    }

    /**
     * Get the validation rules that should be applied after the default validation rules.
     *
     * @return list<callable>
     */
    public function after(): array
    {
        $verifyUserIsJobseeker = function (Validator $validator): void {
            if ($validator->errors()->any()) {
                return;
            }

            if (! $this->user()?->type->isJobSeeker()) {
                $validator->errors()->add('applicant_id', 'Only job seekers can submit job applications.');
            }
        };

        return [$verifyUserIsJobseeker];
    }

    /**
     * Create a job application DTO from the validated request data.
     */
    public function toDto(): NewJobApplicationData
    {
        return new NewJobApplicationData(
            $this->safe()->input('job_posting_id'),
            $this->input('applicant_id'),
            $this->safe()->input('resume_link'),
            $this->safe()->input('status'),
            $this->safe()->input('cover_letter_link'),
        );
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function passedValidation(): void
    {
        $this->merge(['applicant_id' => $this->user()?->id]);
    }
}
