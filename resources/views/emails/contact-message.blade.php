<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Contact Message — Hulu Mart</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111111; line-height: 1.6;">
    <h2 style="color: #1f6b3a; margin-bottom: 12px;">New Contact Inquiry — Hulu Mart</h2>

    <p><strong>Name:</strong> {{ $contactMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactMessage->email }}</p>
    <p><strong>Subject:</strong> {{ $contactMessage->subject }}</p>

    <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 16px 0;">

    <p style="white-space: pre-line;">{{ $contactMessage->message }}</p>

    @if ($contactMessage->ip_address)
        <p style="color: #6b7280; font-size: 12px; margin-top: 20px;">
            Submitted from IP: {{ $contactMessage->ip_address }}
        </p>
    @endif
</body>
</html>
