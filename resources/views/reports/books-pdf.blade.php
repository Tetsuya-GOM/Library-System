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
        .available { color: #065f46; font-weight: bold; }
        .unavailable { color: #dc2626; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 10px; color: #9ca3af; text-align: right; }
    </style>
</head>
<body>
    <h1>📚 Library System</h1>
    <p class="subtitle">Books Inventory Report — Generated: {{ now()->format('F d, Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>ISBN</th>
                <th>Total</th>
                <th>Available</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $i => $book)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->genre ?? '—' }}</td>
                <td>{{ $book->isbn ?? '—' }}</td>
                <td style="text-align:center">{{ $book->total_copies }}</td>
                <td style="text-align:center" class="{{ $book->available_copies > 0 ? 'available' : 'unavailable' }}">
                    {{ $book->available_copies }}
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:20px;">No books in catalog.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: {{ $books->count() }} book(s) in catalog</p>
</body>
</html>
