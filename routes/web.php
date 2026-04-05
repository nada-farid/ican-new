<?php
Route::group(['as' => 'frontend.'], function () {
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/about', 'HomeController@about')->name('about');
    Route::get('/projects', 'ProjectController@projects')->name('projects');
    Route::get('/project/{project}', 'ProjectController@project')->name('project');
    Route::get('/news', 'NewController@news')->name('news');
    Route::get('/new/{new}', 'NewController@new')->name('new');
    Route::get('/services', 'ServiceController@services')->name('services');
    Route::get('/service/{service}', 'ServiceController@service')->name('service');
    Route::get('/career/{job_id?}', 'CareerController@career')->name('career');
    Route::post('/career/store', 'CareerController@store')->name('career.store');
    Route::get('/jobs', 'CareerController@jobs')->name('jobs');
    Route::get('/faq', 'FaqController@faq')->name('faq');
    Route::get('/contact', 'ContactUsController@contact')->name('contact');
    Route::post('/contact/store', 'ContactUsController@store')->name('contact.store');
    Route::get('/honored', 'HonorController@honored')->name('honored');
    Route::get('community', 'StoryController@community')->name('community');
    Route::get('stories', 'StoryController@stories')->name('stories');
    Route::get('story/{story}', 'StoryController@story')->name('story');
    Route::get('/clear-cache', 'HomeController@cache');

    Route::middleware(['auth'])->group(function () {
        Route::get('/account', 'AccountController@show')->name('account');
        Route::post('/account/story', 'AccountController@storeStory')->name('account.story.store');
        Route::post('/account/contact', 'AccountController@storeContact')->name('account.contact');

        Route::post('story/{story}/like', 'StoryInteractionController@toggleLike')->name('story.like');
        Route::post('story/{story}/comment', 'StoryInteractionController@storeComment')->name('story.comment');
        Route::post('story/{story}/share', 'StoryInteractionController@toggleShare')->name('story.share');
    });
});

Route::get('/change-language/{language}', function ($language) {
    if (in_array($language, ['ar', 'en'])) { 
        session()->put('language', $language);
    }
    return redirect()->back();
})->name('change.language');

