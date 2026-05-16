<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 0; padding: 20px; background: #f8f7ff; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: #dc2626; color: #fff; padding: 28px 32px; }
        .header h1 { margin: 0; font-size: 1.4rem; }
        .body { padding: 28px 32px; }
        .detail-row { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .detail-label { font-weight: 600; min-width: 140px; color: #6b7280; font-size: 0.88rem; }
        .footer { background: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 0.82rem; color: #6b7280; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>⚠️ New Incident Alert – Campus Shield</h1>
        <p style="margin:6px 0 0; opacity:0.85; font-size:0.9rem;">An incident has been reported and requires your attention.</p>
    </div>
    <div class="body">
        <h3 style="margin-top:0;">Incident Details</h3>
        <div class="detail-row"><span class="detail-label">Title</span><span><strong>{{ $incident->title }}</strong></span></div>
        <div class="detail-row"><span class="detail-label">Category</span><span>{{ ucfirst(str_replace('_', ' ', $incident->category)) }}</span></div>
        <div class="detail-row"><span class="detail-label">Location</span><span>{{ $incident->location }}</span></div>
        <div class="detail-row"><span class="detail-label">Date & Time</span><span>{{ $incident->incident_datetime->format('d M Y, h:i A') }}</span></div>
        <div class="detail-row"><span class="detail-label">Anonymous?</span><span>{{ $incident->is_anonymous ? 'Yes' : 'No' }}</span></div>
        <div class="detail-row"><span class="detail-label">Status</span><span>Pending</span></div>

        <h4 style="margin-bottom:6px;">Description</h4>
        <p style="background:#f9fafb; padding:12px; border-radius:6px; font-size:0.9rem;">{{ $incident->description }}</p>

        <p>Please log in to the admin panel to review and update this report.</p>
    </div>
    <div class="footer">Campus Shield Admin Notification System</div>
</div>
</body>
</html>
