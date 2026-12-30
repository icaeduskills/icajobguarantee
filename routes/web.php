<?php

use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;
use Spatie\Sitemap\SitemapGenerator;

Auth::routes(['register' => false]);

Route::get('/queue-work', function (\Illuminate\Http\Request $request) {
    $secret = env('CRON_SECRET');
    if (empty($secret) || $request->query('token') !== $secret) {
        abort(403, 'Unauthorized queue token.');
    }
    Artisan::call('queue:work', ['--stop-when-empty' => true]);
    return response('Queue processed.', 200);
});

Route::get('/schedule-run', function (\Illuminate\Http\Request $request) {
    $secret = env('CRON_SECRET');
    if (empty($secret) || $request->query('token') !== $secret) {
        abort(403, 'Unauthorized cron token.');
    }
    Artisan::call('schedule:run');
    return response('Schedule executed.', 200);
});

Route::any('/index/pip-mail', [App\Http\Controllers\IndexController::class, 'pipMail'])->name('pip-mail');

Route::group(['prefix' => 'api', 'namespace' => 'Api'], function () {
    Route::get('/setting/{key}', [App\Http\Controllers\ApiController::class, 'setting'])->name('api-setting');
    Route::get('/states', [App\Http\Controllers\ApiController::class, 'states'])->name('api-states');
    Route::get('/cities/{state}', [App\Http\Controllers\ApiController::class, 'cities'])->name('api-cities');
    Route::post('/insert-franchise-lead', [App\Http\Controllers\ApiController::class, 'insertFranchiseLead'])->name('insert-franchise-lead');
    Route::post('/send-otp', [App\Http\Controllers\ApiController::class, 'sendOtp'])->name('send-otp');
    Route::get('/franchise-lead-capture-to-crm/{lead_id}', [App\Http\Controllers\ApiController::class, 'franchiseLeadCaptureToCrm'])->name('franchise-lead-capture-to-crm');
    Route::post('/get-walkin-leads', [App\Http\Controllers\ApiController::class, 'getWalkinLeads'])->name('get-walkin-leads');
    Route::get('/centers', [App\Http\Controllers\ApiController::class, 'centers'])->name('get-centers');
});

