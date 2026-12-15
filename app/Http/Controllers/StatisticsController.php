<?php

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StatisticsController extends Controller
{
    protected StatisticsService $statisticsService;

    public function __construct(StatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    /**
     * Display statistics page
     */
    public function index(Request $request)
    {
        $stats = $this->statisticsService->getDashboardStats($request->user());

        return Inertia::render('Statistics/Index', [
            'statistics' => $stats,
        ]);
    }

    /**
     * Get statistics as JSON
     */
    public function data(Request $request)
    {
        $stats = $this->statisticsService->getDashboardStats($request->user());

        return response()->json($stats);
    }
}
