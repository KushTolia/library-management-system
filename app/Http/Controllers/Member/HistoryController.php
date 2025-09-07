<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;

class HistoryController extends Controller
{
    /**
     * Display the borrowing history by making an authenticated API call.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $currentPage = $request->input('page', 1);
        $apiUrl = url("/api/members/{$userId}/history?page={$currentPage}");

        // --- FIX: Retrieve the token from the session ---
        $token = $request->session()->get('api_token');

        if (!$token) {
            // This can happen if the session expires.
            return redirect()->route('sign-in')->with('error', 'Your session has expired. Please log in again.');
        }

        // --- FIX: Make an AUTHENTICATED request using the token ---
        $response = Http::withToken($token)
            ->acceptJson() // Good practice to specify the expected response type
            ->get($apiUrl);

        if (!$response->successful()) {
            Log::error("API Error fetching member history for user {$userId}: Status {$response->status()} - " . $response->body());
            $borrowings = new LengthAwarePaginator([], 0, 10, $currentPage);
            return view('member.history.index', ['borrowings' => $borrowings])
                   ->with('error', 'Could not retrieve borrowing history at this time. Please try again later.');
        }

        $apiData = $response->json();

        if (is_null($apiData) || !isset($apiData['data']) || !isset($apiData['pagination'])) {
            Log::error("Invalid JSON response from API for user {$userId}: " . $response->body());
            $borrowings = new LengthAwarePaginator([], 0, 10, $currentPage);
            return view('member.history.index', ['borrowings' => $borrowings])
                   ->with('error', 'Received an invalid or empty response from the server.');
        }

        $borrowings = new LengthAwarePaginator(
            $apiData['data'],
            $apiData['pagination']['total'],
            $apiData['pagination']['per_page'],
            $apiData['pagination']['current_page'],
            ['path' => $request->url()]
        );

        return view('member.history.index', compact('borrowings'));
    }
}