Route::group(['prefix' => 'administrator', 'namespace' => 'Admin'], function () {
    Route::get('/login', [App\Http\Controllers\Administrator\AdminAuthController::class, 'login'])->name('admin-login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('verify-login');
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForgotPasswordForm'])->name('admin-password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'resetPassword'])->name('password.update');

    Route::group(['middleware' => ['auth', 'admin.access']], function () {
        Route::get('/', [App\Http\Controllers\Administrator\IndexController::class, 'index'])->name('admin-dashboard');
        Route::get('/dashboard', [App\Http\Controllers\Administrator\IndexController::class, 'index'])->name('dashboard');
        Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('administrator-logout');
        Route::post('/duplicator', [App\Http\Controllers\Administrator\IndexController::class, 'duplicator'])->name('admin-duplicator');
        Route::get('/clear-cache', function () {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            return redirect()->back()->with('message', 'Cache cleared successfully!');
        })->name('admin-clear-cache');
        Route::get('/linkstorage', function () {
            Artisan::call('storage:link');
            return redirect()->back()->with('message', 'Storage linked successfully!');
        })->name('admin-link-storage');

        //Users
        Route::get('/user/{mail}', [App\Http\Controllers\Administrator\UserController::class, 'view'])->name('admin-view-user');

        //Menus
        Route::get('/menus', [App\Http\Controllers\Administrator\MenuController::class, 'index'])->name('admin-menus');
        Route::get('/add-menu', [App\Http\Controllers\Administrator\MenuController::class, 'add'])->name('admin-add-menu');
        Route::post('/create-menu', [App\Http\Controllers\Administrator\MenuController::class, 'create'])->name('admin-create-menu');
        Route::get('/view-menu/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'show'])->name('admin-view-menu');
        Route::put('/update-menu', [App\Http\Controllers\Administrator\MenuController::class, 'update'])->name('admin-update-menu');
        Route::delete('/delete-menu', [App\Http\Controllers\Administrator\MenuController::class, 'delete'])->name('admin-delete-menu');
        Route::get('/menu-builder/{id}', [App\Http\Controllers\Administrator\MenuController::class, 'builder'])->name('admin-menu-builder');

        //Menu Items
        Route::post('/create-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'create'])->name('admin-create-menu-item');
        Route::put('/update-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'update'])->name('admin-update-menu-item');
        Route::delete('/delete-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'delete'])->name('admin-delete-menu-item');
        Route::post('/order-menu-item', [App\Http\Controllers\Administrator\MenuItemController::class, 'order'])->name('admin-order-menu-item');

        //Page
        Route::get('/pages', [App\Http\Controllers\Administrator\PageController::class, 'index'])->name('admin-pages');
        Route::get('/trash-pages', [App\Http\Controllers\Administrator\PageController::class, 'trash'])->name('admin-trash-pages');
        Route::get('/add-page', [App\Http\Controllers\Administrator\PageController::class, 'Add'])->name('admin-add-page');
        Route::get('/view-page/{uuid}', [App\Http\Controllers\Administrator\PageController::class, 'show'])->name('admin-view-page');
        Route::post('/create-page', [App\Http\Controllers\Administrator\PageController::class, 'create'])->name('admin-create-page');
        Route::put('/update-page', [App\Http\Controllers\Administrator\PageController::class, 'update'])->name('admin-update-page');
        Route::delete('/delete-page', [App\Http\Controllers\Administrator\PageController::class, 'delete'])->name('admin-delete-page');
        Route::put('/restore-page', [App\Http\Controllers\Administrator\PageController::class, 'restore'])->name('admin-restore-page');
        Route::put('/restore-all-page', [App\Http\Controllers\Administrator\PageController::class, 'restoreAll'])->name('admin-restore-all-page');


        //AdPage
        Route::get('/ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'index'])->name('admin-ad-pages');
        Route::get('/trash-ad-pages', [App\Http\Controllers\Administrator\AdPageController::class, 'trash'])->name('admin-trash-ad-pages');
        Route::get('/add-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'Add'])->name('admin-add-ad-page');
        Route::get('/view-ad-page/{uuid}', [App\Http\Controllers\Administrator\AdPageController::class, 'show'])->name('admin-ad-view-page');
        Route::post('/create-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'create'])->name('admin-create-ad-page');
        Route::put('/update-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'update'])->name('admin-update-ad-page');
        Route::delete('/delete-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'delete'])->name('admin-delete-ad-page');
        Route::put('/restore-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'restore'])->name('admin-restore-ad-page');
        Route::put('/restore-all-ad-page', [App\Http\Controllers\Administrator\AdPageController::class, 'restoreAll'])->name('admin-restore-all-ad-page');

        //Lam Page
        Route::get('/lam-page', [App\Http\Controllers\Administrator\LamController::class, 'index'])->name('admin-lam-pages');
        Route::get('/trash-lam-pages', [App\Http\Controllers\Administrator\LamController::class, 'trash'])->name('admin-trash-lam-pages');
        Route::get('/add-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'Add'])->name('admin-add-lam-page');
        Route::get('/view-lam-page/{uuid}', [App\Http\Controllers\Administrator\LamController::class, 'show'])->name('admin-lam-view-page');
        Route::post('/create-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'create'])->name('admin-create-lam-page');
        Route::put('/update-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'update'])->name('admin-update-lam-page');
        Route::delete('/delete-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'delete'])->name('admin-delete-lam-page');
        Route::put('/restore-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'restore'])->name('admin-restore-lam-page');
        Route::put('/restore-all-lam-page', [App\Http\Controllers\Administrator\LamController::class, 'restoreAll'])->name('admin-restore-all-lam-page');


        Route::get('/affiliate-users', [App\Http\Controllers\Administrator\AffiliateController::class, 'users'])->name('admin-affiliate-users');
        Route::get('/add-affiliate-user', [App\Http\Controllers\Administrator\AffiliateController::class, 'addUser'])->name('admin-add-affiliate-user');
        Route::get('/view-affiliate-user/{id}', [App\Http\Controllers\Administrator\AffiliateController::class, 'showUser'])->name('admin-view-affiliate-user');
        Route::post('/save-affiliate-user', [App\Http\Controllers\Administrator\AffiliateController::class, 'saveUser'])->name('admin-save-affiliate-user');

        Route::get('/change-affiliate-user-status/{id}', [App\Http\Controllers\Administrator\AffiliateController::class, 'ChangeUserStatus'])->name('admin-change-affiliate-user-status');
        //Route::get('/delete-affiliate-user/{id}', [App\Http\Controllers\Administrator\AffiliateController::class, 'deleteUser'])->name('admin-delete-affiliate-user');

        Route::get('/enquires', [App\Http\Controllers\Administrator\EnquiryController::class, 'index'])->name('admin-enquires');
        Route::get('/enquiry/{id}', [App\Http\Controllers\Administrator\EnquiryController::class, 'show'])->name('admin-enquiry');
        Route::get('/generate-enquiry-form', [App\Http\Controllers\Administrator\EnquiryController::class, 'createForm'])->name('admin-generate-enquiry-form');

        //Leads
        Route::get('/leads', [App\Http\Controllers\Administrator\LeadController::class, 'index'])->name('admin-leads');
        Route::get('/job-fair-leads', [App\Http\Controllers\Administrator\LeadController::class, 'jobFairLeads'])->name('admin-job-fair-leads');
        Route::get('/franchise-leads', [App\Http\Controllers\Administrator\LeadController::class, 'franchiseLeads'])->name('admin-franchise-leads');

        //Lead Refer
        Route::get('/lead-refer', [App\Http\Controllers\Administrator\LeadReferController::class, 'index'])->name('admin-lead-refer');
        Route::get('/transfar-lead', [App\Http\Controllers\Administrator\LeadReferController::class, 'add'])->name('admin-transfar-lead');
        Route::post('/send-lead', [App\Http\Controllers\Administrator\LeadReferController::class, 'send'])->name('admin-send-lead');
        Route::get('/upload-leads', [App\Http\Controllers\Administrator\LeadReferController::class, 'uploadLead'])->name('admin-upload-leads');
        Route::get('/update-lead-status/{id}', [App\Http\Controllers\Administrator\LeadReferController::class, 'updateLeadStatus'])->name('admin-update-lead-status');
        //Route::get('/export-lead-csv', [App\Http\Controllers\Administrator\LeadReferController::class, 'exportLeadCsv'])->name('admin-export-lead-csv');

        //Courses
        Route::get('/courses', [App\Http\Controllers\Administrator\CourseController::class, 'index'])->name('admin-courses');
        Route::get('/trash-courses', [App\Http\Controllers\Administrator\CourseController::class, 'trash'])->name('admin-trash-courses');
        Route::get('/add-course', [App\Http\Controllers\Administrator\CourseController::class, 'Add'])->name('admin-add-course');
        Route::get('/view-course/{uuid}', [App\Http\Controllers\Administrator\CourseController::class, 'show'])->name('admin-view-course');
        Route::post('/save-course', [App\Http\Controllers\Administrator\CourseController::class, 'save'])->name('admin-save-course');
        Route::post('/create-course', [App\Http\Controllers\Administrator\CourseController::class, 'create'])->name('admin-create-course');
        Route::put('/update-course', [App\Http\Controllers\Administrator\CourseController::class, 'update'])->name('admin-update-course');
        Route::delete('/delete-course', [App\Http\Controllers\Administrator\CourseController::class, 'delete'])->name('admin-delete-course');
        Route::get('/curriculum/{id}', [App\Http\Controllers\Administrator\CourseController::class, 'curriculum'])->name('admin-curriculum');
        Route::post('/save-curriculum', [App\Http\Controllers\Administrator\CourseController::class, 'saveCurriculum'])->name('admin-save-curriculum');
        Route::put('/restore-course', [App\Http\Controllers\Administrator\CourseController::class, 'restore'])->name('admin-restore-course');
        Route::put('/restore-all-course', [App\Http\Controllers\Administrator\CourseController::class, 'restoreAll'])->name('admin-restore-all-course');

        //Course Type
        Route::get('/course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'index'])->name('admin-course-type');
        Route::get('/trash-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'trash'])->name('admin-trash-course-type');
        Route::get('/add-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'add'])->name('admin-add-course-type');
        Route::get('/view-course-type/{uuid}', [App\Http\Controllers\Administrator\CourseTypeController::class, 'show'])->name('admin-view-course-type');
        Route::post('/save-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'save'])->name('admin-save-course-type');
        Route::post('/create-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'create'])->name('admin-create-course-type');
        Route::put('/update-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'update'])->name('admin-update-course-type');
        Route::delete('/delete-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'delete'])->name('admin-delete-course-type');
        Route::put('/restore-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'restore'])->name('admin-restore-course-type');
        Route::put('/restore-all-course-type', [App\Http\Controllers\Administrator\CourseTypeController::class, 'restoreAll'])->name('admin-restore-all-course-type');

        //Tags
        Route::get('/tags', [App\Http\Controllers\Administrator\TagController::class, 'index'])->name('admin-tags');
        Route::get('/trash-tags', [App\Http\Controllers\Administrator\TagController::class, 'trash'])->name('admin-trash-tags');
        Route::post('/get-tags', [App\Http\Controllers\Administrator\TagController::class, 'getTags'])->name('admin-tags');
        Route::get('/add-tag', [App\Http\Controllers\Administrator\TagController::class, 'Add'])->name('admin-add-tag'); 
        Route::get('/view-tag/{uuid}', [App\Http\Controllers\Administrator\TagController::class, 'show'])->name('admin-show-tag');
        Route::post('/create-tag', [App\Http\Controllers\Administrator\TagController::class, 'create'])->name('admin-create-tag');
        Route::put('/update-tag', [App\Http\Controllers\Administrator\TagController::class, 'update'])->name('admin-update-tag');
        Route::delete('/delete-tag', [App\Http\Controllers\Administrator\TagController::class, 'delete'])->name('admin-delete-tag');
        Route::put('/restore-tag', [App\Http\Controllers\Administrator\TagController::class, 'restore'])->name('admin-restore-tag');
        Route::put('/restore-all-tag', [App\Http\Controllers\Administrator\TagController::class, 'restoreAll'])->name('admin-restore-all-tag');

        //Centers
        Route::get('/centers', [App\Http\Controllers\Administrator\CenterController::class, 'index'])->name('admin-centers');
        Route::get('/trash-centers', [App\Http\Controllers\Administrator\CenterController::class, 'trash'])->name('admin-trash-centers');
        Route::get('/add-center', [App\Http\Controllers\Administrator\CenterController::class, 'add'])->name('admin-add-center');
        Route::get('/view-center/{id}', [App\Http\Controllers\Administrator\CenterController::class, 'show'])->name('admin-view-center');
        Route::post('/save-center', [App\Http\Controllers\Administrator\CenterController::class, 'create'])->name('admin-save-center');
        Route::put('/update-center', [App\Http\Controllers\Administrator\CenterController::class, 'update'])->name('admin-update-center');
        Route::post('/create-center', [App\Http\Controllers\Administrator\CenterController::class, 'create'])->name('admin-create-center');
        Route::put('/update-center', [App\Http\Controllers\Administrator\CenterController::class, 'update'])->name('admin-update-center');
        Route::delete('/delete-center', [App\Http\Controllers\Administrator\CenterController::class, 'delete'])->name('admin-delete-center');
        Route::put('/restore-center', [App\Http\Controllers\Administrator\CenterController::class, 'restore'])->name('admin-restore-center');
        Route::put('/restore-all-center', [App\Http\Controllers\Administrator\CenterController::class, 'restoreAll'])->name('admin-restore-all-center');
        Route::post('/get-city-by-state-id', [App\Http\Controllers\Administrator\CenterController::class, 'getCitiesByStateId'])->name('get-city-by-state-id');
        Route::get('/generate-pink-form/{id}', [App\Http\Controllers\Administrator\CenterController::class, 'generatePinkForm'])->name('admin-generate-pink-form');
        Route::get('/sync-google-reviews/{place_id}', [App\Http\Controllers\Administrator\CenterController::class, 'syncGoogleReviews'])->name('admin-sync-google-reviews');

        // Google Reviews & GMB Posts
        Route::get('/reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'index'])->name('admin-reviews');
        Route::get('/reviews/auth', [App\Http\Controllers\Administrator\ReviewController::class, 'auth'])->name('admin-google-auth');
        Route::get('/reviews/callback', [App\Http\Controllers\Administrator\ReviewController::class, 'callback'])->name('admin-google-callback');
        Route::get('/sync-reviews', [App\Http\Controllers\Administrator\ReviewController::class, 'syncReviews'])->name('admin-sync-reviews');
        Route::get('/reviews/sync-sheet', [App\Http\Controllers\Administrator\ReviewController::class, 'syncFromSheet'])->name('admin-sync-reviews-sheet');
        Route::get('/reviews/sync-location/{locationId}', [App\Http\Controllers\Administrator\ReviewController::class, 'syncLocation'])->name('admin-sync-location-reviews');
        Route::get('/sync-posts', [App\Http\Controllers\Administrator\ReviewController::class, 'syncPosts'])->name('admin-sync-posts');
        Route::get('/reviews/sync-posts/{locationId?}', [App\Http\Controllers\Administrator\ReviewController::class, 'syncPosts'])->name('admin-sync-posts-location');

        // Google My Business (GMB) Posts Management
        Route::get('/admin-gmb-posts', [App\Http\Controllers\Administrator\GmbPostController::class, 'index'])->name('admin-gmb-posts');
        Route::post('/admin-gmb-posts/bulk-draft', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft'])->name('admin-gmb-posts-bulk-draft');
        Route::post('/admin-bulk-post', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft'])->name('admin-bulk-post');
        Route::post('/admin-gmb-posts/bulk-publish', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkPublish'])->name('admin-gmb-posts-bulk-publish');
        Route::post('/admin-gmb-posts/bulk-action', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkAction'])->name('admin-gmb-posts-bulk-action');
        Route::match(['get', 'post', 'put'], '/admin-gmb-posts/update/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'update'])->name('admin-update-post');
        Route::match(['get', 'post'], '/admin-gmb-posts/toggle-status/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'togglePostStatus'])->name('admin-toggle-post-status');
        Route::match(['get', 'post'], '/admin-gmb-posts/publish-to-google/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'publishSingleToGoogle'])->name('admin-publish-post-to-google');
        Route::post('/admin-gmb-posts/process-scheduled', [App\Http\Controllers\Administrator\GmbPostController::class, 'processScheduledBatch'])->name('admin-gmb-posts-process-scheduled');
        Route::post('/admin-gmb-posts/cancel-schedule/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'cancelScheduledPost'])->name('admin-gmb-posts-cancel-schedule');
        Route::match(['get', 'post', 'delete'], '/admin-gmb-posts/delete/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'deletePost'])->name('admin-delete-post');

        // Post Schedulers CRUD
        Route::get('/post-schedulers', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'index'])->name('admin-post-schedulers');
        Route::get('/trash-post-schedulers', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'trash'])->name('admin-trash-post-schedulers');
        Route::get('/add-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'add'])->name('admin-add-post-scheduler');
        Route::get('/view-post-scheduler/{uuid}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'show'])->name('admin-view-post-scheduler');
        Route::post('/create-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'create'])->name('admin-create-post-scheduler');
        Route::put('/update-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'update'])->name('admin-update-post-scheduler');
        Route::delete('/delete-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'delete'])->name('admin-delete-post-scheduler');
        Route::put('/restore-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'restore'])->name('admin-restore-post-scheduler');
        Route::delete('/destroy-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'destroy'])->name('admin-destroy-post-scheduler');
        Route::get('/post-scheduler/analysis', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'analysis'])->name('admin-add-post-analysis');
        Route::post('/post-scheduler/analysis/metrics', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'updateMetrics'])->name('admin-post-scheduler-metrics');
        Route::post('/post-scheduler/analysis/sync', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'syncAnalytics'])->name('admin-post-scheduler-sync');
        Route::post('/post-scheduler/analysis/fetch-top-posts', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'fetchAiTopPosts'])->name('admin-post-scheduler-analysis-fetch');
        Route::get('/post-scheduler/competitor-analysis', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'competitorAnalysis'])->name('admin-post-scheduler-competitor-analysis');
        Route::post('/post-scheduler/competitor-analysis/analyze', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'runCompetitorAnalysis'])->name('admin-post-scheduler-competitor-analyze');
        Route::get('/post-scheduler/settings', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'settings'])->name('admin-post-scheduler-settings');
        Route::post('/post-scheduler/settings/save', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'saveSettings'])->name('admin-post-scheduler-settings-save');
        Route::get('/post-scheduler/settings/connect/{platform}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'connectSocial'])->name('admin-post-scheduler-connect');
        Route::get('/post-scheduler/settings/callback/{platform}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'socialCallback'])->name('admin-post-scheduler-callback');
        Route::post('/post-scheduler/settings/disconnect/{platform}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'disconnectSocial'])->name('admin-post-scheduler-disconnect');
        Route::post('/post-scheduler/settings/test/{platform}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'testSocialConnection'])->name('admin-post-scheduler-test');


        //Lam Centers
        Route::get('/lam-centers', [App\Http\Controllers\Administrator\LamCenterController::class, 'index'])->name('admin-lam-centers');
        Route::get('/add-lam-center', [App\Http\Controllers\Administrator\LamCenterController::class, 'add'])->name('admin-add-lam-center');
        Route::get('/view-lam-center/{id}', [App\Http\Controllers\Administrator\LamCenterController::class, 'show'])->name('admin-view-lam-center');
        Route::post('/save-lam-center', [App\Http\Controllers\Administrator\LamCenterController::class, 'save'])->name('admin-save-lam-center');
        Route::put('/update-lam-center', [App\Http\Controllers\Administrator\LamCenterController::class, 'update'])->name('admin-update-lam-center');
        Route::delete('/delete-lam-center', [App\Http\Controllers\Administrator\LamCenterController::class, 'delete'])->name('admin-delete-lam-center');

        //Buckets
        Route::get('/buckets', [App\Http\Controllers\Administrator\CenterBucketController::class, 'index'])->name('admin-buckets');
        Route::get('/add-bucket', [App\Http\Controllers\Administrator\CenterBucketController::class, 'add'])->name('admin-add-bucket');
        Route::get('/view-bucket/{id}', [App\Http\Controllers\Administrator\CenterBucketController::class, 'show'])->name('admin-view-bucket');
        Route::post('/save-bucket', [App\Http\Controllers\Administrator\CenterBucketController::class, 'save'])->name('admin-save-bucket');
        Route::match(['get', 'delete'], '/delete-bucket/{id}', [App\Http\Controllers\Administrator\CenterBucketController::class, 'delete'])->name('admin-delete-bucket');

        //Locations
        Route::get('/locations', [App\Http\Controllers\Administrator\LocationController::class, 'index'])->name('admin-locations');
        Route::get('/trash-locations', [App\Http\Controllers\Administrator\LocationController::class, 'trash'])->name('admin-trash-locations');
        Route::get('/add-location', [App\Http\Controllers\Administrator\LocationController::class, 'add'])->name('admin-add-location');
        Route::get('/view-location/{uuid}', [App\Http\Controllers\Administrator\LocationController::class, 'show'])->name('admin-view-location');
        Route::post('/create-location', [App\Http\Controllers\Administrator\LocationController::class, 'create'])->name('admin-create-location');
        Route::put('/update-location', [App\Http\Controllers\Administrator\LocationController::class, 'update'])->name('admin-update-location');
        Route::delete('/delete-location', [App\Http\Controllers\Administrator\LocationController::class, 'delete'])->name('admin-delete-location');
        Route::put('/restore-location', [App\Http\Controllers\Administrator\LocationController::class, 'restore'])->name('admin-restore-location');
        Route::put('/restore-all-location', [App\Http\Controllers\Administrator\LocationController::class, 'restoreAll'])->name('admin-restore-all-location');

        Route::get('/gallery/{center_id}', [App\Http\Controllers\Administrator\CenterController::class, 'gallery'])->name('admin-gallery');
        Route::post('/save-gallery', [App\Http\Controllers\Administrator\CenterController::class, 'saveGallery'])->name('admin-save-gallery');
        Route::get('/pincode/{uuid}', [App\Http\Controllers\Administrator\CenterController::class, 'pincode'])->name('admin-pincode');
        Route::post('/upload-pincode', [App\Http\Controllers\Administrator\CenterController::class, 'savePincode'])->name('admin-upload-pincode');

        //Pincodes Master List
        Route::get('/pincodes', [App\Http\Controllers\Administrator\PincodeController::class, 'index'])->name('admin-pincodes');
        Route::post('/create-pincode', [App\Http\Controllers\Administrator\PincodeController::class, 'create'])->name('admin-create-pincode');
        Route::put('/update-pincode', [App\Http\Controllers\Administrator\PincodeController::class, 'update'])->name('admin-update-pincode');
        Route::delete('/delete-pincode', [App\Http\Controllers\Administrator\PincodeController::class, 'delete'])->name('admin-delete-pincode');
        Route::post('/import-pincodes', [App\Http\Controllers\Administrator\PincodeController::class, 'import'])->name('admin-import-pincodes');

        // Media 
        Route::get('/media', [App\Http\Controllers\Administrator\MediaController::class, 'index'])->name('admin-media');
        Route::get('/view-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'view'])->name('admin-view-file');
        Route::post('/upload', [App\Http\Controllers\Administrator\MediaController::class, 'save'])->name('admin-save-media');
        Route::post('/save-file', [App\Http\Controllers\Administrator\MediaController::class, 'updateFile'])->name('admin-save-file');
        Route::match(['get', 'delete'], '/delete-file/{id}', [App\Http\Controllers\Administrator\MediaController::class, 'delete'])->name('admin-delete-job');
        Route::post('/search-media', [App\Http\Controllers\Administrator\MediaController::class, 'search'])->name('admin-search-media');

        //Testimonials
        Route::get('/testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'index'])->name('admin-testimonials');
        Route::get('/trash-testimonials', [App\Http\Controllers\Administrator\TestimonialController::class, 'trash'])->name('admin-trash-testimonials');
        Route::get('/add-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'add'])->name('admin-add-testimonial');
        Route::get('/view-testimonial/{uuid}', [App\Http\Controllers\Administrator\TestimonialController::class, 'show'])->name('admin-view-testimonial');
        Route::post('/create-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'create'])->name('admin-create-testimonial');
        Route::put('/update-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'update'])->name('admin-update-testimonial');
        Route::delete('/delete-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'delete'])->name('admin-delete-testimonial');
        Route::put('/restore-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restore'])->name('admin-restore-testimonial');
        Route::put('/restore-all-testimonial', [App\Http\Controllers\Administrator\TestimonialController::class, 'restoreAll'])->name('admin-restore-all-testimonial');

        //Placements
        Route::get('/placements', [App\Http\Controllers\Administrator\PlacementController::class, 'index'])->name('admin-placements');
        Route::get('/trash-placements', [App\Http\Controllers\Administrator\PlacementController::class, 'trash'])->name('admin-trash-placements');
        Route::get('/add-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'add'])->name('admin-add-placement');
        Route::get('/view-placement/{uuid}', [App\Http\Controllers\Administrator\PlacementController::class, 'show'])->name('admin-show-placement');
        Route::post('/create-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'create'])->name('admin-create-placement');
        Route::put('/update-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'update'])->name('admin-update-placement');
        Route::delete('/delete-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'delete'])->name('admin-delete-placement');
        Route::put('/restore-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restore'])->name('admin-restore-placement');
        Route::put('/restore-all-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'restoreAll'])->name('admin-restore-all-placement');
        Route::get('/import-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'import'])->name('admin-import-placement');
        Route::post('/upload-placement', [App\Http\Controllers\Administrator\PlacementController::class, 'upload'])->name('admin-upload-placement');

        //Faqs
        Route::get('/faqs', [App\Http\Controllers\Administrator\FaqController::class, 'index'])->name('admin-faqs');
        Route::get('/trash-faqs', [App\Http\Controllers\Administrator\FaqController::class, 'trash'])->name('admin-trash-faqs');
        Route::get('/add-faq', [App\Http\Controllers\Administrator\FaqController::class, 'add'])->name('admin-add-faq');
        Route::get('/view-faq/{uuid}', [App\Http\Controllers\Administrator\FaqController::class, 'show'])->name('admin-show-faq');
        Route::post('/create-faq', [App\Http\Controllers\Administrator\FaqController::class, 'create'])->name('admin-create-faq');
        Route::put('/update-faq', [App\Http\Controllers\Administrator\FaqController::class, 'update'])->name('admin-update-faq');
        Route::delete('/delete-faq', [App\Http\Controllers\Administrator\FaqController::class, 'delete'])->name('admin-delete-faq');
        Route::put('/restore-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restore'])->name('admin-restore-faq');
        Route::put('/restore-all-faq', [App\Http\Controllers\Administrator\FaqController::class, 'restoreAll'])->name('admin-restore-all-faq');

        //Faq Categories
        Route::get('/faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'index'])->name('admin-faq-categories');
        Route::get('/trash-faq-categories', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'trash'])->name('admin-trash-faq-categories');
        Route::get('/add-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'add'])->name('admin-add-faq-category');
        Route::get('/view-faq-category/{uuid}', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'show'])->name('admin-show-faq-category');
        Route::post('/create-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'create'])->name('admin-create-faq-category');
        Route::put('/update-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'update'])->name('admin-update-faq-category');
        Route::put('/restore-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restore'])->name('admin-restore-faq-category');
        Route::put('/restore-all-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'restoreAll'])->name('admin-restore-all-faq-category');
        Route::delete('/delete-faq-category', [App\Http\Controllers\Administrator\FaqCategoryController::class, 'delete'])->name('admin-delete-faq-category');

        //Recruiters
        Route::get('/recruiters', [App\Http\Controllers\Administrator\RecruiterController::class, 'index'])->name('admin-recruiters');
        Route::get('/trash-recruiters', [App\Http\Controllers\Administrator\FaqController::class, 'trash'])->name('admin-trash-recruiters');
        Route::get('/add-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'add'])->name('admin-add-recruiter');
        Route::get('/view-recruiter/{uuid}', [App\Http\Controllers\Administrator\RecruiterController::class, 'show'])->name('admin-view-recruiter');
        Route::post('/create-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'create'])->name('admin-create-recruiter');
        Route::put('/update-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'update'])->name('admin-update-recruiter');
        Route::delete('/delete-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'delete'])->name('admin-delete-recruiter');
        Route::delete('/delete-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'delete'])->name('admin-delete-recruiter');
        Route::put('/restore-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'restore'])->name('admin-restore-recruiter');
        Route::put('/restore-all-recruiter', [App\Http\Controllers\Administrator\RecruiterController::class, 'restoreAll'])->name('admin-restore-all-recruiter');

        //Brochure
        Route::get('/brochures', [App\Http\Controllers\Administrator\BrochureController::class, 'index'])->name('admin-brochures');
        Route::get('/add-brochure', [App\Http\Controllers\Administrator\BrochureController::class, 'add'])->name('add-brochure');
        Route::get('/view-brochure/{id}', [App\Http\Controllers\Administrator\BrochureController::class, 'show'])->name('admin-view-brochure');
        Route::post('/save-brochure', [App\Http\Controllers\Administrator\BrochureController::class, 'save'])->name('admin-save-brochure');
        //Route::get('/delete-brochure/{id}', [App\Http\Controllers\Administrator\BrochureController::class, 'delete'])->name('admin-delete-center');

        //Events
        Route::get('/events', [App\Http\Controllers\Administrator\EventController::class, 'index'])->name('admin-events');
        Route::get('/trash-events', [App\Http\Controllers\Administrator\EventController::class, 'trash'])->name('admin-trash-events');
        Route::get('/add-event', [App\Http\Controllers\Administrator\EventController::class, 'add'])->name('admin-add-event');
        Route::get('/view-event/{uuid}', [App\Http\Controllers\Administrator\EventController::class, 'show'])->name('admin-view-event');
        Route::post('/save-event', [App\Http\Controllers\Administrator\EventController::class, 'save'])->name('admin-save-event');
        Route::post('/create-event', [App\Http\Controllers\Administrator\EventController::class, 'create'])->name('admin-create-event');
        Route::put('/update-event', [App\Http\Controllers\Administrator\EventController::class, 'update'])->name('admin-update-event');
        Route::delete('/delete-event', [App\Http\Controllers\Administrator\EventController::class, 'delete'])->name('admin-delete-event');
        Route::put('/restore-event', [App\Http\Controllers\Administrator\EventController::class, 'restore'])->name('admin-restore-event');
        Route::put('/restore-all-event', [App\Http\Controllers\Administrator\EventController::class, 'restoreAll'])->name('admin-restore-all-events');

        //Event Type
        Route::get('/event-types', [App\Http\Controllers\Administrator\EventTypeController::class, 'index'])->name('admin-event-types');
        Route::get('/add-event-type', [App\Http\Controllers\Administrator\EventTypeController::class, 'Add'])->name('admin-add-event-type');
        Route::get('/view-event-type/{id}', [App\Http\Controllers\Administrator\EventTypeController::class, 'show'])->name('admin-view-event-type');
        Route::post('/save-event-type', [App\Http\Controllers\Administrator\EventTypeController::class, 'save'])->name('admin-save-event-type');
        //Route::get('/delete-event-type/{id}', [App\Http\Controllers\Administrator\EventTypeController::class, 'delete'])->name('admin-delete-event-type');

        //News
        Route::get('/news', [App\Http\Controllers\Administrator\NewsController::class, 'index'])->name('admin-news');
        Route::get('/add-news', [App\Http\Controllers\Administrator\NewsController::class, 'add'])->name('admin-add-new');
        Route::get('/view-news/{id}', [App\Http\Controllers\Administrator\NewsController::class, 'show'])->name('admin-view-new');
        Route::post('/save-news', [App\Http\Controllers\Administrator\NewsController::class, 'save'])->name('admin-save-new');

        //Contacts
        Route::get('/contacts', [App\Http\Controllers\Administrator\ContactController::class, 'index'])->name('admin-contacts');
        Route::get('/view-contact/{id}', [App\Http\Controllers\Administrator\ContactController::class, 'show'])->name('admin-view-contact');

        //Blogs
        Route::get('/blogs', [App\Http\Controllers\Administrator\BlogController::class, 'index'])->name('admin-blogs');
        Route::get('/sync-blogs', [App\Http\Controllers\Administrator\BlogController::class, 'sync'])->name('admin-sync-blogs');
        Route::get('/sync-blog-categories', [App\Http\Controllers\Administrator\BlogController::class, 'syncCategories'])->name('admin-sync-blog-categories');

        //Settings
        Route::get('/settings', [App\Http\Controllers\Administrator\SettingController::class, 'show'])->name('admin-settings');
        Route::post('/save-settings', [App\Http\Controllers\Administrator\SettingController::class, 'save'])->name('admin-save-settings');
        Route::post('/settings/ai-test', [App\Http\Controllers\Administrator\SettingController::class, 'testAiConnection'])->name('admin-settings-ai-test');

        // Chat with AI
        Route::get('/ai-chat', [App\Http\Controllers\Administrator\AiChatController::class, 'index'])->name('admin-ai-chat');
        Route::get('/ai-chat/session/{uuid}', [App\Http\Controllers\Administrator\AiChatController::class, 'showSession'])->name('admin-ai-chat-session');
        Route::post('/ai-chat/send', [App\Http\Controllers\Administrator\AiChatController::class, 'send'])->name('admin-ai-chat-send');
        Route::delete('/ai-chat/session/{uuid}', [App\Http\Controllers\Administrator\AiChatController::class, 'deleteSession'])->name('admin-ai-chat-delete');

        Route::get('/qrcode', [App\Http\Controllers\Administrator\SettingController::class, 'qrcode'])->name('admin-qrcode');
        Route::get('/generate-qrcode', [App\Http\Controllers\Administrator\SettingController::class, 'generateQrcode'])->name('admin-generate-qrcode');

        //Roles & Permissions
        Route::get('/roles', [App\Http\Controllers\Administrator\RoleController::class, 'index'])->name('admin-roles');
        Route::post('/create-role', [App\Http\Controllers\Administrator\RoleController::class, 'create'])->name('admin-create-role');
        Route::post('/create-user', [App\Http\Controllers\Administrator\RoleController::class, 'createUser'])->name('admin-create-user');
        Route::post('/assign-user-role', [App\Http\Controllers\Administrator\RoleController::class, 'assignRole'])->name('admin-assign-user-role');
        Route::post('/update-role/{id}', [App\Http\Controllers\Administrator\RoleController::class, 'update'])->name('admin-update-role');

        Route::get('/permissions', [App\Http\Controllers\Administrator\PermissionController::class, 'index'])->name('admin-permissions');
        Route::post('/create-permission', [App\Http\Controllers\Administrator\PermissionController::class, 'create'])->name('admin-create-permission');

        // Custom Fields (Groups)
        Route::get('/custom-fields', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'index'])->name('admin-custom-fields');
        Route::get('/add-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'add'])->name('admin-add-custom-field');
        Route::post('/create-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'create'])->name('admin-create-custom-field');
        Route::get('/view-custom-field/{uuid}', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'show'])->name('admin-show-custom-field');
        Route::put('/update-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'update'])->name('admin-update-custom-field');
        Route::delete('/delete-custom-field', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'delete'])->name('admin-delete-custom-field');
        Route::get('/custom-fields/model-records', [App\Http\Controllers\Administrator\CustomFieldGroupsController::class, 'getModelRecords'])->name('admin-custom-field-model-records');

        // File Manager Module
        Route::get('/file-manager', [App\Http\Controllers\Administrator\FileManagerController::class, 'index'])->name('admin-file-manager');
        Route::get('/file-manager/edit', [App\Http\Controllers\Administrator\FileManagerController::class, 'editFile'])->name('admin-file-manager-edit');
        Route::post('/file-manager/save', [App\Http\Controllers\Administrator\FileManagerController::class, 'saveFile'])->name('admin-file-manager-save');
        Route::post('/file-manager/create-file', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFile'])->name('admin-file-manager-create-file');
        Route::post('/file-manager/create-folder', [App\Http\Controllers\Administrator\FileManagerController::class, 'createFolder'])->name('admin-file-manager-create-folder');
        Route::post('/file-manager/upload', [App\Http\Controllers\Administrator\FileManagerController::class, 'uploadFile'])->name('admin-file-manager-upload');
        
        // Dynamic Forms
        Route::get('/dynamic-forms', [App\Http\Controllers\Administrator\DynamicFormController::class, 'index'])->name('admin-dynamic-forms');
        Route::get('/add-dynamic-form', [App\Http\Controllers\Administrator\DynamicFormController::class, 'add'])->name('admin-add-dynamic-form');
        Route::post('/create-dynamic-form', [App\Http\Controllers\Administrator\DynamicFormController::class, 'create'])->name('admin-create-dynamic-form');
        Route::get('/edit-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'edit'])->name('admin-edit-dynamic-form');
        Route::put('/update-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'update'])->name('admin-update-dynamic-form');
        Route::delete('/delete-dynamic-form/{id}', [App\Http\Controllers\Administrator\DynamicFormController::class, 'delete'])->name('admin-delete-dynamic-form');

        // Employability Tests (Admin)
        Route::get('/employability-tests', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'index'])->name('admin-employability-tests');
        Route::get('/employability-tests/create', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'create'])->name('admin-add-employability-test');
        Route::post('/employability-tests/store', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'store'])->name('admin-store-employability-test');
        Route::get('/employability-tests/{id}/edit', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'edit'])->name('admin-edit-employability-test');
        Route::put('/employability-tests/{id}/update', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'update'])->name('admin-update-employability-test');
        Route::delete('/employability-tests/{id}/delete', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'destroy'])->name('admin-delete-employability-test');
        Route::get('/employability-tests/{id}/questions', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'manageQuestions'])->name('admin-manage-employability-questions');
        Route::post('/employability-tests/{id}/set/store', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'storeQuestionSet'])->name('admin-store-question-set');
        Route::delete('/employability-tests/set/{id}/delete', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'deleteQuestionSet'])->name('admin-delete-question-set');
        Route::post('/employability-tests/{id}/question/store', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'storeQuestion'])->name('admin-store-employability-question');
        Route::delete('/employability-tests/question/{id}/delete', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'deleteQuestion'])->name('admin-delete-employability-question');
        Route::get('/employability-tests/{id}/attempts', [App\Http\Controllers\Administrator\EmployabilityTestController::class, 'attempts'])->name('admin-employability-test-attempts');
    });
});

// GMB Posts standalone alias routes (supports both /admin-gmb-posts/... and /administrator/admin-gmb-posts/...)
Route::group(['middleware' => ['auth', 'admin.access']], function () {
    Route::match(['get', 'post', 'put'], '/admin-gmb-posts/update/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'update']);
    Route::get('/admin-gmb-posts', [App\Http\Controllers\Administrator\GmbPostController::class, 'index']);
    Route::post('/admin-gmb-posts/bulk-draft', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft']);
    Route::post('/admin-bulk-post', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkCreateDraft']);
    Route::post('/admin-gmb-posts/bulk-publish', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkPublish']);
    Route::post('/admin-gmb-posts/bulk-action', [App\Http\Controllers\Administrator\GmbPostController::class, 'bulkAction']);
    Route::match(['get', 'post'], '/admin-gmb-posts/toggle-status/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'togglePostStatus']);
    Route::match(['get', 'post'], '/admin-gmb-posts/publish-to-google/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'publishSingleToGoogle']);
    Route::post('/admin-gmb-posts/process-scheduled', [App\Http\Controllers\Administrator\GmbPostController::class, 'processScheduledBatch']);
    Route::post('/admin-gmb-posts/cancel-schedule/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'cancelScheduledPost']);
    Route::match(['get', 'post', 'delete'], '/admin-gmb-posts/delete/{id}', [App\Http\Controllers\Administrator\GmbPostController::class, 'deletePost']);
    Route::get('/post-schedulers', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'index']);
    Route::get('/add-post-scheduler', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'add']);
    Route::get('/view-post-scheduler/{uuid}', [App\Http\Controllers\Administrator\PostSchedulerController::class, 'show']);
});

// Job Fair Leads
Route::get('/job-fair-leads', [App\Http\Controllers\Administrator\LeadController::class, 'allJobFairLeads'])->name('job-fair-leads');

// Export Leads         
Route::get('/export-leads/{type}', [App\Http\Controllers\Administrator\LeadController::class, 'exportLeads'])->name('admin-export-leads');

//Page
Route::get('/home', function () {
    return redirect()->route('administrator');
});

// Employability Tests Frontend
Route::get('/employability-tests', [App\Http\Controllers\EmployabilityTestController::class, 'index'])->name('employability-tests-list');
Route::get('/employability-test/{slug}', [App\Http\Controllers\EmployabilityTestController::class, 'instructions'])->name('employability-test-instructions');
Route::get('/employability-test/{slug}/start', function ($slug) {
    return redirect()->route('employability-test-instructions', $slug);
});
Route::post('/employability-test/{slug}/start', [App\Http\Controllers\EmployabilityTestController::class, 'startTest'])->name('employability-test-start');
Route::get('/employability-test/{slug}/take/{attemptId}', [App\Http\Controllers\EmployabilityTestController::class, 'takeTest'])->name('employability-test-take');
Route::post('/employability-test/{slug}/submit/{attemptId}', [App\Http\Controllers\EmployabilityTestController::class, 'submitTest'])->name('employability-test-submit');
Route::get('/employability-test/{slug}/result/{attemptId}', [App\Http\Controllers\EmployabilityTestController::class, 'result'])->name('employability-test-result');
Route::post('/employability-test/{slug}/result/{attemptId}/save-lead', [App\Http\Controllers\EmployabilityTestController::class, 'saveReportLead'])->name('employability-test-save-lead');

//Route::any('/google-reviews', [App\Http\Controllers\IndexController::class, 'reviews'])->name('google-reviews-direct');
Route::any('/google-posts', [App\Http\Controllers\IndexController::class, 'posts'])->name('google-posts-direct');
Route::get('/{slug}', [App\Http\Controllers\PageController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('page');
Route::get('/ads/{slug}', [App\Http\Controllers\AdPageController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('ad-page');
Route::get('/lam/{slug}', [App\Http\Controllers\LamController::class, 'index'])->where('slug', '([A-Za-z0-9\-]+)')->name('lam-page');

//Affiliate Dashboard
Route::get('/affiliate-dashboard/{code}', [App\Http\Controllers\AffiliateController::class, 'dashboard'])->name('affiliate-dashboard');

// Index Pages
Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('website');

// Courses
Route::get('/category/{slug}', [App\Http\Controllers\CourseController::class, 'courseListByCategory'])->name('course-category');
Route::get('/courses/{slug}', [App\Http\Controllers\CourseController::class, 'viewCourse'])->name('view-courses');
Route::get('/search/{slug}', [App\Http\Controllers\CourseController::class, 'search'])->name('search-courses');
Route::get('/tag/{slug}', [App\Http\Controllers\CourseController::class, 'courseListByTag'])->name('course-tag');

// Centers
Route::get('/centers/{slug}', [App\Http\Controllers\CenterController::class, 'viewCenters'])->name('view-centers');
Route::get('/state/{slug}', [App\Http\Controllers\CenterController::class, 'state'])->name('states');
Route::get('/city/{slug}', [App\Http\Controllers\CenterController::class, 'city'])->name('city');

//Location
Route::get('/location/{slug}', [App\Http\Controllers\LocationController::class, 'index'])->name('location');
Route::get('classroom/webinar', [App\Http\Controllers\WebinerController::class, 'viewWebinar'])->name('view-webinar');
Route::post('classroom/webinar/process', [App\Http\Controllers\WebinerController::class, 'process'])->name('submit-webinar');

//Capture Leads
Route::post('/save-contact', [App\Http\Controllers\PageController::class, 'saveContact'])->name('save-contact');
Route::post('/submit-mobile-otp', [App\Http\Controllers\IndexController::class, 'submitMobileOtp'])->name('submit-mobile-otp');
Route::post('/capture-lead', [App\Http\Controllers\IndexController::class, 'captureLead'])->name('insert-lead-records');
Route::post('/insert-lead-records', [App\Http\Controllers\IndexController::class, 'insertLeadRecord'])->name('capture-lead');
Route::post('/insert-franchise-lead-records', [App\Http\Controllers\IndexController::class, 'insertFranchiseLeadRecord'])->name('insert-franchise-lead-records');

Route::post('/franchise-capture-lead', [App\Http\Controllers\IndexController::class, 'franchiseCaptureLead'])->name('capture-lead');
Route::post('/capture-job-application', [App\Http\Controllers\IndexController::class, 'captureJobApplication'])->name('capture-job-application');
Route::post('/weabiner-capture-lead', [App\Http\Controllers\IndexController::class, 'weabinerCaptureLead'])->name('weabiner-capture-lead');

Route::post('/get-centers', [App\Http\Controllers\IndexController::class, 'getCenter'])->name('get-centers');
Route::post('/get-city-by-state-id', [App\Http\Controllers\Administrator\CenterController::class, 'getCitiesByStateId'])->name('get-city-by-state-id');
Route::post('/center/get-center-by-pincode', [App\Http\Controllers\IndexController::class, 'getCenterByPincode'])->name('get-center-by-pincode');


Route::get('/center/get-city-for-whatsapp/', [App\Http\Controllers\LamCenterController::class, 'getCityForWhatsapp'])->name('get-city-for-whatsapp');
Route::get('/center/get-center-for-whatsapp/{city_id}', [App\Http\Controllers\LamCenterController::class, 'getCenterForWhatsapp'])->name('get-center-for-whatsapp');

Route::get('/events/{slug}', [App\Http\Controllers\EventController::class, 'index'])->name('view-event');
Route::post('/enquiry-form-submit', [App\Http\Controllers\StudentController::class, 'enquiryFormSubmit'])->name('enquiry-form-submit');

Route::post('/index/payment-success', [App\Http\Controllers\IndexController::class, 'paymentSuccess'])->name('payment-success');
Route::post('/index/payment-failed', [App\Http\Controllers\IndexController::class, 'paymentFailed'])->name('payment-failed');
Route::get('/update-lead-status/{id}', [App\Http\Controllers\IndexController::class, 'updateLeadStatus'])->name('update-lead-status');

Route::get('/index/center-json', [App\Http\Controllers\IndexController::class, 'centerJson'])->name('center-json');

// Pink Form
Route::get('/student/enquiry-form/{center}/{step}', [App\Http\Controllers\StudentController::class, 'index'])->name('student-enquiry-form-with-slug');
Route::get('/student/enquiry-form/{center}', [App\Http\Controllers\StudentController::class, 'index'])->name('student-enquiry-form');
Route::get('/student/enquiry-form-test/{center}/{step}', [App\Http\Controllers\StudentController::class, 'test'])->name('student-enquiry-form-test');
Route::post('/job-fair-capture-lead', [App\Http\Controllers\JobFairController::class, 'captureLead'])->name('job-fair-capture-lead');

//Lam FORM Submit 
Route::post('/lam-page-form-submit', [App\Http\Controllers\LamController::class, 'captureLead'])->name('lam-page-form-submit');
Route::any('/index/faq', [App\Http\Controllers\IndexController::class, 'faqArray'])->name('index-faq');

// Dynamic form submission
Route::post('/dynamic-form/submit', [App\Http\Controllers\DynamicFormSubmitController::class, 'submit'])->name('dynamic-form.submit');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Google Reviews & GMB Posts
Route::any('/sync-gmb-posts', [App\Http\Controllers\Administrator\ReviewController::class, 'syncPosts'])->name('sync-gmb-posts');
Route::get('/google-reviews/callback', [App\Http\Controllers\Administrator\ReviewController::class, 'callback'])->name('google-reviews-public-callback');

Route::post('/index/google-reviews', [App\Http\Controllers\IndexController::class, 'reviews'])->name('index-reviews');

//Backup
Route::get('/google/auth', [App\Http\Controllers\GoogleDriveController::class, 'auth'])->name('google-auth');
Route::get('/google/callback', [App\Http\Controllers\GoogleDriveController::class, 'callback'])->name('google-callback');
Route::get('/google/upload', [App\Http\Controllers\GoogleDriveController::class, 'upload'])->name('google-upload');