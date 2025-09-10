<!DOCTYPE html>
<html>
<head>
    <title>Deposit Approved</title>
    <style>
    /* Custom styling for the anchor link */
    .styled-anchor {
        display: inline-block;
        padding: 10px 20px;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        background-color: #3498db; /* Blue background color */
        color: #fff; /* White text color */
        border-radius: 5px; /* Rounded corners */
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .styled-anchor:hover {
        background-color: #2980b9; /* Darker blue when hovered */
        transform: translateY(-2px); /* Slight lift effect */
    }

    .styled-anchor:focus {
        outline: none; /* Removes the outline on focus */
        box-shadow: 0 0 5px rgba(52, 152, 219, 0.6); /* Adds a shadow effect on focus */
    }
</style>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f9;">
    <div style="max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <!-- Header Section -->
        <div style="background-color: #004080; color: #ffffff; padding: 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Deposit Approved</h1>
        </div>

        <!-- Body Section -->
        <div style="padding: 20px; color: #333333;">
            <p style="font-size: 16px; margin-bottom: 20px;">Hello <strong>{{ $deposit->user->name }}</strong>,</p>
            <p style="font-size: 16px; margin-bottom: 10px;">
                We are pleased to inform you that your deposit of 
                <strong style="color: #004080;">${{ number_format($deposit->amount, 2) }}</strong> 
                via <strong>{{ $deposit->payment_method }}</strong> has been successfully approved.
            </p>
            <p style="font-size: 16px; margin-bottom: 20px;">
    You can now use this balance to start investing in your choice plans. We are excited to have you on board!
</p>

<!-- Anchor link styled beautifully -->
<a href="https://demo.sure555.com/investkita" class="styled-anchor">Explore Our Investment Plans</a>




            <p style="font-size: 16px; margin-bottom: 20px;">
                Thank you for choosing us. Should you have any questions, feel free to contact our support team.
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
