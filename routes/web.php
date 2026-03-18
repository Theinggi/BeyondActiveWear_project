<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

//Prdoucts
Route::get('/Theinggi', [ProductController::class, 'newProduct'])->name('home');
Route::get('/Theinggi/product', [ProductController::class, 'showProduct'])->name('product');
Route::get('/Theinggi/search', [ProductController::class, 'searchProduct'])->name('search');
Route::post('/Theinggi/search', [ProductController::class, 'searchProduct'])->name('search');
Route::get('/Theinggi/cartlist', [ProductController::class, 'cartList'])->name('cartList');
Route::get('/Theinggi/detail/{id}', [ProductController::class, 'detailProduct'])->name('detail');
Route::post('/Theinggi/cartlist/{id}', [ProductController::class, 'addToCart'])->name('cart');
Route::get('/Theinggi/cartlist/{id}/{qty}', [ProductController::class, 'increase'])->name('increase');
Route::get('/Theinggi/cartlistIn/{id}/{qty}', [ProductController::class, 'decrease'])->name('decrease');
Route::get('/Theinggi/cartlist/{id}', [ProductController::class, 'remove'])->name('remove');
Route::post('/Theinggi/checkout/{total}', [ProductController::class, 'checkOut'])->name('checkOut');
Route::post('/Theinggi/currentOrder', [ProductController::class, 'currentOrder'])->name('currentPost');
Route::get('/Theinggi/currentorder', [ProductController::class, 'getOrder'])->name('currentOrder');
Route::get('/Theinggi/order', [ProductController::class, 'orderHistory'])->name('order');


//User
Route::get('/Theinggi/register', [UserController::class, 'register'])->name('register');
Route::post('/Theinggi/register', [UserController::class, 'registerPost'])->name('registerPost');
Route::get('/Theinggi/login', [UserController::class, 'login'])->name('login');
Route::post('/Theinggi/login', [UserController::class, 'loginPost'])->name('login.Post');
Route::get('/Theinggi/contactus', [UserController::class, 'contactMessage'])->name('contact');
Route::post('/Theinggi/contactus', [UserController::class, 'saveMessage'])->name('user.Message');
Route::get('/Theinggi/logout', [UserController::class, 'logout'])->name('user.logout');
Route::get('/Theinggi/review', [UserController::class, 'reviews'])->name('ourreview');
Route::post('/Theinggi/review', [UserController::class, 'saveReview'])->name('saveReview');
Route::get('/Theinggi/deliveyandreturns', [UserController::class, 'delivery'])->name('savedelivery');
Route::get('/Theinggi/privacyandpolicy', [UserController::class, 'privacy'])->name('saveprivacy');





//Admin Login
Route::get('/admin', [AdminController::class, 'index'])->name('index');
Route::post('/admin', [AdminController::class, 'indexPost'])->name('indexPost');

//Admin Pannel
Route::middleware([Admin::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/order', [AdminController::class, 'order'])->name('adminorder');
    Route::get('/admin/adminproduct', [AdminController::class, 'Product'])->name('adminproduct');
    Route::get('/admin/newproduct', [AdminController::class, 'addProduct'])->name('add');
    Route::get('/admin/searchproduct', [AdminController::class, 'searchProduct'])->name('adminsearch');
    Route::get('/admin/customer', [AdminController::class, 'customer'])->name('customer');
    Route::get('/admin/saleList', [AdminController::class, 'sale'])->name('sale');
    Route::get('/admin/message', [AdminController::class, 'message'])->name('message');
    Route::get('/admin/message/{msg_id}', [AdminController::class, 'messageDelete'])->name('message.Delete');
    Route::get('/admin/account', [AdminController::class, 'account'])->name('account');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('profile');
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/delete/{pid}', [AdminController::class, 'delete'])->name('deleteP');
    Route::get('/admin/edit/{pid}/{detailId}', [AdminController::class, 'edit'])->name('edit');
    Route::post('/admin/product/{pid}/{detailId}', [AdminController::class, 'update'])->name('update');
    Route::post('/admin/add', [AdminController::class, 'saveProduct'])->name('saveProduct');
    Route::get('/admin/order/{order_id}', [AdminController::class, 'changeStatus'])->name('status');
    Route::get('/admin/customer/{user_id}', [AdminController::class, 'userDelete'])->name('delete');
    Route::get('/admin/addDetail', [AdminController::class,'newColor'])->name('newColor');
    Route::post('/admin/addDetail', [AdminController::class,'saveDetail'])->name('saveDetail');
    Route::post('/admin/Account', [AdminController::class,'createAccount'])->name('create');
    Route::post('/admin/profile', [AdminController::class,'profileUpdate'])->name('updateProfile');
   
   
});