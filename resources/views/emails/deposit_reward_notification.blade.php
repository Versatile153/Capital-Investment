<!DOCTYPE html>
<html>
<head>
    <title>Reward for Your Support</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f9;">
    <div style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Header Section -->
        <div style="background-color: #004080; color: #ffffff; padding: 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">You Have Been Rewarded!</h1>
        </div>

        <!-- Body Section -->
        <div style="padding: 20px; color: #333333;">
            <p style="font-size: 16px; margin-bottom: 20px;">Hello <strong>{{ ucwords($deposit->user->name) }}</strong>,</p>
            <p style="font-size: 16px; margin-bottom: 10px;">
                As a token of appreciation for your continuous support, we are rewarding you with a deposit of 
                <strong style="color: #004080;">${{ number_format($deposit->amount, 2) }}</strong> 
                to continue playing and winning more!
            </p>
            <p style="font-size: 16px; margin-bottom: 20px;">
                Your deposit has been successfully added with the status of <strong>approved</strong>, and you can now 
                continue enjoying the games and rewards. Keep up the good work!
            </p>

            <p style="font-size: 16px; margin-bottom: 20px;">
                Thank you for being a valuable part of our community!
            </p>

            <!-- WhatsApp Share Button -->
            <p style="font-size: 16px;">
                <a href="{{ $whatsappLink }}" target="_blank" style="display: inline-block; background-color: #25D366; color: #ffffff; padding: 10px 20px; font-size: 16px; border-radius: 5px; text-decoration: none;">
                    Share via WhatsApp
                </a>
            </p>
        </div>

        <!-- Footer Section -->
        <div style="background-color: #f4f4f9; color: #666666; padding: 20px; text-align: center; font-size: 14px;">
            <p style="margin: 0;">If you have any questions or concerns, feel free to reach out to our support team.</p>
            <p style="margin: 5px 0;">&copy; {{ date('Y') }}  Capital Crest Investment. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
