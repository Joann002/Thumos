<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JournalEntryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JournalApiController extends Controller
{
    /**
     * Get all journal entries for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $entries = $request->user()
            ->journalEntries()
            ->orderBy('date', 'desc')
            ->paginate(20);

        return response()->json([
            'entries' => JournalEntryResource::collection($entries),
            'pagination' => [
                'current_page' => $entries->currentPage(),
                'last_page' => $entries->lastPage(),
                'per_page' => $entries->perPage(),
                'total' => $entries->total(),
            ],
        ]);
    }

    /**
     * Get a single journal entry
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $entry = $request->user()
            ->journalEntries()
            ->findOrFail($id);

        return response()->json([
            'entry' => new JournalEntryResource($entry),
        ]);
    }
}
