<?php

use App\Http\Controllers\Admin\CareController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DontWeDoController;
use App\Http\Controllers\Admin\FqController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\HonorController;
use App\Http\Controllers\Admin\HonorObjectiveController;
use App\Http\Controllers\Admin\HonorSystemController;
use App\Http\Controllers\Admin\LikeController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\UserAlertController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ApprovalController;
use App\Http\Controllers\Auth\UserProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Auth::routes(['verify' => true]);

Route::get('email/approval', [ApprovalController::class, 'show'])->name('approval.notice');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'verified', 'approved']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Permissions
    Route::resource('permissions', PermissionController::class, ['except' => ['store', 'update', 'destroy']]);

    // Roles
    Route::resource('roles', RoleController::class, ['except' => ['store', 'update', 'destroy']]);

    // Users
    Route::resource('users', UserController::class, ['except' => ['store', 'update', 'destroy']]);

    // Slider
    Route::post('sliders/media', [SliderController::class, 'storeMedia'])->name('sliders.storeMedia');
    Route::resource('sliders', SliderController::class, ['except' => ['store', 'update', 'destroy']]);

    // Care
    Route::post('cares/media', [CareController::class, 'storeMedia'])->name('cares.storeMedia');
    Route::resource('cares', CareController::class, ['except' => ['store', 'update', 'destroy']]);

    // User Alert
    Route::get('user-alerts/seen', [UserAlertController::class, 'seen'])->name('user-alerts.seen');
    Route::resource('user-alerts', UserAlertController::class, ['except' => ['store', 'update', 'destroy']]);

    // Offer
    Route::post('offers/media', [OfferController::class, 'storeMedia'])->name('offers.storeMedia');
    Route::resource('offers', OfferController::class, ['except' => ['store', 'update', 'destroy']]);

    // Story
    Route::post('stories/media', [StoryController::class, 'storeMedia'])->name('stories.storeMedia');
    Route::resource('stories', StoryController::class, ['except' => ['store', 'update', 'destroy']]);

    // Category
    Route::resource('categories', CategoryController::class, ['except' => ['store', 'update', 'destroy']]);

    // Honor
    Route::resource('honors', HonorController::class, ['except' => ['store', 'update', 'destroy']]);

    // Honor Objective
    Route::post('honor-objectives/media', [HonorObjectiveController::class, 'storeMedia'])->name('honor-objectives.storeMedia');
    Route::resource('honor-objectives', HonorObjectiveController::class, ['except' => ['store', 'update', 'destroy']]);

    // Honor System
    Route::resource('honor-systems', HonorSystemController::class, ['except' => ['store', 'update', 'destroy']]);

    // Fq
    Route::resource('fqs', FqController::class, ['except' => ['store', 'update', 'destroy']]);

    // Contact
    Route::resource('contacts', ContactController::class, ['except' => ['store', 'update', 'destroy']]);

    // Comment
    Route::resource('comments', CommentController::class, ['except' => ['store', 'update', 'destroy']]);

    // Likes
    Route::resource('likes', LikeController::class, ['except' => ['store', 'update', 'destroy']]);

    // Setting
    Route::post('settings/media', [SettingController::class, 'storeMedia'])->name('settings.storeMedia');
    Route::resource('settings', SettingController::class, ['except' => ['store', 'update', 'destroy', 'create', 'show']]);

    // Dont We Do
    Route::post('dont-we-dos/media', [DontWeDoController::class, 'storeMedia'])->name('dont-we-dos.storeMedia');
    Route::resource('dont-we-dos', DontWeDoController::class, ['except' => ['store', 'update', 'destroy']]);

    // Messages
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('messages/inbox', [MessageController::class, 'inbox'])->name('messages.inbox');
    Route::get('messages/outbox', [MessageController::class, 'outbox'])->name('messages.outbox');
    Route::get('messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::get('messages/{conversation}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('messages/{conversation}', [MessageController::class, 'update'])->name('messages.update');
    Route::post('messages/{conversation}/destroy', [MessageController::class, 'destroy'])->name('messages.destroy');
});

Route::group(['prefix' => 'profile', 'as' => 'profile.', 'middleware' => ['auth']], function () {
    if (file_exists(app_path('Http/Controllers/Auth/UserProfileController.php'))) {
        Route::get('/', [UserProfileController::class, 'show'])->name('show');
    }
});
