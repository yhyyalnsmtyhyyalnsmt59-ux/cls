<?php
// routes/api.php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Api\RatingController;

// Routes عامة (لا تحتاج توكن)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Routes محمية (تحتاج توكن صحيح)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // يمكنك إضافة أي Route أخرى محمية هنا، مثلاً:
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
Route::get('/test', function() {
    return response()->json(['message' => 'API is working']);
});

use App\Http\Controllers\Api\ImageController;
// مسارات الصور
Route::prefix('images')->group(function () {
    // رفع صورة واحدة
    Route::post('/upload', [ImageController::class, 'upload']);

    // رفع عدة صور
    Route::post('/upload-multiple', [ImageController::class, 'uploadMultiple']);

    // عرض جميع الصور
    Route::get('/', [ImageController::class, 'index']);

    // عرض صورة محددة
    Route::get('/{id}', [ImageController::class, 'show']);

    // حذف صورة
    Route::delete('/{id}', [ImageController::class, 'destroy']);

    // الحصول على صور حسب الكيان
    Route::get('/entity/{type}/{id}', [ImageController::class, 'getByEntity']);
});


Route::post('/password/forgot', [ForgotPasswordController::class, 'sendResetCode']); // طلب رابط إعادة التعيين
Route::post('/password/reset', [ForgotPasswordController::class, 'resetPassword']); // طلب رابط إعادة التعيين
Route::post('/verifyResetCode', [ForgotPasswordController::class, 'verifyResetCode']); // تنفيذ إعادة التعيين


Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');




Route::prefix('auth')->group(function () {
    // Routes العامة (بدون توكن)
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    // Routes المحمية (تتطلب توكن)

});
Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutFromAllDevices']);
        Route::post('/logout-device', [AuthController::class, 'logoutFromSpecificDevice']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/add_rating', [RatingController::class, 'addRating']);

    });

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::get('/home', [HomeController::class, 'home']);



Route::get('/search', [SearchController::class, 'globalSearch']);


Route::get('/list_events', [HomeController::class, 'list_events']);

Route::get('/land_marks_by_category', [HomeController::class, 'land_marks_by_category']);

Route::get('/landmark_details', [HomeController::class, 'landmark_details']);


// إضافة تقييم

// جلب التقييمات
Route::get('/ratings', [RatingController::class, 'getRatings']);

// تحديث تقييم (يتطلب تسجيل دخول)
Route::put('/ratings/{id}', [RatingController::class, 'updateRating'])->middleware('auth:sanctum');

// حذف تقييم (يتطلب تسجيل دخول)
Route::delete('/ratings/{id}', [RatingController::class, 'deleteRating'])->middleware('auth:sanctum');

Route::get('/login', function () {
    return response()->json(['message' => 'Please login first'], 401);
})->name('login');
