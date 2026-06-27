<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\EmployerProfile;
use App\Models\JobApplication;
use App\Models\JobSeekerProfile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

final class JobApplicationPolicy
{
    /**
     * Determine whether the user can view the job application.
     *
     * @param  User<EmployerProfile|JobSeekerProfile>  $user
     */
    public function view(User $user, JobApplication $jobApplication): Response
    {
        if ($jobApplication->applicant->id === $user->id || $jobApplication->jobPosting->employer->id === $user->id) {
            return Response::allow();
        }

        return Response::deny('You cannot view this job application.');
    }

    /**
     * Determine whether the user can create job applications.
     *
     * @param  User<EmployerProfile|JobSeekerProfile>  $user
     */
    public function create(User $user): Response
    {
        return $user->type->isJobseeker() && $user->hasVerifiedEmail() ?
            Response::allow() :
            Response::deny('Only verified job seekers can apply for jobs.');
    }

    /**
     * Determine whether the user can update the job application.
     *
     * @param  User<EmployerProfile|JobSeekerProfile>  $user
     */
    public function update(User $user, JobApplication $jobApplication): Response
    {
        return $jobApplication->applicant->id === $user->id ?
            Response::allow() :
            Response::deny('You cannot update this job application.');
    }

    /**
     * Determine whether the user can delete the job application.
     *
     * @param  User<EmployerProfile|JobSeekerProfile>  $user
     */
    public function delete(User $user, JobApplication $jobApplication): Response
    {
        return $jobApplication->applicant->id === $user->id ?
            Response::allow() :
            Response::deny('You cannot remove this job application.');
    }
}
