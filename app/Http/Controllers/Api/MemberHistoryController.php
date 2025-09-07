<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberHistoryController extends Controller
{
    /**
     * Retrieve and return a paginated borrowing history for a specific member.
     */
    public function __invoke(User $user): JsonResponse
    {
        // 1. Validate that the user is a member
        if ($user->role_id !== 3) {
            return response()->json(['message' => 'The specified user is not a member.'], 404);
        }

        // 2. Fetch borrowing records with necessary related data
        $borrowings = $user->borrowings()
            ->with(['book:id,title', 'librarian:id,name'])
            // FIX: Sort by the most recently updated record. This ensures the true
            // chronological history (new requests, approvals, returns) appears first.
            ->latest('updated_at')
            ->paginate(15);

        // 3. Manually format each record for the JSON output
        $formattedData = $borrowings->map(function ($record) {
            return [
                'record_id' => $record->id,
                'status' => $record->status,
                'requested_on' => $record->created_at->toIso8601String(),
                'issue_date' => $record->issue_date?->toIso8601String(),
                'due_date' => $record->due_date?->toIso8601String(),
                'return_date' => $record->return_date?->toIso8601String(),
                'late_fee' => $record->late_fee ? number_format($record->late_fee, 2) : null,
                'librarian_notes' => $record->librarian_notes,
                'book' => [
                    'id' => $record->book->id,
                    'title' => $record->book->title,
                ],
                'processed_by_librarian' => $record->librarian?->name,
            ];
        });

        // 4. Return the final JSON response with pagination links
        return response()->json([
            'data' => $formattedData,
            'pagination' => [
                'total' => $borrowings->total(),
                'per_page' => $borrowings->perPage(),
                'current_page' => $borrowings->currentPage(),
                'last_page' => $borrowings->lastPage(),
                'from' => $borrowings->firstItem(),
                'to' => $borrowings->lastItem(),
                'next_page_url' => $borrowings->nextPageUrl(),
                'prev_page_url' => $borrowings->previousPageUrl(),
            ],
        ]);
    }
}