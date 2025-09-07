<!DOCTYPE html>
<html>
<head>
    <title>Book Reservation List Report</title>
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
        <h1>LibraryMS - Book Reservation List</h1>
        @if($searchTerm)
            <p><small>(Filtered by book title: "{{ $searchTerm }}")</small></p>
        @else
            <p>Report generated on: {{ now()->format('M d, Y') }}</p>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Member Name</th>
                <th>Reserved On</th>
                <th>Position in Queue</th>
            </tr>
        </thead>
        <tbody>
            @php
                $currentBookId = null;
                $queuePosition = 1;
            @endphp
            @forelse($records as $record)
                @php
                    if ($record->book_id !== $currentBookId) {
                        $queuePosition = 1;
                        $currentBookId = $record->book_id;
                    }
                @endphp
                <tr>
                    <td>{{ $record->book->title }}</td>
                    <td>{{ $record->member->name }}</td>
                    <td>{{ $record->created_at->format('M d, Y') }}</td>
                    <td>#{{ $queuePosition++ }}</td>
                </tr>
            @empty
                 <tr>
                    <td colspan="4">No active reservations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
     <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }}
    </div>
</body>
</html>
