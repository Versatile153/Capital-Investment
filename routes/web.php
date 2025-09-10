<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\BankTransferController;
use App\Http\Controllers\CreditCardController;
use App\Http\Controllers\MobileMoneyController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\TwoFactorAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PromotionCodeController;
use App\Http\Controllers\SpinController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TriviaGameController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\BettingController;
use App\Http\Controllers\CommunityChatController;
use App\Http\Controllers\Auth\GoogleOAuthController;
use App\Http\Controllers\MathChallengeController;
use App\Http\Controllers\ScienceController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\FootballController;
use App\Http\Controllers\BibleController;
use App\Http\Controllers\GovController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\WaecController;
use App\Http\Controllers\NicknameController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\HallOfFameController;
use App\Http\Controllers\TreasureHuntController;
use App\Http\Controllers\SpellingBeeController;
use App\Http\Controllers\RulesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JerseyController;
use App\Http\Controllers\EnglishController;
use App\Http\Controllers\LitController;
use App\Http\Controllers\ProController;
use App\Http\Controllers\BioController;
use App\Http\Controllers\KycVerificationController;
use App\Http\Controllers\FrenchController;
use App\Http\Controllers\CulController;
use App\Http\Controllers\NotificationController;


use App\Http\Controllers\TransferController;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
  
    return view('welcome');
});
Route::get('/gamez', function () {
    return view('welcome2');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/naijabet', function () {
    return view('naija');
});

// Route::get('/community', function () {
//     return view('community');
// });
// Route::get('/link', function () {
//     return view('link');
// });

Route::get('/faqs', function () {
    return view('pages.faq');
});

Route::get('/terms', function () {
    return view('pages.myterms');
});

Route::get('/markets', function () {
    return view('market');
});

Route::get('/trading/rules', function () {
    return view('rules');
});

Route::get('/privacy', function () {
    return view('pages.terms');
});


Route::get('/userlevel', function () {
    return view('pages.level');
});



// Route::get('/txnstatus', function () {
//     return view('pages.status');
// });


// Route::get('/myrefs', function () {
//     return view('pages.ref');
// });




// Route::get('/mywithdrawal', function () {
//     return view('pages.withdrawal');
// });
Route::get('/mygames', function () {
    return view('pages.game');
})->middleware('auth');


Route::get('/hows', function () {
    return view('pages.hows');
});


Route::get('/trends', function () {
    return view('trend');
});



Route::get('/refbonus', function () {
    return view('ref');
});


Route::get('/weeklybonus', function () {
    return view('weekly');
});
Route::get('/bonus', function () {
    return view('bonus');
});

Route::get('/sure555', function () {
    return view('sure555');
});

Route::get('/promz', function () {
    return view('promo');
});
Route::get('/games', function () {
    return view('game');
});
Route::get('/footballgame', function () {
    return view('footballgame');
});

Route::get('/invest', function () {
    return view('invest');
});
Route::get('/blogs', function () {
    return view('blog');
});

Route::get('/contacts', function () {
    return view('contact');
});



