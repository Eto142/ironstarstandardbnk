<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Message Received – Ironstar Standard Bank</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
        }
        .wrapper {
            width: 100%;
            padding: 40px 20px;
            background-color: #f4f6f9;
        }
        .card {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .header {
            background-color: #1a3c6e;
            padding: 32px 40px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 6px 0 0;
            color: #a8c0e0;
            font-size: 13px;
        }
        .body {
            padding: 36px 40px;
        }
        .body p {
            margin: 0 0 18px;
            line-height: 1.7;
            font-size: 15px;
        }
        .highlight-box {
            background-color: #f0f5ff;
            border-left: 4px solid #1a3c6e;
            border-radius: 4px;
            padding: 14px 18px;
            margin: 24px 0;
            font-size: 14px;
            color: #444;
        }
        .highlight-box strong {
            display: block;
            margin-bottom: 4px;
            color: #1a3c6e;
        }
        .footer {
            background-color: #f4f6f9;
            border-top: 1px solid #e2e8f0;
            padding: 20px 40px;
            text-align: center;
            font-size: 12px;
            color: #888888;
        }
        .footer a {
            color: #1a3c6e;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">

            <div class="header">
                <h1>Ironstar Standard Bank</h1>
                <p>Customer Support</p>
            </div>

            <div class="body">
                <p>Hello,</p>

                <p>
                    Thank you for reaching out to us. We have received your message and want you
                    to know that your enquiry is important to us.
                </p>

                <div class="highlight-box">
                    <strong>Subject:</strong>
                    {{ $messageSubject }}
                </div>

                <p>
                    A member of our support team will review your message and respond to you
                    within <strong>24 – 48 business hours</strong>. If your matter is urgent,
                    please do not hesitate to contact us directly through the contact page on
                    our website.
                </p>

                <p>
                    Please do <strong>not reply</strong> to this email — it is sent from an
                    unmonitored address. All follow-up will come directly from our support team.
                </p>

                <p>Thank you for banking with Ironstar Standard Bank.</p>

                <p style="margin-top: 28px;">
                    Warm regards,<br />
                    <strong>Ironstar Standard Bank Support Team</strong>
                </p>
            </div>

            <div class="footer">
                <p>&copy; {{ date('Y') }} Ironstar Standard Bank. All rights reserved.</p>
                <p>
                    This is an automated confirmation email. Please do not reply.<br />
                    For assistance, visit our
                    <a href="{{ config('app.url') }}/contact">contact page</a>.
                </p>
            </div>

        </div>
    </div>
</body>
</html>
