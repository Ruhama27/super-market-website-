<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Reply from Hulu Mart</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111111; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #1f6b3a; margin-bottom: 8px;">Hulu Mart</h2>
    <p style="margin-top: 0; color: #555555; font-size: 13px;">All You Need</p>

    <p>Hello {{ $contactMessage->name }},</p>

    <p>Our team has replied to your message regarding <strong>{{ $contactMessage->subject }}</strong>:</p>

    <div style="background: #f5f7f5; border-left: 4px solid #1f6b3a; padding: 14px 16px; border-radius: 8px; margin: 16px 0; white-space: pre-line;">{{ $reply->body }}</div>

    <p>You can view the full conversation and send a follow-up reply anytime using your private link:</p>

    <p>
        <a href="{{ $threadUrl }}" style="display: inline-block; background: #1f6b3a; color: #ffffff; text-decoration: none; padding: 10px 20px; border-radius: 999px; font-weight: bold;">
            View Conversation
        </a>
    </p>

    <p style="font-size: 12px; color: #666666; margin-top: 24px;">
        Thank you for contacting Hulu Mart.
    </p>
</body>
</html>