Route::middleware(['auth'])->group(function () {
    Route::post('/deposit', [DepositController::class, 'store'])->name('deposit.store');

    Route::get('/bank-transfer/{id}/{amount}', [BankTransferController::class, 'show'])->name('bank.transfer');
    Route::post('/upload-receipt', [BankTransferController::class, 'uploadReceipt'])->name('upload.receipt');

    Route::get('/credit-card-payment/{id}/{amount}', [CreditCardController::class, 'show'])->name('credit.card.payment');
    Route::get('/mobile-money-payment/{id}/{amount}', [MobileMoneyController::class, 'show'])->name('mobile.money.payment');
    Route::get('/deposits', [DepositController::class, 'showDeposits'])->name('deposits.index');
    
    
    Route::get('/usdceth/{id}/{amount}', [CreditCardController::class, 'usdceth'])->name('usdceth');
    
       Route::get('/xrp/{id}/{amount}', [CreditCardController::class, 'xrp'])->name('xrp');
         Route::get('/usdteth/{id}/{amount}', [CreditCardController::class, 'usdteth'])->name('usdteth');
          Route::get('/dog/{id}/{amount}', [CreditCardController::class, 'dog'])->name('dog');
          
          Route::get('/ usdcsol/{id}/{amount}', [CreditCardController::class, ' usdcsol'])->name(' usdcsol');
    
   
    
    
    
    
    
    
    
    
     Route::get('/investnow', [DepositController::class, 'investnow'])->name('deposits.investnow');
     
     
    
     Route::get('/investkita', [DepositController::class, 'investkita'])->name('deposits.investkita');
    
    
    
    
    
    
    
    
      Route::get('/myrefs', [DepositController::class, 'refs'])->name('deposits.refs');
         Route::get('/link', [DepositController::class, 'showReferralPage']);
      
Route::get('/mydeposits', [DepositController::class, 'showDeposits'])->name('mydeposits');


});






Route::middleware(['auth'])->group(function () {
    Route::get('/investments/create', [InvestmentController::class, 'create'])->name('investments.create');
    Route::post('/investments/store', [InvestmentController::class, 'store'])->name('investments.store');
    Route::get('/investments', [InvestmentController::class, 'index'])->name('investments.index');
     Route::get('/mywallets', [InvestmentController::class, 'my'])->name('investments.my');
});





Route::post('/withdrawals', [WithdrawalController::class, 'store'])
    ->name('withdrawals.store')
    ->middleware(['auth', 'check.kyc']);

