<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Generate and export a report based on user selection.
     */
    public function generate(Request $request)
    {
        // --- 1. Validate the incoming request ---
        $request->validate([
            'report_type' => 'required|in:most_borrowed,member_history,overdue,book_history,reservation_list',
            'export_format' => 'required|in:pdf,csv',
            'start_date' => 'required_if:report_type,most_borrowed|date|nullable',
            'end_date' => 'required_if:report_type,most_borrowed|date|after_or_equal:start_date|nullable',
            'member_id' => 'required_if:report_type,member_history|exists:users,id|nullable',
            'book_id' => 'required_if:report_type,book_history|exists:books,id|nullable',
        ]);

        $reportType = $request->input('report_type');
        $exportFormat = $request->input('export_format');
        $data = [];
        $viewName = '';
        $filename = 'report_' . date('Y-m-d');

        // --- 2. Fetch data based on the selected report type ---
        switch ($reportType) {
            case 'most_borrowed':
                $startDate = $request->input('start_date');
                $endDate = $request->input('end_date');
                $data = [
                    'records' => $this->getMostBorrowedBooks($startDate, $endDate),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                ];
                $viewName = 'librarian.reports.most-borrowed-pdf';
                $filename = "most_borrowed_{$startDate}_to_{$endDate}";
                break;

            case 'member_history':
                $member = User::findOrFail($request->input('member_id'));
                $searchTerm = $request->input('search');
                $borrowingsQuery = $member->borrowings()->whereHas('book')->with('book')->latest('issue_date');
                if ($searchTerm) {
                    $borrowingsQuery->whereHas('book', function ($query) use ($searchTerm) {
                        $query->where('title', 'like', "%{$searchTerm}%");
                    });
                }
                $data = [
                    'member' => $member,
                    'records' => $borrowingsQuery->get(),
                    'searchTerm' => $searchTerm,
                ];
                $viewName = 'librarian.reports.member-history-pdf';
                $filename = "history_member_{$member->id}";
                break;

            case 'overdue':
                $searchTerm = $request->input('search');
                $data = [
                    'records' => $this->getOverdueBooks($searchTerm),
                    'searchTerm' => $searchTerm,
                ];
                $viewName = 'librarian.reports.overdue-pdf';
                $filename = 'overdue_books_report';
                break;

            case 'book_history':
                $book = Book::findOrFail($request->input('book_id'));
                $searchTerm = $request->input('search');
                $borrowingsQuery = $book->borrowings()->whereHas('member')->with('member')->latest('created_at');
                if ($searchTerm) {
                    $borrowingsQuery->whereHas('member', function ($query) use ($searchTerm) {
                        $query->where('name', 'like', "%{$searchTerm}%");
                    });
                }
                $data = [
                    'book' => $book,
                    'records' => $borrowingsQuery->get(),
                    'searchTerm' => $searchTerm,
                ];
                $viewName = 'librarian.reports.book-history-pdf';
                $filename = "history_book_{$book->id}";
                break;
            
            case 'reservation_list':
                $searchTerm = $request->input('search');
                $data = [
                    'records' => $this->getReservationList($searchTerm),
                    'searchTerm' => $searchTerm,
                ];
                $viewName = 'librarian.reports.reservation-list-pdf';
                $filename = 'reservation_list_report';
                break;
        }

        // --- 3. Export the data in the chosen format ---
        if ($exportFormat === 'pdf') {
            $pdf = Pdf::loadView($viewName, $data);
            return $pdf->download($filename . '.pdf');
        }
        if ($exportFormat === 'csv') {
            return $this->exportCsv($data['records'], $reportType, $filename);
        }
    }

    // --- Private Helper Methods for Data Retrieval ---

    private function getMostBorrowedBooks($startDate, $endDate)
    {
        return DB::table('borrowings')
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->select('books.title', DB::raw('COUNT(borrowings.book_id) as borrow_count'))
            ->whereNotNull('borrowings.issue_date')
            ->whereBetween('borrowings.issue_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('books.title')
            ->orderByDesc('borrow_count')
            ->limit(50)
            ->get();
    }

    private function getOverdueBooks($searchTerm = null)
    {
        $query = Borrowing::with(['book', 'member'])
            ->whereHas('book')->whereHas('member') // Ensure records are valid
            ->where('status', 'borrowed')
            ->where('due_date', '<', now());

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('member', fn($subQ) => $subQ->where('name', 'like', "%{$searchTerm}%"))
                  ->orWhereHas('book', fn($subQ) => $subQ->where('title', 'like', "%{$searchTerm}%"));
            });
        }
        return $query->orderBy('due_date')->get();
    }

    private function getReservationList($searchTerm = null)
    {
        $query = Borrowing::with(['member', 'book'])
            ->where('status', 'reserved')
            ->orderBy('book_id')
            ->orderBy('created_at');

        if ($searchTerm) {
            $query->whereHas('book', function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%");
            });
        }
        return $query->get();
    }

    // --- Private Helper for CSV Export ---

    private function exportCsv($records, $reportType, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        $callback = function () use ($records, $reportType) {
            $file = fopen('php://output', 'w');
            $csvHeaders = [];

            // Define headers for each report type
            if ($reportType === 'most_borrowed') $csvHeaders = ['Book Title', 'Times Borrowed'];
            if ($reportType === 'member_history') $csvHeaders = ['Book Title', 'Status', 'Issue Date', 'Due Date', 'Return Date'];
            if ($reportType === 'overdue') $csvHeaders = ['Book Title', 'Member Name', 'Due Date', 'Days Overdue'];
            if ($reportType === 'book_history') $csvHeaders = ['Member Name', 'Status', 'Issue Date', 'Due Date', 'Return Date'];
            if ($reportType === 'reservation_list') $csvHeaders = ['Book Title', 'Member Name', 'Reserved On', 'Position in Queue'];
            fputcsv($file, $csvHeaders);
            
            $currentBookId = null;
            $queuePosition = 1;

            // Add data rows for each report type
            foreach ($records as $record) {
                $row = [];
                if ($reportType === 'most_borrowed') {
                    $row = [$record->title, $record->borrow_count];
                }
                if ($reportType === 'member_history') {
                    $row = [$record->book?->title ?? 'N/A', $record->status, $record->issue_date?->format('Y-m-d'), $record->due_date?->format('Y-m-d'), $record->return_date?->format('Y-m-d')];
                }
                if ($reportType === 'overdue') {
                    $daysOverdue = $record->due_date->startOfDay()->diffInDays(now()->startOfDay());
                    $row = [$record->book?->title ?? 'N/A', $record->member?->name ?? 'N/A', $record->due_date->format('Y-m-d'), $daysOverdue];
                }
                if ($reportType === 'book_history') {
                    $row = [$record->member?->name ?? 'N/A', $record->status, $record->issue_date?->format('Y-m-d'), $record->due_date?->format('Y-m-d'), $record->return_date?->format('Y-m-d')];
                }
                if ($reportType === 'reservation_list') {
                    if ($record->book_id !== $currentBookId) {
                        $queuePosition = 1;
                        $currentBookId = $record->book_id;
                    }
                    $row = [$record->book?->title ?? 'N/A', $record->member?->name ?? 'N/A', $record->created_at->format('Y-m-d'), '#' . $queuePosition++];
                }
                fputcsv($file, $row);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}