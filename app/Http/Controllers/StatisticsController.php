<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class StatisticsController extends Controller
{
    public function __construct(
        private StatisticsService $statisticsService
    ) {}

    /**
     * Display statistics page
     */
    public function index(Request $request): Response
    {
        $period = $request->query('period', '30');
        $startDate = Carbon::now()->subDays((int)$period);
        $endDate = Carbon::now();

        $statistics = $this->statisticsService->getUserStatistics(
            $request->user(),
            $startDate,
            $endDate
        );

        return Inertia::render('Statistics/Index', [
            'statistics' => $statistics,
            'period' => $period,
        ]);
    }
}