Route::middleware('auth')->group(function () {
    Route::get('/mywithdrawal', [WithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::get('/txnstatus', [WithdrawalController::class, 'txnstatus'])->name('withdrawals.status');
 

    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
    
Route::get('/assign-promo', [PromotionCodeController::class, 'showAssignPromoForm'])->name('assign.promo.form');
Route::post('/activate-promo', [PromotionCodeController::class, 'activate'])->name('activate.promo');
Route::get('/spin/clear-session', [SpinController::class, 'clearSession'])->name('spin.clearSession');
});



Route::post('/approve-deposit/{userId}', [ReferralController::class, 'approveDeposit'])->name('approve.deposit');



   Route::get('/2fa', [TwoFactorAuthController::class, 'fa'])->name('withdrawals.status');
Route::middleware('auth')->group(function () {
    Route::get('/twofactor/enable', [TwoFactorAuthController::class, 'enableTwoFactor'])->name('enableTwoFactor');
    Route::post('/twofactor/confirm', [TwoFactorAuthController::class, 'confirmTwoFactor'])->name('confirmTwoFactor');
    Route::post('/twofactor/disable', [TwoFactorAuthController::class, 'disableTwoFactor'])->name('disableTwoFactor');
    Route::get('/myprofile', [ProfileController::class, 'profile'])->name('profile.index');
});



Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');


Route::middleware('auth')->group(function () {
    Route::get('/user', [ProfileController::class, 'showuser'])->name('profile.user');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notification', [ProfileController::class, 'notify'])->name('profile.notify');
    Route::get('/activity', [ProfileController::class, 'activity'])->name('profile.activity');
    Route::get('/leadboard', [ProfileController::class, 'leader'])->name('profile.leader');
    Route::get('/changepwd', [ProfileController::class, 'password'])->name('profile.password');
});

Route::post('/change-password', [ProfileController::class, 'updatepwd'])->name('password.updatepwd')->middleware('auth');
Auth::routes([
    'verify'=>true
]);



// Routes for promotions


// Route for activating a promo code
Route::post('/promotions/activate', [PromotionController::class, 'activatePromoCode'])->name('promotions.activate');




Route::middleware(['auth'])->group(function () {
    Route::post('/spin', [SpinController::class, 'play'])->name('spin.play');
    Route::get('/surespin', [SpinController::class, 'index'])->name('pages.spin');
    Route::post('/spin/select-level', [SpinController::class, 'selectLevel'])->name('spin.selectLevel');  // Handle level selection
      Route::get('/gamestat', [SpinController::class, 'stat'])->name('spin.stat');
      Route::get('/stat', [SpinController::class, 'stat'])->name('stat');
       Route::get('/games/spinlevel2', [SpinController::class, 'level2'])->name('stat.level2');
      Route::post('/play-spin', [ProfileController::class, 'playSpin'])->name('play.spin');
      Route::post('/game/stake', [PromotionController::class, 'play'])->name('game.stake');
        Route::get('/sure/stake', [PromotionController::class, 'handlelevel3'])->name('game.level3');
         Route::post('/game/stake2', [NotificationController::class, 'play'])->name('game.stake2');



});

Route::post('/assign-promo', [PromotionCodeController::class, 'assignPromoCode'])->name('assign.promo');






Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users.index');
   
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin Deposits
    
     Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/deposits/approve/{id}', [AdminController::class, 'approveDeposit'])->name('admin.deposits.approve');
    Route::post('/deposits/unapprove/{id}', [AdminController::class, 'unapproveDeposit'])->name('admin.deposits.unapprove');
    Route::post('/withdrawals/approve/{id}', [AdminController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::post('/withdrawals/unapprove/{id}', [AdminController::class, 'unapproveWithdrawal'])->name('admin.withdrawals.unapprove');
    Route::post('/users/{id}/add-money', [AdminController::class, 'addMoney'])->name('admin.users.addMoney');
    Route::get('/admin/deposits/{id}/approve', [AdminController::class, 'approveDeposit'])->name('admin.deposits.approve');
    Route::get('/admin/deposits/{id}/unapprove', [AdminController::class, 'unapprove'])->name('admin.deposits.unapprove');

    // Admin Withdrawals
    Route::get('/admin/withdrawals/{id}/approve', [AdminController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::get('/admin/withdrawals/{id}/unapprove', [AdminController::class, 'unapproveWithdrawal'])->name('admin.withdrawals.unapprove');

    // User Activation/Deactivation
    Route::post('/users/{id}/deactivate', [AdminController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/{id}/activate', [AdminController::class, 'activate'])->name('users.activate');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');

    // Custom Email Routes
    Route::get('/custom-email', [AdminController::class, 'sendemail'])->name('send.custom');
    Route::post('/send-custom-email', [AdminController::class, 'sendCustomEmail'])->name('send.custom.email');
    
     Route::post('/send-contact-email', [AdminController::class, 'sendContact'])->name('send.contact.email');
     
       Route::post('/send-sub-email', [AdminController::class, 'sendsub'])->name('send.sub.email');
    Route::post('/send-email-to-pending-deposits', [AdminController::class, 'sendCustomEmailToPendingDeposits'])->name('send.email.to.pending.deposits');
});

Route::post('/contact-submit', [ContactController::class, 'storecontact'])->name('contact.submit');


Route::get('/getint', [ContactController::class, 'contact'])->name('contact');


Route::get('/notifications', function () {
    return response()->json(\App\Models\Notification::orderBy('created_at', 'desc')->get());
});





Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-trivia-games', [TriviaGameController::class, 'showForm'])->name('triviaGame.form');
    Route::post('/trivia-game', [TriviaGameController::class, 'playGame'])->name('triviaGame.play');
    Route::get('/trivia-game/result/{game}', [TriviaGameController::class, 'showResult'])->name('triviaGame.result');
    
    
     Route::get('/games/sure555-spin-wheel', [TriviaGameController::class, 'showspins'])->name('spin.form');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-math-challenge', [MathChallengeController::class, 'showForm'])->name('mathGame.form');
    Route::post('/math-game', [MathChallengeController::class, 'playGamemath'])->name('math.play');
    Route::get('/mathgame/result/{game}', [MathChallengeController::class, 'showResult'])->name('mathGame.result');

    // Route::get('/math-game/result/{game}', [MathChallengeController::class, 'showResult'])->name('mathGame.result');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-footbal-quiz', [FootballController::class, 'showForm'])->name('football.form');
    Route::post('/football-game', [FootballController::class, 'playGamemath'])->name('football.play');
    Route::get('/footballgame/result/{game}', [FootballController::class, 'showResult'])->name('football.result');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-history-quiz', [HistoryController::class, 'showForm'])->name('history.form');
    Route::post('/history-game', [HistoryController::class, 'playGamemath'])->name('history.play');
    Route::get('/history-game/result/{game}', [HistoryController::class, 'showResult'])->name('historyGame.result');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-bible-quiz', [BibleController::class, 'showForm'])->name('bible.form');
    Route::post('/bible-game', [BibleController::class, 'playGamemath'])->name('bible.play');
    Route::get('/bible-game/result/{game}', [BibleController::class, 'showResult'])->name('bibleGame.result');
});



// Routes for treasure hunts
Route::middleware(['auth'])->group(function () {
Route::get('/games/sure555-treasure-hunt', [TreasureHuntController::class, 'index'])->name('treasure-hunts.index');
Route::get('/treasure-hunt/{id}', [TreasureHuntController::class, 'show'])->name('treasure-hunt.show');
Route::post('/treasure-hunt/{id}/submit-clue', [TreasureHuntController::class, 'submitClue'])->name('treasure-hunt.submitClue');
Route::get('/user-progress/{userId}', [TreasureHuntController::class, 'userProgress'])->name('treasure-hunt.userProgress');
Route::post('/treasure-hunt/{id}/solve', [TreasureHuntController::class, 'solveClue'])->name('treasure-hunt.solve');
});


Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-dice-games', [SpellingBeeController::class, 'index']);
    
     Route::get('/games/sure555-spelling-bees', [SpellingBeeController::class, 'index1']);
     
       Route::get('/games/sure555-interactive-stories', [SpellingBeeController::class, 'index2']);
       
         Route::get('/games/sure555-word-search-puzzle', [SpellingBeeController::class, 'index3']);
         
           
         Route::get('/games/sure555-typing-speed-challenge', [SpellingBeeController::class, 'index4']);
           
         Route::get('/games/sure555-color-matching-game', [SpellingBeeController::class, 'index5']);

});



// Route::middleware(['auth'])->group(function () {
//     Route::get('/games/sure555-spelling-bees', [SpellingBeeController::class, 'showForm'])->name('mathGame.form');
//     Route::post('/spell-game', [SpellingBeeController::class, 'playspell'])->name('spell.play');
//     Route::get('/math-game/result/{game}', [SpellingBeeController::class, 'showResult'])->name('spell.result');

Route::middleware(['auth'])->group(function () {
    Route::get('/games/sure555-science-quiz', [ScienceController::class, 'showForm'])->name('science.form');
    Route::post('/science-game', [ScienceController::class, 'playGamemath'])->name('science.play');
    Route::get('/science-game/result/{game}', [ScienceController::class, 'showResult'])->name('science.result');
});







use App\Http\Controllers\Auth\VerificationController;

Route::get('/email/verify', [VerificationController::class, 'show'])
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.resend');


// routes/web.php



Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe');
// routes/web.php

Route::middleware('auth')->group(function () {
    Route::get('/betting', [BettingController::class, 'index'])->name('betting.index');
    Route::post('/bet/place', [BettingController::class, 'placeBet'])->name('betting.place');
    Route::get('/bet/results/{match_id}', [BettingController::class, 'results'])->name('bet.results');
    
    // Admin routes, restricted to logged-in users
    Route::middleware('auth')->group(function () {
        Route::get('/admin/bets', [BettingController::class, 'viewBets'])->name('admin.bets');
        Route::post('/admin/matches/{match}/process', [BettingController::class, 'processBets'])->name('admin.matches.process');
    });
});



// Route::get('/admin', [AdminController::class, 'index'])->middleware('role:admin,superadmin');
// Route::get('/superadmin', [AdminController::class, 'index'])->middleware('role:superadmin');



Route::get('/auth/google/redirect', [GoogleOAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleOAuthController::class, 'handleGoogleCallback'])->name('google.callback');



Route::get('/game/race', [GameController::class, 'showRace'])->name('game.race');
Route::get('/sure555/game', [GameController::class, 'all'])->name('games');







Route::post('/getusers/{id}/add-money', [AdminController::class, 'addMoney'])->name('users.addMoney');
Route::post('/getusers/{id}/remove-money', [UserController::class, 'removeMoney'])->name('users.removeMoney');
Route::post('/getusers/{id}/send-mail', [UserController::class, 'sendMail'])->name('getusers.sendMail');
Route::post('/getusers/{id}/approve-transaction', [AdminController::class, 'approveTransaction'])->name('users.approveTransaction');

Route::get('/getusers', [UserController::class, 'index'])->name('users.index');
Route::get('/getusers/{id}', [UserController::class, 'show'])->name('users.show');





Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-hall-of-fame', [HallOfFameController::class, 'index'])->name('hall_of_fame.index');
   Route::get('/hall-of-fame/start', [HallOfFameController::class, 'startGame'])->name('hall_of_fame.start');
Route::post('/hall-of-fame/submit', [HallOfFameController::class, 'submitGame'])->name('hall_of_fame.submitGame');
Route::get('/results/{gameId}', [HallOfFameController::class, 'showResults'])->name('hall_of_fame.results');



// Route for displaying the payment form
Route::post('/pay/credit-card', [CreditCardController::class, 'pay'])->name('flutterwave.pay');

// Callback route to handle Flutterwave payment response
Route::get('/payment/callback', [CreditCardController::class, 'callback'])->name('flutterwave.callback');

});








Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-football-nicknames', [NicknameController::class, 'index'])->name('hall_of_fame.index');
   Route::get('/nicknames-of-fame/start', [NicknameController::class, 'startGame'])->name('nicknames_of_fame.start');
