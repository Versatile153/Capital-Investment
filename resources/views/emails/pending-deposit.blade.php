<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectContent }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }
        .email-header {
            background-color: #0044cc;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .email-body {
            padding: 20px;
            color: #333333;
        }
        .email-body p {
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .email-footer {
            background-color: #f7f7f7;
            padding: 15px;
            text-align: center;
            font-size: 14px;
            color: #888888;
        }
        .email-footer a {
            color: #0044cc;
            text-decoration: none;
        }
        .btn {
            display: inline-block;
            background-color: #0044cc;
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #0033a0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1 style="font-size:25px;color:#fff;">{{ $subjectContent }}</h1>
        </div>
        <div class="email-body">
            <p>Dear {{ $userName }},</p>
            <p style="font-size:14px;color:#000060;">{{ $bodyContent }}</p>
            
            <a href="#" class="btn">Visit Us</a>
        </div>
        <div class="email-footer">
            <p>Best regards, <br><strong> Capital Crest Investment</strong></p>
            <p>For more information, visit our website: <a href="http://www.capitalscrest.com">www.capitalscrest.com</a></p>
        </div>
    </div>
</body>
</html>
