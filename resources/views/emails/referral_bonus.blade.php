<!DOCTYPE html>
<html>
<head>
    <title>Referral Bonus Earned</title>
</head>
<body>
    <h1>Congratulations, {{ $user->name }}!</h1>
    <p>
        You have earned a referral bonus of <strong>${{ number_format($bonusAmount) }}</strong> 
        because {{ $referredUser->name }} made their first approved deposit.
    </p>
    <p>Keep sharing your referral link to earn more bonuses!</p>
    <p>Your Referral Link: <a href="{{ route('register', ['ref' => $user->referral_code]) }}">{{ route('register', ['ref' => $user->referral_code]) }}</a></p>
    <p>Thank you for being a valued member!</p>
</body>
</html>
