<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\BalanceController;
use App\Http\Controllers\User\PlatformNotificationController as UserPlatformNotificationController;
use App\Http\Controllers\User\MinerController;
use App\Http\Controllers\User\MiningLevelController;
use App\Http\Controllers\User\BoostController;
use App\Http\Controllers\User\ProMembershipController;
use App\Http\Controllers\User\ReferralController;
use App\Http\Controllers\User\SectionController;
use App\Http\Controllers\User\LuckyDrawController;
use App\Http\Controllers\User\StreakController;
use App\Http\Controllers\User\CryptoPaymentController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PlatformNotificationController as AdminPlatformNotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing.app');
})->name('landing.home');

/*
|--------------------------------------------------------------------------
| App Download (APK landing page)
|--------------------------------------------------------------------------
*/
Route::get('/download', function () {
    return redirect()->to('/download.html');
})->name('app.download');

/*
|--------------------------------------------------------------------------
| PWA Manifest & Service Worker with Proxy Headers
|--------------------------------------------------------------------------
*/
Route::post('/api/pwa-telemetry', function (\Illuminate\Http\Request $request) {
    $raw = file_get_contents('php://input') ?: json_encode($request->all());
    \Illuminate\Support\Facades\Log::info('MOBILE_PWA_TELEMETRY: ' . $raw);
    return response()->json(['ok' => true]);
});

