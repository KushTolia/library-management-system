<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request; // 1. Import the Request class
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // 2. Import the Carbon class

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. Fetch Key Statistics (Unchanged) ---
        $stats = [
            'total_books' => Book::count(),
            'total_members' => User::members()->count(),
            // 'borrowed_books' => Borrowing::where('status', 'borrowed')->count(),
            'total_librarians' => User::librarians()->count(),
            'overdue_books' => Borrowing::where('status', 'borrowed')->where('due_date', '<', now())->count(),
        ];

        // --- 2. Fetch Data for the Chart (MODIFIED FOR FILTERING) ---
        // Get the selected month and year from the request, or default to the current month and year.
        $selectedMonth = $request->input('month', now()->month);
        $selectedYear = $request->input('year', now()->year);

        // Fetch the borrowing counts for each day in the selected month and year.
        $borrowingsByDay = Borrowing::whereYear('issue_date', $selectedYear)
            ->whereMonth('issue_date', $selectedMonth)
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get([
                DB::raw('DATE(issue_date) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->pluck('count', 'date');

        // Prepare the data for Chart.js
        $daysInMonth = Carbon::createFromDate($selectedYear, $selectedMonth)->daysInMonth;
        $chartLabels = [];
        $chartData = [];

        // Loop through every day of the selected month to build the chart labels and data points.
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($selectedYear, $selectedMonth, $day);
            $chartLabels[] = $date->format('M j'); // e.g., "Sep 2"
            $chartData[] = $borrowingsByDay[$date->format('Y-m-d')] ?? 0;
        }
        
        $chartJsData = [
            'labels' => $chartLabels,
            'data' => $chartData,
        ];

        // --- 3. Fetch Recent Activity (Unchanged) ---
        $recentActivity = Borrowing::with(['member', 'book'])
            ->latest()
            ->limit(5)
            ->get();

        // Pass the selected filters back to the view so the dropdowns can show the current state.
        return view('admin.dashboard', compact('stats', 'chartJsData', 'recentActivity', 'selectedMonth', 'selectedYear'));
    }
}