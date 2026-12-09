<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatisticsApiController extends Controller
{
    public function __construct(
        private StatisticsService $statisticsService
    ) {}

    /**
     * Get user statistics via API
     */
    public function index(Request $request): JsonResponse
    {
        $period = $request->query('period', '30');
        $startDate = Carbon::now()->subDays((int)$period);
        $endDate = Carbon::now();

        $statistics = $this->statisticsService->getUserStatistics(
            $request->user(),
            $startDate,
            $endDate
        );

        return response()->json($statistics);
    }
}
