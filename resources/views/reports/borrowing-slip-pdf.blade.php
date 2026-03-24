<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; max-width: 500px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #1e3a8a; padding-bottom: 14px; margin-bottom: 20px; }
        .header h1 { font-size: 22px; color: #1e3a8a; margin: 0; }
        .header p { color: #6b7280; margin: 4px 0 0; font-size: 11px; }
        .slip-title { text-align: center; font-size: 15px; font-weight: bold; margin-bottom: 20px; color: #1f2937; }
        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f3f4f6; }
        .label { color: #6b7280; }
        .value { font-weight: 600; text-align: right; }
        .status-badge { display: inline-block; padding: 4px 14px; border-radius: 9999px; font-size: 11px; }
        .status-borrowed { background: #fef3c7; color: #92400e; }
        .status-returned { background: #d1fae5; color: #065f46; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Library System</h1>
        <p>Borrowing Slip</p>
    </div>

    <p class="slip-title">Borrowing Receipt #{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</p>

    <div class="row"><span class="label">Member Name</span><span class="value">{{ $borrowing->member->name }}</span></div>
    <div class="row"><span class="label">Member Email</span><span class="value">{{ $borrowing->member->email }}</span></div>
    <div class="row"><span class="label">Book Title</span><span class="value">{{ $borrowing->book->title }}</span></div>
    <div class="row"><span class="label">Author</span><span class="value">{{ $borrowing->book->author }}</span></div>
    <div class="row"><span class="label">ISBN</span><span class="value">{{ $borrowing->book->isbn ?? 'N/A' }}</span></div>
    <div class="row"><span class="label">Borrowed At</span><span class="value">{{ $borrowing->borrowed_at->format('F d, Y h:i A') }}</span></div>
    <div class="row"><span class="label">Due Date</span><span class="value">{{ $borrowing->due_date->format('F d, Y') }}</span></div>
    @if($borrowing->returned_at)
    <div class="row"><span class="label">Returned At</span><span class="value">{{ $borrowing->returned_at->format('F d, Y h:i A') }}</span></div>
    @endif
    <div class="row">
        <span class="label">Status</span>
        <span class="value">
            <span class="status-badge {{ $borrowing->status === 'returned' ? 'status-returned' : 'status-borrowed' }}">
                {{ ucfirst($borrowing->status) }}
            </span>
        </span>
    </div>

    <div class="footer">
        This slip was generated on {{ now()->format('F d, Y h:i A') }}.<br>
        Please keep this as your official borrowing record.
    </div>
</body>
</html>
