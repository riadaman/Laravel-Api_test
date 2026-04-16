<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ServiceService;
use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\Log;
use  App\Modals\Service;
use App\Http\Resources\ServiceResource;

class ServiceController extends Controller
{
    public function index(ServiceService $serviceService)
    {
        try {
            $services = $serviceService->getAllServices();

            return response()->json([

                'message' => 'Services retrieved successfully',
                'status' => 'success',
                'data' => ServiceResource::collection($services),
                'meta' => [
                'current_page' => $services->currentPage(),
                'last_page' => $services->lastPage(),
                'per_page' => $services->perPage(),
                'total' => $services->total(),
            ],
            'links' => [
                'next' => $services->nextPageUrl(),
                'prev' => $services->previousPageUrl(),
            ]
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Service retrieval error: '.$e->getMessage().' in file '.$e->getFile().' on line '.$e->getLine());

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
    public function store(Request $request, ServiceService $serviceService)
    {
        try {
            $service = $serviceService->create($request);

            if ($service) {
                return ResponseHelper::success($service, 'Service created successfully', 'success', 201);
            }

            return ResponseHelper::error('Service creation failed', 'error', 400);
        } catch (\Throwable $e) {
            Log::error('Service creation error: '.$e->getMessage().' in file '.$e->getFile().' on line '.$e->getLine());

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }
}
