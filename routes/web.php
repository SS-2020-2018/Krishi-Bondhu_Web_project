<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Farmer\DashboardController as FarmerDashboardController;
use App\Http\Controllers\Farmer\CropController as FarmerCropController;
use App\Http\Controllers\Farmer\CalendarController;
use App\Http\Controllers\Farmer\DiseaseController as FarmerDiseaseController;
use App\Http\Controllers\Farmer\FertilizerController as FarmerFertilizerController;
use App\Http\Controllers\Farmer\TipController as FarmerTipController;
use App\Http\Controllers\Farmer\MarketPriceController as FarmerMarketPriceController;
use App\Http\Controllers\Farmer\WeatherController;
use App\Http\Controllers\Farmer\QuestionController as FarmerQuestionController;
use App\Http\Controllers\Farmer\ContactController as FarmerContactController;
use App\Http\Controllers\Farmer\FeedbackController as FarmerFeedbackController;
use App\Http\Controllers\Farmer\NotificationController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FarmerController as AdminFarmerController;
use App\Http\Controllers\Admin\CropController as AdminCropController;
use App\Http\Controllers\Admin\DiseaseController as AdminDiseaseController;
use App\Http\Controllers\Admin\FertilizerController as AdminFertilizerController;
use App\Http\Controllers\Admin\TipController as AdminTipController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\MarketPriceController as AdminMarketPriceController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/tips', [HomeController::class, 'tips'])->name('public.tips');
Route::get('/diseases', [HomeController::class, 'diseases'])->name('public.diseases');
Route::get('/diseases/{disease}', [HomeController::class, 'diseaseShow'])->name('public.diseases.show');
Route::get('/news', [HomeController::class, 'news'])->name('public.news');
Route::get('/news/{news}', [HomeController::class, 'newsShow'])->name('public.news.show');
Route::get('/contact', [HomeController::class, 'contact'])->name('public.contact');
Route::get('/search', [SearchController::class, 'index'])->name('search');

/*
|--------------------------------------------------------------------------
| Guest Only (Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'update'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Shared Authenticated Routes (both roles)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});

/*
|--------------------------------------------------------------------------
| Farmer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:farmer'])->prefix('farmer')->name('farmer.')->group(function () {
    Route::get('/dashboard', [FarmerDashboardController::class, 'index'])->name('dashboard');

    Route::resource('crops', FarmerCropController::class);

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');
    Route::put('/calendar/{task}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('/calendar/{task}', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    Route::get('/diseases', [FarmerDiseaseController::class, 'index'])->name('diseases.index');
    Route::get('/diseases/{disease}', [FarmerDiseaseController::class, 'show'])->name('diseases.show');

    Route::get('/fertilizers', [FarmerFertilizerController::class, 'index'])->name('fertilizers.index');

    Route::get('/tips', [FarmerTipController::class, 'index'])->name('tips.index');
    Route::post('/tips/{tip}/like', [FarmerTipController::class, 'like'])->name('tips.like');
    Route::post('/tips/{tip}/save', [FarmerTipController::class, 'save'])->name('tips.save');
    Route::get('/tips/saved', [FarmerTipController::class, 'saved'])->name('tips.saved');

    Route::get('/market-prices', [FarmerMarketPriceController::class, 'index'])->name('market-prices.index');

    Route::get('/weather', [WeatherController::class, 'index'])->name('weather.index');

    Route::resource('questions', FarmerQuestionController::class)->except(['edit', 'update']);
    Route::post('/questions/{question}/answers', [FarmerQuestionController::class, 'answer'])->name('questions.answer');
    Route::post('/answers/{answer}/like', [FarmerQuestionController::class, 'likeAnswer'])->name('answers.like');

    Route::get('/contact-officer', [FarmerContactController::class, 'index'])->name('contact.index');
    Route::post('/contact-officer', [FarmerContactController::class, 'store'])->name('contact.store');
    Route::get('/contact-officer/{contact}', [FarmerContactController::class, 'show'])->name('contact.show');
    Route::post('/contact-officer/{contact}/reply', [FarmerContactController::class, 'reply'])->name('contact.reply');

    Route::get('/feedback', [FarmerFeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FarmerFeedbackController::class, 'store'])->name('feedback.store');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('farmers', AdminFarmerController::class)->except(['create', 'store']);
    Route::resource('crops', AdminCropController::class)->only(['index', 'show', 'destroy']);
    Route::resource('diseases', AdminDiseaseController::class);
    Route::resource('fertilizers', AdminFertilizerController::class);
    Route::resource('tips', AdminTipController::class);
    Route::resource('news', AdminNewsController::class);
    Route::resource('market-prices', AdminMarketPriceController::class);

    Route::get('/questions', [AdminQuestionController::class, 'index'])->name('questions.index');
    Route::post('/questions/{question}/answers', [AdminQuestionController::class, 'answer'])->name('questions.answer');
    Route::delete('/questions/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');

    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::post('/contacts/{contact}/reply', [AdminContactController::class, 'reply'])->name('contacts.reply');

    Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');
});