Route::post('/nicknames-of-fame/submit', [NicknameController::class, 'submitGame'])->name('nicknames_of_fame.submitGame');
Route::get('/nicknames/{gameId}', [NicknameController::class, 'showResults'])->name('nicknames_of_fame.results');

});








Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-game-rules-quiz', [RulesController::class, 'index'])->name('hall_of_rules.index');
   Route::get('/rules-of-fame/start', [RulesController::class, 'startGame'])->name('rules_of_fame.start');
Route::post('/rules-of-fame/submit', [RulesController::class, 'submitGame'])->name('rules_of_fame.submitGame');
Route::get('/rules/{gameId}', [RulesController::class, 'showResults'])->name('rule_of_fame.results');

});




Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-football-jersey-number-quiz', [JerseyController::class, 'index'])->name('hall_of_jersey.index');
   Route::get('/jersey-of-fame/start', [JerseyController::class, 'startGame'])->name('jersey_of_fame.start');
Route::post('/jersey-of-fame/submit', [JerseyController::class, 'submitGame'])->name('jersey_of_fame.submitGame');
Route::get('/jersey/{gameId}', [JerseyController::class, 'showResults'])->name('jersey_of_fame.results');

});



Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-english-language-quiz', [EnglishController::class, 'index'])->name('hall_of_jersey.index');
   Route::get('/english-of-fame/start', [EnglishController::class, 'startGame'])->name('english_of_fame.start');
