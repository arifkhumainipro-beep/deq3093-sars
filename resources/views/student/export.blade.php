<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academic Review Report #{{ $reviewRequest->id }} · SARS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 720px; color: #1e293b; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .header h1 { margin: 0 0 0.25rem; font-size: 1.4rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        th, td { border: 1px solid #cbd5e1; padding: 0.65rem; text-align: left; }
        th { background: #f8fafc; width: 32%; }
        .actions { margin-top: 1.5rem; }
        @media print { .actions { display: none; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>Student Academic Review System (SARS) — Official Report Slip</h1>
        <small>Reference ID: SARS-{{ str_pad((string) $reviewRequest->id, 5, '0', STR_PAD_LEFT) }}</small>
    </div>

    <table>
        <tr><th>Student Name</th><td>{{ $reviewRequest->student->name }}</td></tr>
        <tr><th>Student Email</th><td>{{ $reviewRequest->student->email }}</td></tr>
        <tr><th>Subject Code</th><td>{{ $reviewRequest->subject_code }}</td></tr>
        <tr><th>Review Category</th><td>{{ $reviewRequest->category->name ?? 'N/A' }}</td></tr>
        <tr><th>Reason / Justification</th><td>{{ $reviewRequest->justification }}</td></tr>
        <tr><th>Status</th><td><strong>{{ $reviewRequest->status }}</strong></td></tr>
        <tr><th>Admin Remarks</th><td>{{ $reviewRequest->admin_remarks ?: 'Pending administrator review' }}</td></tr>
    </table>

    <div class="actions">
        <button type="button" onclick="window.print()">Print / Save as PDF</button>
    </div>
</body>
</html>
