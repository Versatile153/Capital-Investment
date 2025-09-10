<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectContent }}</title>
    <style>
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #1e3c72, #2a5298);
            margin: 0;
            padding: 0;
            color: #333;
            animation: fadeIn 1s ease-in-out;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 0;
            text-align: center;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.2s ease-in-out;
        }

        .email-header {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }

        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2);
        }

        .email-header p {
            margin: 10px 0 0;
            font-size: 16px;
            opacity: 0.8;
        }

        .email-body {
            padding: 30px;
            font-size: 16px;
            line-height: 1.8;
            color: #555;
        }

        .email-body p {
            margin-bottom: 20px;
        }

        .email-body .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: #ffffff;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-size: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .email-body .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .email-footer {
            background: #f7f7f7;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #888;
        }

        .email-footer a {
            color: #1e3c72;
            text-decoration: underline;
        }

        .email-footer p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <!-- Email Header -->
            <div class="email-header">
                <h1>{{ $subjectContent }}</h1>
                <p>Your gateway to success with Sure555 Play & Win</p>
            </div>

            <!-- Email Body -->
            <div class="email-body">
                 <h2>Hello, {{ $userName }}!</h2>
                 <p>You have received a custom message from Sure555 Company.</p>
                <p>{{ $bodyContent }}</p>

                <a href="https://sure555.com/getint" class="cta-button">Take Action Now</a>

                <p class="email-signature" style="margin-top: 30px; font-weight: bold;">
                    Best regards,<br>
                    <span style="color: #2a5298;"> Capital Crest Investment Team</span>
                </p>
            </div>

            <!-- Email Footer -->
            <div class="email-footer">
                <p>You're receiving this email because you're a valued user of  Capital Crest Investment.</p>
                <p>If you no longer wish to receive these emails, please <a href="#">unsubscribe</a>.</p>
            </div>
        </div>
    </div>
</body>
</html>
