<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 20px; color: #1e3a8a; margin-bottom: 4px; }
        .subtitle { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1e3a8a; color: white; padding: 8px 10px; text-align: left; font-size: 11px; }
        td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background-color: #f9fafb; }
        .overdue { color: #dc2626; font-weight: bold; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 10px; }
        .badge-yellow { background-color: #fef3c7; color: #92400e; }
        .badge-red { background-color: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; font-size: 10px; color: #9ca3af; text-align: right; }
    </style>
</head>
<body>
    <h1>📚 Library System</h1>
    <p class="subtitle">Active Borrowings Report — Generated: {{ now()->format('F d, Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Member</th>
                <th>Book</th>
                <th>Borrowed At</th>
                <th>Due Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $i => $b)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $b->member->name }}<br><span style="color:#6b7280">{{ $b->member->email }}</span></td>
                <td>{{ $b->book->title }}<br><span style="color:#6b7280">{{ $b->book->author }}</span></td>
                <td>{{ $b->borrowed_at->format('M d, Y') }}</td>
                <td class="{{ $b->isOverdue() ? 'overdue' : '' }}">{{ $b->due_date->format('M d, Y') }}</td>
                <td>
                    @if($b->isOverdue())
                        <span class="badge badge-red">Overdue</span>
                    @else
                        <span class="badge badge-yellow">Borrowed</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:20px;">No active borrowings.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ $borrowings->count() }} active borrowing(s)</p>
</body>
</html>
