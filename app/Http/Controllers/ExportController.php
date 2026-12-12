<?php

namespace App\Http\Controllers;

use App\Services\ExportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function __construct(
        private ExportService $exportService
    ) {}

    /**
     * Export user data
     */
    public function export(Request $request): JsonResponse
    {
        $data = $this->exportService->exportUserData($request->user());

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="thumos-export.json"');
    }
}
