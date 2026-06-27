<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateJobApplication;
use App\Http\Requests\SaveJobApplicationRequest;
use Illuminate\Http\JsonResponse;

final class JobApplicationController extends Controller
{
    public function store(SaveJobApplicationRequest $request, CreateJobApplication $action): JsonResponse
    {
        $jobApplication = $action->handle($request->toDto());

        return $jobApplication->toResource()->response()->setStatusCode(201);
    }
}
