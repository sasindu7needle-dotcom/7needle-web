<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $settingsPath = storage_path('app/homepage_settings.json');
    $settings = [];
    if (file_exists($settingsPath)) {
        $settings = json_decode(file_get_contents($settingsPath), true);
    }
    $caseStudiesData = (new AdminController())->getCaseStudiesData();
    return view('welcome', compact('settings', 'caseStudiesData'));
});

Route::get('/case-studies', function () {
    $caseStudiesData = (new AdminController())->getCaseStudiesData();
    return view('case-studies', compact('caseStudiesData'));
});

Route::get('/case-studies/{id}', function ($id) {
    $caseStudiesData = (new AdminController())->getCaseStudiesData();
    $caseStudy = null;
    if (!empty($caseStudiesData['case_studies'])) {
        foreach ($caseStudiesData['case_studies'] as $cs) {
            if ($cs['id'] == $id) {
                $caseStudy = $cs;
                break;
            }
        }
    }
    if (!$caseStudy) {
        abort(404);
    }
    
    $categoryName = 'Custom';
    if (!empty($caseStudiesData['categories'])) {
        foreach ($caseStudiesData['categories'] as $cat) {
            if ($cat['slug'] === $caseStudy['category_slug']) {
                $categoryName = $cat['name'];
                break;
            }
        }
    }
    
    return view('case-study-single', compact('caseStudy', 'categoryName'));
})->name('case-studies.show');

Route::get('/about', function () {
    return view('about');
});

Route::get('/careers', function () {
    return view('careers');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/contact', function () {
    return view('contact');
});

// Admin Panel Routes
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'showDashboard'])->name('admin.dashboard');
Route::get('/admin/case-studies', function() {
    return redirect()->route('admin.case-studies.categories');
})->name('admin.case-studies');
Route::get('/admin/case-studies/categories', [AdminController::class, 'showCategories'])->name('admin.case-studies.categories');
Route::get('/admin/case-studies/items', [AdminController::class, 'showCaseStudies'])->name('admin.case-studies.items');
Route::get('/admin/case-studies/items/create', [AdminController::class, 'createCaseStudy'])->name('admin.case-studies.items.create');
Route::get('/admin/case-studies/items/{id}/edit', [AdminController::class, 'editCaseStudy'])->name('admin.case-studies.items.edit');
Route::get('/admin/case-studies/feedback', [AdminController::class, 'showClientFeedback'])->name('admin.case-studies.feedback');
Route::get('/admin/about', [AdminController::class, 'showAbout'])->name('admin.about');
Route::get('/admin/services', [AdminController::class, 'showServices'])->name('admin.services');
Route::get('/admin/careers', [AdminController::class, 'showCareers'])->name('admin.careers');
Route::get('/admin/blog', [AdminController::class, 'showBlog'])->name('admin.blog');
Route::get('/admin/contact', [AdminController::class, 'showContact'])->name('admin.contact');

// Public Submission API Routes
Route::post('/api/contact', [AdminController::class, 'submitContact']);
Route::post('/api/careers', [AdminController::class, 'submitCareers']);

// Admin Dashboard Management API Routes
Route::post('/api/submissions/{type}/{id}/status', [AdminController::class, 'updateStatus']);
Route::delete('/api/submissions/{type}/{id}', [AdminController::class, 'deleteSubmission']);
Route::post('/api/admin/homepage/settings', [AdminController::class, 'saveHomepageSettings']);
Route::post('/api/admin/case-studies/categories', [AdminController::class, 'saveCategory']);
Route::delete('/api/admin/case-studies/categories/{slug}', [AdminController::class, 'deleteCategory']);
Route::post('/api/admin/case-studies/items', [AdminController::class, 'saveCaseStudy']);
Route::delete('/api/admin/case-studies/items/{id}', [AdminController::class, 'deleteCaseStudy']);
Route::post('/api/admin/case-studies/feedback', [AdminController::class, 'saveClientFeedback']);
Route::delete('/api/admin/case-studies/feedback/{id}', [AdminController::class, 'deleteClientFeedback']);



