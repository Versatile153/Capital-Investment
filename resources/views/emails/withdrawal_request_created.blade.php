<!DOCTYPE html>
<html>
<head>
    <title>Withdrawal Request Confirmation</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f9;">
    <div style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Header Section -->
        <div style="background-color: #004080; color: #ffffff; padding: 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Withdrawal Request Confirmation</h1>
        </div>

        <!-- Body Section -->
        <div style="padding: 20px; color: #333333;">
            <p style="font-size: 16px; margin-bottom: 20px;">Hello <strong>{{ $withdrawal->user->name }}</strong>,</p>
            <p style="font-size: 16px; margin-bottom: 10px;">
                We have received your withdrawal request of 
                <strong style="color: #004080;">${{ number_format($withdrawal->amount, 2) }}</strong> 
                via <strong>{{ $withdrawal->method }}</strong>.
            </p>
            <p style="font-size: 16px; margin-bottom: 20px;">
                Current Status: <span style="color: #28a745; font-weight: bold;">pending</span>
            </p>

            <p style="font-size: 16px; margin-bottom: 20px;">
                Our team is processing your request, and you will receive further updates shortly.
            </p>

            <p style="font-size: 16px; margin-bottom: 20px;">
                Thank you for choosing us. Your trust and satisfaction mean everything to us.
            </p>
        </div>

        <!-- Footer Section -->
        <div style="background-color: #f4f4f9; color: #666666; padding: 20px; text-align: center; font-size: 14px;">
            <p style="margin: 0;">If you have any questions, feel free to contact our support team.</p>
            <p style="margin: 5px 0;">&copy; {{ date('Y') }}  Capital Crest Investment. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
