<?php

use App\Http\Controllers\CheckAdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SanphamController;

Route::get('/index', [HomeController::class, 'index']);

Route::get('/', [HomeController::class, 'index']);

Route::get('/product', function () {
    return view('user.pages.product');
});
Route::get('/login', function () {
    return view('user.pages.login');
});
Route::get('/typo', function () {
    return view('user.pages.typo');
});
Route::get('/contact', function () {
    return view('user.pages.contact');
});
Route::get('/checkout', function () {
    return view('user.pages.checkout');
});
Route::get('/account', function () {
    return view('user.pages.account');
});
Route::get('/single', function () {
    return view('user.pages.single');
});



//Route admin
Route::get('/ad', function () {
    return view('admin.home.admin');
});
Route::get('/login', function () {
    return view('admin.pages.login');
});

Route::get('/login', function () {
    return view('admin.pages.login');
})->name('login');


// Thêm sản phẩm (hiển thị form)
Route::get('/admin/sanpham/create', [SanphamController::class, 'create'])->name('sanpham.create');

// Lưu sản phẩm (xử lý form)
Route::post('/admin/sanpham/store', [SanPhamController::class, 'store'])->name('sanpham.store');



// Xử lý form đăng nhập (POST)
Route::post('/login', [CheckAdminController::class, 'login'])->name('login.post');

// Trang dashboard sau khi đăng nhập thành công
Route::get('/admin/dashboard', function () {
    return view('admin.pages.dashboard');
})->name('admin.dashboard');

//add product
Route::get('/addproduct', function () {
    return view('admin.pages.addproduct');
});



Route::post('/login', [CheckAdminController::class, 'login'])->name('login.post');

// Route::get('/test-ip', function (Illuminate\Http\Request $request) {
//     return "IP của bạn là: " . $request->attributes->get('client_ip');
// })->middleware('log.ip');

// Route::get('/admin/login', [CheckAdminController::class, 'showLogin'])->name('admin.login');
// Route::post('/admin/login', [CheckAdminController::class, 'login'])->name('admin.login.post');

// Route::middleware(['auth'])->group(function () {
//     Route::get('/admin/dashboard', [CheckAdminController::class, 'dashboard'])->name('admin.dashboard');
// });
//Route::get('/user',[UserController::class, 'show']);