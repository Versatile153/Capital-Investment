<!DOCTYPE html>
<html>
<head>
    <title>Withdrawal Approved</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f9;">
    <div style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Header Section -->
        <div style="background-color: #004080; color: #ffffff; padding: 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Withdrawal Approved</h1>
        </div>

        <!-- Body Section -->
        <div style="padding: 20px; color: #333333;">
            <p style="font-size: 16px; margin-bottom: 20px;">Hello <strong>{{ $withdrawal->user->name }}</strong>,</p>
            <p style="font-size: 16px; margin-bottom: 10px;">
                We are pleased to inform you that your withdrawal request of 
                <strong style="color: #004080;">${{ number_format($withdrawal->amount, 2) }}</strong> 
                has been successfully approved and paid out.
            </p>
            <p style="font-size: 16px; margin-bottom: 20px;">
                Please check your account for confirmation. If there are any issues, feel free to reach out to our customer care team.
            </p>

            <p style="font-size: 16px; margin-bottom: 20px;">
                Thank you for choosing us. We appreciate your trust in our services!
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
