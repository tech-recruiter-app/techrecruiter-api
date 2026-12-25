<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateJobApplication;
use App\Http\Requests\SaveJobApplicationRequest;
use App\Models\JobApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class JobApplicationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        assert($user instanceof \App\Models\User);

        $applications = JobApplication::published()
            ->where('applicant_id', $user->id);

        return $applications
            ->latest()
            ->paginate()
            ->toResourceCollection()
            ->response();
    }

    public function store(SaveJobApplicationRequest $request, CreateJobApplication $action): JsonResponse
    {
        $jobApplication = $action->handle($request->toDto());

        return $jobApplication->toResource()->response()->setStatusCode(201);
    }
}
