<?php

use App\Http\Controllers\Backend\AboutMissionController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\BlogCategoryController;
use App\Http\Controllers\Backend\BlogPostController;
use App\Http\Controllers\Backend\ClarifyController;
use App\Http\Controllers\Backend\ClarifyListItemController;
use App\Http\Controllers\Backend\ContactInfoController;
use App\Http\Controllers\Backend\ContactPageTextsController;
use App\Http\Controllers\Backend\ContactUsController as BackendContactUsController;
use App\Http\Controllers\Backend\CoreValuesController;
use App\Http\Controllers\Backend\CoreValuesListItemController;
use App\Http\Controllers\Backend\FAQController;
use App\Http\Controllers\Backend\FeatureController;
use App\Http\Controllers\Backend\FinancialUpdateController;
use App\Http\Controllers\Backend\FinancialUpdateListItemController;
use App\Http\Controllers\Backend\MoneyManagementController;
use App\Http\Controllers\Backend\PortfolioCategoryController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\ReviewController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\TeamController as BackendTeamController;
use App\Http\Controllers\Backend\UsabilityController;
use App\Http\Controllers\Backend\UsabilityListItemController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactUsController;
use App\Http\Controllers\Frontend\PortfolioController;
use App\Http\Controllers\Frontend\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
});

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/logout', [AdminController::class, 'adminLogout'])->name('admin.logout');
Route::post('/admin/login', [AdminController::class, 'adminLogin'])->name('admin.login');

Route::get('/verify', [AdminController::class, 'showVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'verificationVerify'])->name('custom.verification.verify');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [AdminController::class, 'adminProfile'])->name('admin.profile');
    Route::post('/profile/store', [AdminController::class, 'profileStore'])->name('profile.store');
    Route::post('/profile/password/update', [AdminController::class, 'passwordUpdate'])->name('admin.password.update');
});

// BACKEND CONTROLLERS' LINKS
Route::middleware('auth')->prefix('admin/backend')->name('admin.backend.')->group(function () {
     Route::resource('reviews', ReviewController::class);
     Route::resource('sliders', SliderController::class);
     Route::resource('features', FeatureController::class);
     Route::resource('clarifies', ClarifyController::class);
     Route::resource('clarify_list_items', ClarifyListItemController::class);
     Route::resource('financial_updates', FinancialUpdateController::class);
     Route::resource('financial_update_list_items', FinancialUpdateListItemController::class);
     Route::resource('usabilities', UsabilityController::class);
     Route::resource('usability_list_items', UsabilityListItemController::class);
     Route::resource('faqs', FAQController::class);
     Route::resource('money_managements', MoneyManagementController::class);
     Route::resource('teams', BackendTeamController::class);
     Route::resource('core_values', CoreValuesController::class);
     Route::resource('core_value_list_items', CoreValuesListItemController::class);
     Route::resource('about_missions', AboutMissionController::class);
     Route::resource('blog_categories', BlogCategoryController::class);
     Route::resource('blog_posts', BlogPostController::class);

     // Including special show route
     Route::resource('contact_us', BackendContactUsController::class)
     ->parameters(['contact_us' => 'contact:slug']);

     Route::resource('contact_page_texts', ContactPageTextsController::class);
     Route::resource('contact_infos', ContactInfoController::class);
     Route::resource('portfolio_categories', PortfolioCategoryController::class);
     Route::resource('projects', ProjectController::class);
});

// FRONTEND EDITS
Route::middleware('auth')->group(function () {
    Route::post('/edit-slider/{id}', [SliderController::class, 'editSlider']);
    Route::post('/edit-features/{id}', [SliderController::class, 'editFeatures']);
    Route::post('/edit-reviews/{id}', [SliderController::class, 'editReviews']);
    Route::post('/edit-answers/{id}', [SliderController::class, 'editAnswers']);
    Route::post('/edit-financial-updates/{id}', [SliderController::class, 'editFinancialUpdateFrontend']);
    Route::post('/update-usability-connect-list-item/{id}', [UsabilityListItemController::class, 'updateUsabilityConnectListItem']);
    Route::post('/update-money-management/{id}', [MoneyManagementController::class, 'editMoneyManagementOnFrontend']);
    Route::post('/edit-app-image/{id}', [MoneyManagementController::class, 'editAppImage']);
    Route::post('/edit-core-values/{id}', [CoreValuesController::class, 'editCoreValues']);
    Route::post('/edit-core-value-list-items/{id}', [CoreValuesListItemController::class, 'editCoreValueListItems']);
    Route::post('/edit-clarifies/{id}', [ClarifyController::class, 'editClarifyOnFrontend']);
    Route::post('/edit-clarifies-image/{id}', [ClarifyController::class, 'editClarifyImageOnFrontend']);
    Route::post('/edit-about-mission/{id}', [AboutMissionController::class, 'editAboutMissionOnFrontend']);
    Route::post('/edit-about-mission-image/{id}', [AboutMissionController::class, 'editMissionImage']);
    Route::post('/edit-contact-texts/{id}', [ContactPageTextsController::class, 'editContactTextsOnFrontend']);
});

// Outside login - what visitors can also see - pages
Route::prefix('/')->name('home.')->group(function () {
     Route::resource('team', TeamController::class);
     Route::resource('about', AboutController::class);

     Route::get('/blog/details/{slug}', [BlogController::class, 'show'])
     ->name('blog.show');

     Route::get('/blog/blogs-by-category/{slug}', [BlogController::class, 'blogs_by_category'])
     ->name('blog.blogs_by_category');

     Route::resource('blog', BlogController::class)->except(['show']);
     Route::resource('contact', ContactUsController::class);

     Route::get('/portfolio/details/{slug}', [PortfolioController::class, 'show'])
     ->name('portfolio.show');
     Route::resource('portfolio', PortfolioController::class)->except(['show']);
});
