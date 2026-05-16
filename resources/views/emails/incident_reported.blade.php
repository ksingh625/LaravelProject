<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 0; padding: 20px; background: #f8f7ff; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #7c3aed, #db2777); color: #fff; padding: 32px; text-align: center; }
        .header h1 { margin: 0; font-size: 1.8rem; }
        .body { padding: 28px 32px; }
        .detail-row { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-label { font-weight: 600; min-width: 130px; color: #6b7280; font-size: 0.88rem; }
        .badge { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: 0.8rem; font-weight: 600; background: #fef9c3; color: #92400e; }
        .footer { background: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 0.82rem; color: #6b7280; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🛡️ Campus Shield</h1>
    </div>
    <div class="body">
        <h2 style="color:#7c3aed; margin-top:0;">Incident Report Received ✅</h2>
        <p>Dear <strong>{{ $user->name }}</strong>,</p>
        <p>We have received your incident report. Our team will review it shortly.</p>

        <h3 style="margin-bottom:12px;">Report Summary</h3>
        <div class="detail-row"><span class="detail-label">Title</span><span>{{ $incident->title }}</span></div>
        <div class="detail-row"><span class="detail-label">Category</span><span>{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</span></div>
        <div class="detail-row"><span class="detail-label">Location</span><span>{{ $incident->location }}</span></div>
        <div class="detail-row"><span class="detail-label">Date & Time</span><span>{{ $incident->incident_datetime->format('d M Y, h:i A') }}</span></div>
        <div class="detail-row"><span class="detail-label">Status</span><span class="badge">Pending Review</span></div>

        <p style="margin-top:20px; color:#6b7280; font-size:0.88rem;">
            You will be notified when the status of your report changes. Thank you for helping make the campus safer.
        </p>
        <p><strong>– Campus Shield Team</strong></p>
    </div>
    <div class="footer">Campus Shield – Women Safety Reporting & Monitoring System</div>
</div>
</body>
</html>