Route::get('/manifest.json', function () {
    return response()->file(public_path('manifest.json'), [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
        'ngrok-skip-browser-warning' => 'true',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

Route::get('/sw.js', function () {
    return response()->file(public_path('sw.js'), [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Service-Worker-Allowed' => '/',
        'ngrok-skip-browser-warning' => 'true',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

Route::get('/icons/{filename}', function ($filename) {
    $path = public_path('icons/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    $mime = str_ends_with($filename, '.ico') ? 'image/x-icon' : 'image/png';
    return response()->file($path, [
        'Content-Type' => $mime,
        'ngrok-skip-browser-warning' => 'true',
        'Access-Control-Allow-Origin' => '*',
        'Cache-Control' => 'public, max-age=604800, immutable',
    ]);
})->where('filename', '[A-Za-z0-9\-\._]+');



/*
|--------------------------------------------------------------------------
| Auth (email manual)
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::view('/privacy-policy', 'legal.privacy-policy')->name('privacy');
Route::view('/terms-and-conditions', 'legal.terms')->name('terms');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

/*
| Google login UI stub (no keys yet)
*/
Route::get('/auth/google', function () {
    return redirect()->route('login')->with('error', 'Google login keys not configured yet.');
});

// PayGate.to calls this URL with HTTP GET after a payment is received.
Route::get('/api/paygate/callback', [CryptoPaymentController::class, 'ipn'])
    ->middleware('throttle:60,1')
    ->name('user.crypto.ipn');

/*
|--------------------------------------------------------------------------
| User area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user.active'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/user/balance', [BalanceController::class, 'show'])->name('user.balance');
    Route::get('/user/notifications', [UserPlatformNotificationController::class, 'index'])->name('user.notifications');
    Route::get('/user/monthly-streak/history', [MiningLevelController::class, 'history'])->name('user.monthly-streak.history');
    Route::get('/user/monthly-streak', [MiningLevelController::class, 'index'])->name('user.monthly-streak');
    Route::post('/user/monthly-streak/claim', [MiningLevelController::class, 'claim'])->name('user.monthly-streak.claim');
    Route::redirect('/user/level-up', '/user/monthly-streak')->name('user.level-up');
    Route::post('/user/level-up/claim', [MiningLevelController::class, 'claim'])->name('user.level-up.claim');
    Route::post('/user/miner/start', [MinerController::class, 'start'])->name('user.miner.start');
    Route::get('/user/miner/status', [MinerController::class, 'status'])->name('user.miner.status');
    Route::get('/user/miner/history', [MinerController::class, 'history'])->name('user.miner.history');

    Route::get('/user/boost', [BoostController::class, 'index'])->name('user.boost');
    Route::get('/user/boost/speed', [BoostController::class, 'speedBoosters'])->name('user.boost.speed');
    Route::get('/user/boost/speed/history', [BoostController::class, 'speedBoosterHistory'])->name('user.boost.speed.history');
    Route::get('/user/boost/time', [BoostController::class, 'timeBoosters'])->name('user.boost.time');
    Route::get('/user/boost/time/history', [BoostController::class, 'timeBoosterHistory'])->name('user.boost.time.history');
    Route::post('/user/boost/purchase', [BoostController::class, 'purchase'])->name('user.boost.purchase');
    Route::get('/user/more/pro-membership', [ProMembershipController::class, 'index'])->name('user.pro-membership');
    Route::get('/user/more/pro-membership/history', [ProMembershipController::class, 'history'])->name('user.pro-membership.history');
    Route::post('/user/more/pro-membership/purchase', [ProMembershipController::class, 'purchase'])->name('user.pro-membership.purchase');

    // bottom navigation pages
    Route::get('/user/refer', [ReferralController::class, 'index'])->name('user.refer');
    Route::get('/user/more', [SectionController::class, 'more'])->name('user.more');
    Route::get('/user/collab/projects', [SectionController::class, 'collabProjects'])->name('user.collab.projects');
    Route::get('/user/collab', [SectionController::class, 'collabProjects'])->name('user.collab');
    Route::get('/user/collab/now', [SectionController::class, 'collab'])->name('user.collab.now');
    Route::get('/user/collab/history', [SectionController::class, 'collabHistory'])->name('user.collab.history');
    Route::post('/user/collab', [SectionController::class, 'submitCollab'])->name('user.collab.submit');

    // "more" subpages
    Route::get('/user/more/ads', [SectionController::class, 'ads'])->name('user.ads');
    Route::get('/user/more/ads/history', [SectionController::class, 'adHistory'])->name('user.ads.history');
    Route::get('/user/more/ads/{ad}', [SectionController::class, 'showAd'])->name('user.ads.view');
    Route::post('/user/more/ads/{ad}/complete', [SectionController::class, 'completeAd'])->name('user.ads.complete');
    Route::get('/user/more/ads/special/{specialAd}', [SectionController::class, 'showSpecialAd'])->name('user.ads.special.view');
    Route::post('/user/more/ads/special/{specialAd}/complete', [SectionController::class, 'completeSpecialAd'])->name('user.ads.special.complete');
    Route::get('/user/more/promotion', [SectionController::class, 'promotion'])->name('user.more.promotion');
    Route::get('/user/more/promotion/history', [SectionController::class, 'promotionHistory'])->name('user.more.promotion.history');
    Route::post('/user/more/promotion/create-payment', [SectionController::class, 'promotionCreatePayment'])->name('user.promotion.create-payment');
    Route::post('/user/more/promotion/confirm-payment', [SectionController::class, 'promotionConfirmPayment'])->name('user.promotion.confirm-payment');
    Route::get('/user/more/social', [SectionController::class, 'social'])->name('user.more.social');
    Route::get('/user/weekly-streak', [StreakController::class, 'index'])->name('user.weekly-streak');
    Route::get('/user/weekly-streak/history', [StreakController::class, 'history'])->name('user.weekly-streak.history');
    Route::redirect('/user/more/streak', '/user/weekly-streak')->name('user.weekly-streak.legacy');
    Route::post('/user/streak/checkin', [StreakController::class, 'checkin'])->name('user.streak.checkin');
    Route::post('/user/streak/claim-weekly-bonus', [StreakController::class, 'claimWeeklyBonus'])->name('user.streak.claim-weekly-bonus');
    Route::get('/user/more/team-challenge', [SectionController::class, 'teamChallenge']);
    Route::get('/user/more/daily-checkin', [SectionController::class, 'dailyCheckIn']);
    Route::get('/user/more/exchange/history', [SectionController::class, 'tokenTransferHistory'])->name('user.exchange.history');
    Route::get('/user/more/exchange', [SectionController::class, 'exchangers'])->name('user.exchange');
    Route::get('/user/more/traders', [SectionController::class, 'middleMan'])->name('user.traders');
    Route::redirect('/user/more/exchangers/history', '/user/more/exchange/history')->name('user.exchangers.history');
    Route::redirect('/user/more/exchangers', '/user/more/exchange')->name('user.exchangers');
    Route::redirect('/user/more/exchanger', '/user/more/traders')->name('user.exchanger');
    Route::post('/user/more/exchanger/apply', [SectionController::class, 'applyMiddleMan'])->name('user.exchanger.apply');
    Route::post('/user/more/exchanger/applications/{application}/payment', [SectionController::class, 'retryMiddleManPayment'])->name('user.exchanger.payment.retry');
    Route::post('/user/more/exchanger/bids', [SectionController::class, 'addMiddleManBid'])->name('user.exchanger.bids.store');
    Route::get('/user/more/middle-man', fn () => redirect()->route('user.traders', request()->query()))->name('user.middle-man.legacy');
    Route::post('/user/more/middle-man/apply', [SectionController::class, 'applyMiddleMan']);
    Route::post('/user/more/middle-man/bids', [SectionController::class, 'addMiddleManBid']);
    Route::get('/user/more/profile', [SectionController::class, 'exchangerProfile'])->name('user.exchanger-profile');
    Route::put('/user/more/profile/name', [SectionController::class, 'updateAccountName'])->name('user.exchanger-profile.name.update');
    Route::put('/user/more/profile/password', [SectionController::class, 'updateAccountPassword'])->name('user.exchanger-profile.password.update');
    Route::put('/user/more/profile', [SectionController::class, 'updateExchangerProfile'])->name('user.exchanger-profile.update');
    Route::post('/user/more/profile/bids', [SectionController::class, 'storeExchangeBid'])->name('user.exchanger-profile.bids.store');
    Route::delete('/user/more/profile/bids/{bid}', [SectionController::class, 'removeExchangeBid'])->name('user.exchanger-profile.bids.destroy');
    Route::get('/user/more/token-exchange', [SectionController::class, 'tokenExchange'])->name('user.token-exchange');
    Route::post('/user/more/token-exchange', [SectionController::class, 'sendTokens'])->name('user.token-exchange.send');
    // Lucky Draw
    Route::get('/user/more/lucky-draw', [LuckyDrawController::class, 'index'])->name('user.lucky-draw');
    Route::get('/user/more/lucky-draw/history', [LuckyDrawController::class, 'history'])->name('user.lucky-draw.history');
    Route::get('/user/more/lucky-draw/my-history', [LuckyDrawController::class, 'myHistory'])->name('user.lucky-draw.my-history');
    Route::get('/user/more/lucky-draw/information', [LuckyDrawController::class, 'information'])->name('user.lucky-draw.information');
    Route::get('/user/more/lucky-draw/winners', fn () => redirect()->route('user.lucky-draw.history'))->name('user.lucky-draw.winners');
    Route::post('/user/lucky-draw/join', [LuckyDrawController::class, 'join'])->name('user.lucky-draw.join');
    Route::post('/user/lucky-draw/open', [LuckyDrawController::class, 'openBox'])->name('user.lucky-draw.open');

Route::get('/user/more/extra', [SectionController::class, 'extra']);

    // Crypto Payment Gateway
    Route::get('/user/deposit', [CryptoPaymentController::class, 'deposit'])->name('user.crypto.deposit');
    Route::post('/user/crypto/pay', [CryptoPaymentController::class, 'pay'])->name('user.crypto.pay');
    Route::post('/user/crypto/confirm', [CryptoPaymentController::class, 'confirm'])->name('user.crypto.confirm');
    Route::get('/user/crypto/history', [CryptoPaymentController::class, 'history'])->name('user.crypto.history');
});

// ----------------------------
// Admin

// Admin guest routes (no auth required)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'show'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.post');
});

// Admin authenticated routes
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [AdminPlatformNotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications', [AdminPlatformNotificationController::class, 'store'])->name('notifications.store');
    Route::delete('/notifications/{notification}', [AdminPlatformNotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/speed-boosters-history', [AdminDashboardController::class, 'speedBoosterHistory'])->name('speed-booster-history');
    Route::get('/time-booster-history', [AdminDashboardController::class, 'timeBoosterHistory'])->name('time-booster-history');
    Route::get('/pro-membership-history', [AdminDashboardController::class, 'proMemberships'])->name('pro-membership-history');
    Route::get('/exchange-history', [AdminDashboardController::class, 'exchangeHistory'])->name('exchange-history');
    Route::get('/exchanger-requests', [AdminDashboardController::class, 'exchangerRequests'])->name('exchanger-requests');
    Route::get('/exchanger-requests/{application}/documents/{document}', [AdminDashboardController::class, 'exchangerDocument'])->name('exchanger-requests.documents.show');
    Route::patch('/exchanger-requests/{application}', [AdminDashboardController::class, 'updateExchangerRequest'])->name('exchanger-requests.update');
    Route::get('/verified-exchangers', [AdminDashboardController::class, 'exchangers'])->name('verified-exchangers');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/manage', [AdminUserController::class, 'manage'])->name('users.manage');
    Route::put('/users/{user}/manage/account', [AdminUserController::class, 'updateAccount'])->name('users.account.update');
    Route::patch('/users/{user}/manage/status', [AdminUserController::class, 'updateStatus'])->name('users.status.update');
    Route::post('/users/{user}/points', [AdminUserController::class, 'updatePoints'])->name('users.points');
    Route::get('/monthly-streak', [AdminDashboardController::class, 'levelUpHistory'])->name('level-up-history');
    Route::get('/weekly-streak', [AdminDashboardController::class, 'weeklyStreakHistory'])->name('weekly-streak');
    Route::get('/task-token-history', [AdminDashboardController::class, 'taskTokenHistory'])->name('task-token-history');
    Route::get('/added-token-history', [AdminDashboardController::class, 'addedTokenHistory'])->name('added-token-history');
    Route::get('/subtracted-token-history', [AdminDashboardController::class, 'subtractedTokenHistory'])->name('subtracted-token-history');
// Lucky Draw admin
    Route::get('/lucky-draws', [AdminDashboardController::class, 'luckyDraws'])->name('lucky-draws');
    Route::get('/lucky-draw-winners', [AdminDashboardController::class, 'luckyDrawWinnersHistory'])->name('lucky-draw-winners');
        // No change applied here; inspect the exact lucky draw route area before adding the manual fallback route.
        Route::get('/lucky-draw-participants-history', [AdminDashboardController::class, 'luckyDrawInvestmentHistory'])->name('lucky-draw-participants-history');
    Route::get('/paid-promotion-requests', [AdminDashboardController::class, 'paidPromotions'])->name('paid-promotion-requests');
    Route::get('/paid-promotion-requests/{promotion}', [AdminDashboardController::class, 'paidPromotionDetails'])->name('paid-promotion-requests.show');
    Route::patch('/paid-promotion-requests/{promotion}/complete', [AdminDashboardController::class, 'completePaidPromotion'])->name('paid-promotion-requests.complete');
    Route::get('/paid-promotion-history', [AdminDashboardController::class, 'paidPromotionHistory'])->name('paid-promotion-history');
    Route::get('/lucky-draws/{id}', [AdminDashboardController::class, 'luckyDrawDetail'])->name('lucky-draw-detail');
    Route::get('/lucky-draws/{draw}/participants', [AdminDashboardController::class, 'luckyDrawParticipants'])->name('lucky-draw-participants');
    Route::get('/lucky-draws/{draw}/winners', [AdminDashboardController::class, 'luckyDrawWinners'])->name('lucky-draw-winners-detail');
    Route::post('/lucky-draws/{draw}/run-now', [AdminDashboardController::class, 'runLuckyDrawNow'])->name('lucky-draw-run-now');

    // Task administration
    Route::get('/add-tasks', [AdminDashboardController::class, 'ads'])->name('add-tasks');
    Route::post('/add-tasks', [AdminDashboardController::class, 'storeAd'])->name('add-tasks.store');
    Route::patch('/add-tasks/{ad}/status', [AdminDashboardController::class, 'updateAdStatus'])->name('add-tasks.status');
    Route::get('/task-history', [AdminDashboardController::class, 'taskHistory'])->name('task-history');
    Route::redirect('/ads', '/admin/add-tasks')->name('ads');
    Route::post('/ads/store', [AdminDashboardController::class, 'storeAd'])->name('ads.store');
    Route::get('/special-ads', [AdminDashboardController::class, 'specialAds'])->name('special-ads');
    Route::post('/special-ads', [AdminDashboardController::class, 'storeSpecialAd'])->name('special-ads.store');
    Route::get('/collab-requests', [AdminDashboardController::class, 'collabRequests'])->name('collab-requests');
    Route::get('/collab-requests/{project}', [AdminDashboardController::class, 'collabRequestDetails'])->name('collab-requests.show');
    Route::patch('/collab-requests/{project}', [AdminDashboardController::class, 'updateCollabRequest'])->name('collab-requests.update');
    Route::get('/collab-history', [AdminDashboardController::class, 'collabHistory'])->name('collab-history');
    Route::get('/add-collab', [AdminDashboardController::class, 'addCollab'])->name('add-collab');
    Route::post('/add-collab', [AdminDashboardController::class, 'storeCollab'])->name('add-collab.store');
    Route::get('/added-collab-history', [AdminDashboardController::class, 'addedCollabHistory'])->name('added-collab-history');

    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// if user is already logged in, go to dashboard
Route::get('/go-dashboard', function () {
    return Auth::check() ? redirect()->route('user.dashboard') : redirect()->route('login');
});
