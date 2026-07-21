<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Serve deployment-persistent media without requiring a public symlink. Files
// that still exist in public/uploads are served directly by the web server.
Route::get('/uploads/{path}', [AdminController::class, 'showUploadedMedia'])
    ->where('path', '.*')
    ->name('media.show');

Route::get('/', function () {
    $settingsPath = rtrim((string) config('site.content_root'), '/\\').DIRECTORY_SEPARATOR.'homepage_settings.json';
    $settings = [];
    if (file_exists($settingsPath)) {
        $settings = json_decode(file_get_contents($settingsPath), true);
    }
    $adminController = new AdminController();
    $aboutSettings = $adminController->getPageSettings('about');
    $servicesSettings = $adminController->getPageSettings('services');
    $newsSettings = $adminController->getPageSettings('news');
    $careersSettings = $adminController->getPageSettings('careers');
    $contactSettings = $adminController->getPageSettings('contact');
    $caseStudiesData = $adminController->getCaseStudiesData();
    return view('welcome', compact(
        'settings',
        'aboutSettings',
        'servicesSettings',
        'newsSettings',
        'careersSettings',
        'contactSettings',
        'caseStudiesData'
    ));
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
    $pageSettings = (new AdminController())->getPageSettings('about');
    return view('about', compact('pageSettings'));
});

Route::get('/careers', function () {
    $pageSettings = (new AdminController())->getPageSettings('careers');
    return view('careers', compact('pageSettings'));
});

Route::get('/services', function () {
    $pageSettings = (new AdminController())->getPageSettings('services');
    return view('services', compact('pageSettings'));
});

Route::get('/news', function () {
    $pageSettings = (new AdminController())->getPageSettings('news');
    return view('news', compact('pageSettings'));
});
Route::get('/news/{id}', [AdminController::class, 'showSingleArticle'])->name('news.show');

Route::get('/contact', function () {
    $pageSettings = (new AdminController())->getPageSettings('contact');
    return view('contact', compact('pageSettings'));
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
Route::get('/admin/careers/applications', [AdminController::class, 'showCareersApplications'])->name('admin.careers.applications');
Route::get('/admin/news', [AdminController::class, 'showNews'])->name('admin.news');
Route::get('/admin/news/articles', [AdminController::class, 'showArticles'])->name('admin.news.articles');
Route::get('/admin/news/articles/create', [AdminController::class, 'createArticle'])->name('admin.news.articles.create');
Route::get('/admin/news/articles/{id}/edit', [AdminController::class, 'editArticle'])->name('admin.news.articles.edit');
Route::get('/admin/contact', [AdminController::class, 'showContact'])->name('admin.contact');
Route::get('/admin/header-footer', [AdminController::class, 'showHeaderFooterSettings'])->name('admin.header-footer');
Route::post('/admin/header-footer/settings', [AdminController::class, 'saveHeaderFooterSettings'])->name('admin.header-footer.save');
Route::post('/admin/about/settings', [AdminController::class, 'saveAboutSettings'])->name('admin.about.save');
Route::post('/admin/services/settings', [AdminController::class, 'saveServicesSettings'])->name('admin.services.save');
Route::post('/admin/careers/settings', [AdminController::class, 'saveCareersSettings'])->name('admin.careers.save');
Route::post('/admin/news/settings', [AdminController::class, 'saveNewsSettings'])->name('admin.news.save');
Route::post('/admin/contact/settings', [AdminController::class, 'saveContactSettings'])->name('admin.contact.save');

// Public Submission API Routes
Route::post('/api/contact', [AdminController::class, 'submitContact']);
Route::post('/api/careers', [AdminController::class, 'submitCareers']);

// Admin Dashboard Management API Routes
Route::post('/api/submissions/{type}/{id}/status', [AdminController::class, 'updateStatus']);
Route::delete('/api/submissions/{type}/{id}', [AdminController::class, 'deleteSubmission']);
Route::post('/api/submissions/{type}/bulk-delete', [AdminController::class, 'bulkDeleteSubmissions']);
Route::post('/api/admin/homepage/settings', [AdminController::class, 'saveHomepageSettings']);
Route::post('/api/admin/case-studies/categories', [AdminController::class, 'saveCategory']);
Route::delete('/api/admin/case-studies/categories/{slug}', [AdminController::class, 'deleteCategory']);
Route::post('/api/admin/case-studies/items', [AdminController::class, 'saveCaseStudy']);
Route::delete('/api/admin/case-studies/items/{id}', [AdminController::class, 'deleteCaseStudy']);
Route::post('/api/admin/case-studies/feedback/settings', [AdminController::class, 'saveClientFeedbackSettings']);
Route::post('/api/admin/case-studies/feedback', [AdminController::class, 'saveClientFeedback']);
Route::delete('/api/admin/case-studies/feedback/{id}', [AdminController::class, 'deleteClientFeedback']);
Route::post('/api/admin/news/articles', [AdminController::class, 'saveArticle']);
Route::delete('/api/admin/news/articles/{id}', [AdminController::class, 'deleteArticle']);
