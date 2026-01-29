<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRestaurantApplicationRequest;
use App\Models\RestaurantApplication;
use Illuminate\Http\JsonResponse;

class RestaurantApplicationController extends Controller
{
    /**
     * Store a newly created restaurant application.
     */
    public function store(StoreRestaurantApplicationRequest $request): JsonResponse
    {
        $application = RestaurantApplication::create($request->validated());

        return response()->json([
            'message' => 'Restaurant application submitted successfully',
            'application' => $application,
        ], 201);
    }
}
