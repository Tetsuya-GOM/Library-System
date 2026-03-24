<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .header { background: #1e3a8a; color: white; padding: 28px 32px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 6px 0 0; opacity: 0.8; font-size: 13px; }
        .body { padding: 28px 32px; }
        .greeting { font-size: 16px; color: #1f2937; margin-bottom: 16px; }
        .info-box { background: #f9fafb; border-left: 4px solid #1e3a8a; border-radius: 6px; padding: 16px 20px; margin: 20px 0; }
        .info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #e5e7eb; font-size: 13px; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #6b7280; }
        .info-value { font-weight: 600; color: #1f2937; }
        .note { background: #fef3c7; border-radius: 8px; padding: 12px 16px; font-size: 12px; color: #92400e; margin-top: 16px; }
        .footer { text-align: center; padding: 16px 32px; background: #f9fafb; font-size: 11px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Library System</h1>
            <p>Borrowing Confirmation</p>
        </div>
        <div class="body">
            <p class="greeting">Hello, <strong>{{ $borrowing->member->name }}</strong>!</p>
            <p style="color:#4b5563;font-size:14px;">Your borrowing request has been confirmed. Here are your borrowing details:</p>

            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Book Title</span>
                    <span class="info-value">{{ $borrowing->book->title }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Author</span>
                    <span class="info-value">{{ $borrowing->book->author }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Borrowed At</span>
                    <span class="info-value">{{ $borrowing->borrowed_at->format('F d, Y h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Due Date</span>
                    <span class="info-value">{{ $borrowing->due_date->format('F d, Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Slip #</span>
                    <span class="info-value">{{ str_pad($borrowing->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="note">
                ⚠️ Please return the book on or before the due date to avoid penalties.
            </div>
        </div>
        <div class="footer">
            This is an automated email from the Library System. Please do not reply.
        </div>
    </div>
</body>
</html>
