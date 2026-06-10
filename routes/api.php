<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AmenityController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPaymentController;
use App\Http\Controllers\EventImageController;
use App\Http\Controllers\EventTypeController;
use App\Http\Controllers\GalleryCategoryController;
use App\Http\Controllers\GalleryItemController;
use App\Http\Controllers\InquireController;
use App\Http\Controllers\PackageFeatureController;
use App\Http\Controllers\PackageImageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\TeamMemberController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('amenities', AmenityController::class);
Route::apiResource('blog-posts', BlogPostController::class);
Route::apiResource('booking',BookingController::class);
Route::apiResource('booking-payment',BookingPaymentController::class);
Route::apiResource('events', EventController::class);
Route::apiResource('event-image',EventImageController::class);
Route::apiResource('event-type',EventTypeController::class);
Route::apiResource('faq', FaqController::class);
Route::apiResource('gallery-category', GalleryCategoryController::class);
Route::apiResource('gallery-item', GalleryItemController::class);
Route::apiResource('inquire', InquireController::class);
Route::apiResource('packages', PackageController::class);
Route::apiResource('package-feature', PackageFeatureController::class);
Route::apiResource('package-image', PackageImageController::class);
Route::apiResource('reviews', ReviewController::class);
Route::apiResource('site-settings', SiteSettingController::class);
Route::apiResource('team-members', TeamMemberController::class);

