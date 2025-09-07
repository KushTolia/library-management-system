<!DOCTYPE html>
<html>
<head>
    <title>Most Borrowed Books Report</title>
    <style>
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
        <h1>LibraryMS - Most Borrowed Books</h1>
        <p>Report for period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 70%;">Book Title</th>
                <th>Times Borrowed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->title }}</td>
                    <td>{{ $record->borrow_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No borrowing data found for this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }}
    </div>
</body>
</html>
