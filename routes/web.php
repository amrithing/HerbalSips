<?php
use App\Http\Controllers\{AuthController, CartController, CheckoutController, ProfileController, ShopController};
use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home']);
Route::get('/products', [ShopController::class, 'products']);
Route::get('/products/{product}', [ShopController::class, 'show']);
Route::view('/about', 'pages.about');
Route::view('/contact', 'pages.contact');
Route::post('/newsletter', function (\Illuminate\Http\Request $r) {
    $r->validate(['email' => 'required|email']);
    return back()->with('ok', 'Thank you for subscribing to Herbal Sips.');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{product}', [CartController::class, 'add']);
    Route::patch('/cart/{item}', [CartController::class, 'update']);
    Route::delete('/cart/{item}', [CartController::class, 'remove']);
    Route::get('/wishlist', [CartController::class, 'wishlist']);
    Route::post('/wishlist/{product}', [CartController::class, 'toggleWish']);
    Route::get('/checkout', [CheckoutController::class, 'show']);
    Route::post('/checkout', [CheckoutController::class, 'place']);
    Route::get('/payment/esewa/success', [CheckoutController::class, 'esewaSuccess'])->name('esewa.success');
    Route::get('/payment/esewa/failure', [CheckoutController::class, 'esewaFailure'])->name('esewa.failure');
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
});

Route::middleware(['auth', IsAdmin::class])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard']);
    Route::get('/products', [AdminController::class, 'products']);
    Route::get('/products/create', [AdminController::class, 'productForm']);
    Route::post('/products', [AdminController::class, 'productSave']);
    Route::get('/products/{product}/edit', [AdminController::class, 'productForm']);
    Route::put('/products/{product}', [AdminController::class, 'productSave']);
    Route::delete('/products/{product}', [AdminController::class, 'productDelete']);
    Route::get('/categories', [AdminController::class, 'categories']);
    Route::post('/categories', [AdminController::class, 'categorySave']);
    Route::delete('/categories/{category}', [AdminController::class, 'categoryDelete']);
    Route::get('/orders', [AdminController::class, 'orders']);
    Route::patch('/orders/{order}', [AdminController::class, 'orderUpdate']);
    Route::get('/users', [AdminController::class, 'users']);
});
