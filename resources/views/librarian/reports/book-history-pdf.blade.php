<!DOCTYPE html>
<html>
<head>
    <title>Book Borrowing History</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px;}
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LibraryMS - Book Borrowing History</h1>
        <p><strong>Book Title:</strong> {{ $book->title }}</p>
        @if($searchTerm)
            <p><small>(Filtered by member name: "{{ $searchTerm }}")</small></p>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Member Name</th>
                <th>Status</th>
                <th>Issue Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->member->name }}</td>
                    <td>{{ ucfirst($record->status) }}</td>
                    <td>{{ $record->issue_date ? $record->issue_date->format('M d, Y') : 'N/A' }}</td>
                    <td>{{ $record->due_date ? $record->due_date->format('M d, Y') : 'N/A' }}</td>
                    <td>{{ $record->return_date ? $record->return_date->format('M d, Y') : 'N/A' }}</td>
                </tr>
            @empty
                 <tr>
                    <td colspan="5">No borrowing records found for this book.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
     <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }}
    </div>
</body>
</html>
