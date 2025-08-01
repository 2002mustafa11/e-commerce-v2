<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\FavoriteProductController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ProductReviewController;
use App\Http\Controllers\Auth\PhoneVerificationController;

Route::middleware(['auth'])->group(function () {
    Route::get('/verify-phone', [PhoneVerificationController::class, 'show'])->name('phone.verification.notice');
    Route::post('/verify-phone', [PhoneVerificationController::class, 'verify'])->name('phone.verify');
    Route::post('/verify-phone/resend', [PhoneVerificationController::class, 'resend'])->name('phone.resend');
});

use App\Models\User; // تأكد من أن المسار صحيح (Model أو Models)
use App\Models\Order;
use App\Notifications\InvoicePaid; // استيراد كلاس الإشعار

Route::get('/user/notify', function() {
    try {
        // البحث عن المستخدم مع التحقق من وجوده
        $user = User::find(23);
        $order = Order::find(28);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // إرسال الإشعار
        $user->notify(new InvoicePaid($order));
        return view('welcome');
        // return redirect()->route('Home')->with([
        //         'success' => true,
        //         'message' => 'Notification sent successfully'
        //     ]);
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Notification sent successfully'
        // ]);


    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error sending notification: ' . $e->getMessage()
        ], 500);
    }
})->name('user.notify');
Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store'])
    ->name('product.review.store');
Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/shop', [ProductController::class, 'shop'])->name('product.shop');
Route::get('/detail/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::middleware('auth')->group(function () {
    Route::resource('favorites', FavoriteProductController::class)->except(['create', 'edit', 'update']);
});


Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('add/{productId}', [CartController::class, 'add'])->name('add');
    Route::post('update/{rowId}', [CartController::class, 'update'])->name('update');
    Route::get('remove/{rowId}', [CartController::class, 'remove'])->name('remove');
    Route::get('destroy', [CartController::class, 'destroy'])->name('destroy');
});


Route::middleware('auth')->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'showCheckout'])->name('form');
    Route::post('/', [CheckoutController::class, 'placeOrder'])->name('place');
    Route::get('/thank-you', [CheckoutController::class, 'thankYou'])->name('thankyou');
});

Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function () {
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    // Route::get('orders/{order}/track', [OrderController::class, 'track'])->name('orders.track');
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::match(['GET','POST'],'/payment/callback', [PaymentController::class, 'paymobCallback'])->name('payment.callback');
// Route::post('/payment/callback', [PaymentController::class, 'paymobCallback'])->name('payment.callback');


require_once 'admin.php';