Route::post('/english-of-fame/submit', [EnglishController::class, 'submitGame'])->name('english_of_fame.submitGame');
Route::get('/english/{gameId}', [EnglishController::class, 'showResults'])->name('english_of_fame.results');

});




Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-government-quiz', [GovController::class, 'index'])->name('gov_of_jersey.index');
   Route::get('/gov-of-fame/start', [GovController::class, 'startGame'])->name('gov_of_fame.start');
Route::post('/gov-of-fame/submit', [GovController::class, 'submitGame'])->name('gov_of_fame.submitGame');
Route::get('/gov/{gameId}', [GovController::class, 'showResults'])->name('gov_of_fame.results');

});




Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-literature-language-quiz', [LitController::class, 'index'])->name('lit_of_jersey.index');
   Route::get('/lit-of-fame/start', [LitController::class, 'startGame'])->name('lit_of_fame.start');
Route::post('/lit-of-fame/submit', [LitController::class, 'submitGame'])->name('lit_of_fame.submitGame');
Route::get('/lit/{gameId}', [LitController::class, 'showResults'])->name('lit_of_fame.results');

});



Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-waec-quiz', [WaecController::class, 'index'])->name('waec_of_jersey.index');
   Route::get('/waec-of-fame/start', [WaecController::class, 'startGame'])->name('waec_of_fame.start');
