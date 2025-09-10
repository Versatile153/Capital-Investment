<?php

namespace App\Http\Controllers;
use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\CommunityChat;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     public function index()
{
     $user = auth()->user();
     
     $profile = Auth::user()->profile;
     
     
     $investments = Investment::where('user_id', auth()->id())->get();

    // Count the number of investments
    $investmentCount = $investments->count();
     
     
      $referredUsers = User::where('referred_by', $user->id)->get();

    // Fetch the first approved deposit for each referred user and calculate earnings
    $referredUsersWithFirstDeposit = $referredUsers->map(function ($referredUser) {
        $referredUser->first_approved_deposit = Deposit::where('user_id', $referredUser->id)
            ->where('status', 'approved')
            ->orderBy('created_at', 'asc')
            ->first(); // Fetch the earliest approved deposit
        return $referredUser;
    });

    // Calculate total earnings as 3% of each referred user's approved deposit amount
    $totalEarnings = $referredUsersWithFirstDeposit->reduce(function ($carry, $referredUser) {
        $firstApprovedDepositAmount = $referredUser->first_approved_deposit->amount ?? 0;
        return $carry + ($firstApprovedDepositAmount * 0.03); // Add 3% of the approved deposit
    }, 0);

     
     $chat_totalUsers = User::count();

    // Fetching deposit data
    $chat_totalDeposits = Deposit::sum('amount');
    $chat_approvedDeposits = Deposit::where('status', 'approved')->sum('amount');
    $chat_pendingDeposits = Deposit::where('status', 'pending')->sum('amount');
    
    // Fetching withdrawal data
    $chat_totalWithdrawals = Withdrawal::sum('amount');
    $chat_approvedWithdrawals = Withdrawal::where('status', 'approved')->sum('amount');
    $chat_pendingWithdrawals = Withdrawal::where('status', 'pending')->sum('amount');

    // Fetching wallet data
    $chat_totalWinnings = Wallet::sum('winning_amount');
    
    // Prepare the data for chart
    $chat_chartData = [
        'total_deposits' => $chat_totalDeposits,
        'approved_deposits' => $chat_approvedDeposits,
        'pending_deposits' => $chat_pendingDeposits,
        'total_withdrawals' => $chat_totalWithdrawals,
        'approved_withdrawals' => $chat_approvedWithdrawals,
        'pending_withdrawals' => $chat_pendingWithdrawals,
        'total_winnings' => $chat_totalWinnings,
        'profile'=>$profile
        
    ];

     
    $messages = CommunityChat::inRandomOrder()->take(10)->get();
    
$latestWallet = Investment::where('user_id', auth()->id())
    ->latest()
    ->value('amount');

    // Fetch latest deposit
  $latestDeposit = $user->deposits()
                      ->where('status', 'approved')
                      ->where('amount', '>=', 0) // Ensure the deposit amount is not negative
                      ->latest()
                      ->first();


    // Fetch the latest approved withdrawal
    $latestWithdrawal = $user->withdrawals()
                              ->where('status', 'approved')
                              ->latest()
                              ->first();
    
    $wallet = $user->wallet;
    $winningCount = Wallet::where('user_id', $user->id)->where('winning_amount', '>', 0)->count(); // Count non-zero winnings
    $losingCount =  Wallet::where('user_id', $user->id)
    ->whereNotNull('winning_amount') // Ensure 'winning_amount' is counted only when it's not null
    ->count();

    $wallets = Wallet::where('user_id', $user->id)->get(['winning_amount', 'created_at']); // Get winning_amount and created_at
    $totalWinnings = Wallet::where('user_id', $user->id)->sum('winning_amount');
    $referralLink = $user->getReferralLink();

    // Fetch amounts for deposits
    $totalDeposits = $user->deposits()->sum('amount');
    $pendingDeposits = $user->deposits()->where('status', 'pending')->sum('amount');
    $inProgressDeposits = $user->deposits()->where('status', 'in_progress')->sum('amount');
    $approvedDeposits = $user->deposits()->where('status', 'approved')->sum('amount');

    // Calculate progress percentages for deposits
    $pendingProgress = $totalDeposits > 0 ? ($pendingDeposits / $totalDeposits) * 100 : 0;
    $inProgressProgress = $totalDeposits > 0 ? ($inProgressDeposits / $totalDeposits) * 100 : 0;
    $approvedProgress = $totalDeposits > 0 ? ($approvedDeposits / $totalDeposits) * 100 : 0;

    // Fetch amounts for withdrawals
    $totalWithdrawals = $user->withdrawals()->sum('amount');
    $pendingWithdrawals = $user->withdrawals()->where('status', 'pending')->sum('amount');
    $approvedWithdrawals = $user->withdrawals()->where('status', 'approved')->sum('amount');
    $submittedWithdrawals = $user->withdrawals()->where('status', 'submitted')->sum('amount'); // If there is a "submitted" status

    return view('home', compact(
        'user',
        'referralLink',
        'totalDeposits',
        'pendingDeposits',
        'inProgressDeposits',
        'approvedDeposits',
        'pendingProgress',
        'inProgressProgress',
        'approvedProgress',
        'totalWithdrawals',
        'pendingWithdrawals',
        'approvedWithdrawals',
        'submittedWithdrawals',// Pass to the view
            'totalWinnings',
            'winningCount',
            'losingCount',
            'wallets',
            'latestDeposit',
            'latestWithdrawal',
            'latestWallet',
            'messages',
            'chat_chartData',
            'chat_totalUsers',
              'totalEarnings',
              'investmentCount'
    ));
}


}
