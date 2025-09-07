<!DOCTYPE html>
<html>
<head>
    <title>Overdue Books Report</title>
    <style>
        /* FIX: Specify a universally compatible Unicode font */
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px;}
        .header h1 { margin: 0; }
        .header p { margin: 5px 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LibraryMS - Currently Overdue Books</h1>
        <p>Report generated on: {{ now()->format('M d, Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Member Name</th>
                <th>Due Date</th>
                <th>Days Overdue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    {{-- Use the nullsafe operator (?->) as a best practice for data integrity --}}
                    <td>{{ $record->book?->title ?? 'Deleted Book' }}</td>
                    <td>{{ $record->member?->name ?? 'Deleted Member' }}</td>
                    <td>{{ $record->due_date->format('M d, Y') }}</td>
                    <td>{{ $record->due_date->startOfDay()->diffInDays(now()->startOfDay()) }}</td>
                </tr>
            @empty
                 <tr>
                    <td colspan="4">No books are currently overdue.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
     <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }}
    </div>
</body>
</html>