Route::post('/waec-of-fame/submit', [WaecController::class, 'submitGame'])->name('waec_of_fame.submitGame');
Route::get('/waec/{gameId}', [WaecController::class, 'showResults'])->name('waec_of_fame.results');

});



Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-neco-quiz', [FrenchController::class, 'index'])->name('french_of_jersey.index');
   Route::get('/french-of-fame/start', [FrenchController::class, 'startGame'])->name('french_of_fame.start');
Route::post('/french-of-fame/submit', [FrenchController::class, 'submitGame'])->name('french_of_fame.submitGame');
Route::get('/french/{gameId}', [FrenchController::class, 'showResults'])->name('french_of_fame.results');

});





Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-proverb-challenge-quiz', [ProController::class, 'index'])->name('pro_of_jersey.index');
   Route::get('/pro-of-fame/start', [ProController::class, 'startGame'])->name('pro_of_fame.start');
Route::post('/pro-of-fame/submit', [ProController::class, 'submitGame'])->name('pro_of_fame.submitGame');
Route::get('/pro/{gameId}', [ProController::class, 'showResults'])->name('pro_of_fame.results');

});



Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-biology-quiz', [BioController::class, 'index'])->name('pro_of_jersey.index');
   Route::get('/bio-of-fame/start', [BioController::class, 'startGame'])->name('bio_of_fame.start');
Route::post('/bio-of-fame/submit', [BioController::class, 'submitGame'])->name('bio_of_fame.submitGame');
Route::get('/bio/{gameId}', [BioController::class, 'showResults'])->name('bio_of_fame.results');

});


Route::middleware('auth')->group(function () {
    Route::get('/games/sure555-nigeria-culture-quiz', [CulController::class, 'index'])->name('cul_of_jersey.index');
   Route::get('/cul-of-fame/start', [CulController::class, 'startGame'])->name('cul_of_fame.start');
Route::post('/cul-of-fame/submit', [CulController::class, 'submitGame'])->name('cul_of_fame.submitGame');
Route::get('/cul/{gameId}', [CulController::class, 'showResults'])->name('cul_of_fame.results');





Route::get('/transferwallet', [TransferController::class, 'transferwallet'])->name('wallet.transferwallet');

Route::post('/transfer', [TransferController::class, 'transfer'])->name('wallet.transfer');

});










Route::middleware('auth')->group(function () {
    Route::get('/kyc/create', [KycVerificationController::class, 'create'])->name('kyc.create');
    Route::post('/kyc/store', [KycVerificationController::class, 'store'])->name('kyc.store');
    Route::get('/kyc/check', [KycVerificationController::class, 'index'])->name('kyc.index');
    Route::put('/kyc/{kycVerification}', [KycVerificationController::class, 'update'])->name('kyc.update');
    
Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
});






Route::get('/fetch-latest-earnings', [InvestmentController::class, 'fetchLatestEarnings']);





Route::get('/community', [CommunityChatController::class, 'index'])->name('community.chat');
Route::post('/community-chat', [CommunityChatController::class, 'store'])->name('community.chat.store');
Route::get('/community-chat/refresh', [CommunityChatController::class, 'refresh'])->name('community.chat.refresh');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware(['verified']);
