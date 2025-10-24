<!DOCTYPE html>
<html>

<head>
    <title>Budget Request Status Update</title>
</head>

<body>
    <h2>Budget Request Update</h2>

    <p>Dear {{ $request->requested_by }},</p>

    <p>We regret to inform you that your budget request has not been approved at this time.</p>

    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0;">
        <h3>Request Details:</h3>
        <p><strong>Request ID:</strong> {{ $request->request_id }}</p>
        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($request->date)->format('M d, Y') }}</p>
        <p><strong>Department:</strong> {{ $request->department }}</p>
        <p><strong>Particulars:</strong> {{ $request->particulars }}</p>
        <p><strong>Quantity:</strong> {{ $request->quantity }}</p>
        <p><strong>Amount:</strong> ₱ {{ number_format($request->total, 2) }}</p>
    </div>

    <p>For more information regarding this decision, please contact the finance department.</p>

    <p>Best regards,<br>Finance Department</p>
</body>

</html>
