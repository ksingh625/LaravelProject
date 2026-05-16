<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 0; padding: 20px; background: #f8f7ff; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #7c3aed, #db2777); color: #fff; padding: 32px; text-align: center; }
        .header h1 { margin: 0; font-size: 1.8rem; }
        .header p { margin: 8px 0 0; opacity: 0.85; }
        .body { padding: 28px 32px; }
        .body h2 { color: #7c3aed; margin-top: 0; }
        .footer { background: #f3f4f6; padding: 16px 32px; text-align: center; font-size: 0.82rem; color: #6b7280; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🛡️ Campus Shield</h1>
        <p>Women Safety Reporting & Monitoring System</p>
    </div>
    <div class="body">
        <h2>Welcome, {{ $user->name }}! 🎉</h2>
        <p>Your student account has been created successfully on <strong>Campus Shield</strong>.</p>
        <p>You can now:</p>
        <ul>
            <li>Report safety incidents on campus</li>
            <li>Track the status of your reports</li>
            <li>View unsafe zones and emergency contacts</li>
        </ul>
        <p>If you ever witness or experience any unsafe situation, please report it immediately through the platform.</p>
        <p style="margin-top:24px;">Stay safe! 💪</p>
        <p><strong>– Campus Shield Team</strong></p>
    </div>
    <div class="footer">
        This email was sent from Campus Shield. Please do not reply to this email.
    </div>
</div>
</body>
</html>
