<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\CourseFolderController as AdminCourseFolderController;

use App\Http\Controllers\Admin\CourseFileController;
use App\Http\Controllers\Admin\DepartmentController;

use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\CourseMaterialController as TeacherCourseMaterialController;
use App\Http\Controllers\Teacher\CourseFolderController as TeacherCourseFolderController;
use App\Http\Controllers\Teacher\AnnouncementController as TeacherAnnouncementController;

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\CourseMaterialController as StudentCourseMaterialController;
use App\Http\Controllers\Student\AnnouncementController as StudentAnnouncementController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['web', 'auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/store', [AdminDashboardController::class, 'storeRecord'])->name('dashboard.store');
    Route::put('/dashboard/update/{id}', [AdminDashboardController::class, 'updateRecord'])->name('dashboard.update');
    Route::delete('/dashboard/delete/{id}', [AdminDashboardController::class, 'deleteRecord'])->name('dashboard.delete');
    
    // Global Search
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global-search');
    
    // Notifications
    Route::get('/notifications/fetch', [\App\Http\Controllers\Admin\NotificationController::class, 'fetch'])->name('notifications.fetch');
    Route::post('/notifications/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markSingleAsRead'])->name('notifications.read.single');
    
    // User Management
    Route::resource('student-info', App\Http\Controllers\Admin\StudentInfoController::class);
    Route::resource('teacher-info', App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('admins', App\Http\Controllers\Admin\AdminController::class);
    
    // Core Data
    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubcategoryController::class);
    Route::resource('semesters', App\Http\Controllers\Admin\SemesterController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('course-files', CourseFileController::class)->parameters([
        'course-files' => 'courseMaterial'
    ]);
    Route::get('course-files/{courseMaterial}/download', [CourseFileController::class, 'download'])->name('course-files.download');
    Route::get('course-files/{courseMaterial}/preview', [CourseFileController::class, 'preview'])->name('course-files.preview');
    Route::get('course-folders/{folder}/download', [CourseFileController::class, 'downloadFolder'])->name('course-folders.download');
    Route::resource('departments', DepartmentController::class);
    Route::post('/quick-add', [\App\Http\Controllers\Admin\QuickAddController::class, 'store'])->name('quick-add');
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class)->only(['index', 'destroy']);
    // Course Folders (nested + privacy — parity with teacher)
    Route::post('/course-folders', [AdminCourseFolderController::class, 'store'])->name('course-folders.store');
    Route::put('/course-folders/{folder}', [AdminCourseFolderController::class, 'update'])->name('course-folders.update');
    Route::delete('/course-folders/{folder}', [AdminCourseFolderController::class, 'destroy'])->name('course-folders.destroy');
    // Profile & Settings
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::get('/account-settings', [\App\Http\Controllers\Admin\ProfileController::class, 'settings'])->name('account-settings');
    Route::post('/account-settings', [\App\Http\Controllers\Admin\ProfileController::class, 'updateSettings'])->name('account-settings.update');
    
    // System Settings
    Route::get('/system-settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('system-settings');
    Route::post('/system-settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('system-settings.update');
    
    // Clear Cache
    Route::post('/clear-cache', [\App\Http\Controllers\Admin\SettingController::class, 'clearCache'])->name('clear-cache');

});
use App\Http\Controllers\Teacher\CategoryController as TeacherCategoryController;
use App\Http\Controllers\Teacher\SubcategoryController as TeacherSubcategoryController;
use App\Http\Controllers\Teacher\ProfileController as TeacherProfileController;

// Teacher Routes
Route::middleware(['web', 'auth', 'is_teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::post('/quick-add-course', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'course_code' => 'required|string|max:50|unique:courses,course_code',
            'title' => 'required|string|max:255',
            'semester_id' => 'required|exists:semesters,id',
        ]);
        $validated['teacher_id'] = auth()->id();
        $validated['is_active'] = true;
        $course = \App\Models\Course::create($validated);
        return response()->json(['id' => $course->id, 'name' => $course->course_code . ' — ' . $course->title, 'message' => 'Course added!']);
    })->name('quick-add-course');
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', TeacherCourseController::class)->except(['create', 'edit']);
    Route::resource('course-materials', TeacherCourseMaterialController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/course-materials/{material}/download', [TeacherCourseMaterialController::class, 'download'])->name('course-materials.download');
    Route::get('/course-materials/{material}/preview', [TeacherCourseMaterialController::class, 'preview'])->name('course-materials.preview');
    Route::get('/course-folders/{folder}/download', [TeacherCourseMaterialController::class, 'downloadFolder'])->name('course-folders.download');
    Route::get('categories', [TeacherCategoryController::class, 'index'])->name('categories.index');
    Route::get('subcategories', [TeacherSubcategoryController::class, 'index'])->name('subcategories.index');
    
    Route::get('profile', [TeacherProfileController::class, 'index'])->name('profile');
    Route::get('settings', [TeacherProfileController::class, 'settings'])->name('settings');
    Route::post('settings', [TeacherProfileController::class, 'updateSettings'])->name('settings.update');

    // Course Announcements
    Route::resource('announcements', TeacherAnnouncementController::class)->except(['create', 'edit', 'show']);
    // Course Folders
    Route::post('/course-folders', [TeacherCourseFolderController::class, 'store'])->name('course-folders.store');
    Route::put('/course-folders/{folder}', [TeacherCourseFolderController::class, 'update'])->name('course-folders.update');
    Route::delete('/course-folders/{folder}', [TeacherCourseFolderController::class, 'destroy'])->name('course-folders.destroy');
});

use App\Http\Controllers\Student\CategoryController as StudentCategoryController;
use App\Http\Controllers\Student\SubcategoryController as StudentSubcategoryController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\InstructorController as StudentInstructorController;

// Student Routes
Route::middleware(['web', 'auth', 'is_student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses', StudentCourseController::class)->only(['index', 'show']);
    Route::resource('course-materials', StudentCourseMaterialController::class)->only(['index']);
    Route::get('/course-materials/{material}/download', [StudentCourseMaterialController::class, 'download'])->name('course-materials.download');
    Route::get('/course-materials/{material}/preview', [StudentCourseMaterialController::class, 'preview'])->name('course-materials.preview');
    Route::get('/course-folders/{folder}/download', [StudentCourseMaterialController::class, 'downloadFolder'])->name('course-folders.download');
    Route::resource('categories', StudentCategoryController::class)->only(['index']);
    Route::resource('subcategories', StudentSubcategoryController::class)->only(['index']);
    Route::get('/instructors', [StudentInstructorController::class, 'index'])->name('instructors');
    
    Route::get('/profile', [StudentProfileController::class, 'index'])->name('profile');
    Route::get('/settings', [StudentProfileController::class, 'settings'])->name('settings');
    Route::post('/settings', [StudentProfileController::class, 'updateSettings'])->name('settings.update');

    // Class Notices
    Route::get('/announcements', [StudentAnnouncementController::class, 'index'])->name('announcements.index');
});

// ========================================================================
// Server Utility Routes
// ========================================================================

Route::get('/optimize-clear', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        \Illuminate\Support\Facades\Artisan::call('config:cache');
        \Illuminate\Support\Facades\Artisan::call('route:cache');
        \Illuminate\Support\Facades\Artisan::call('view:cache');

        return 'System cache cleared and performance optimized successfully!';
    } catch (\Exception $e) {
        return 'Error: '.$e->getMessage();
    }
});

Route::get('/databasefresh-seed', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate:fresh', [
            '--seed' => true,
            '--force' => true, 
        ]);

        return 'Database reset and seeded successfully!';
    } catch (\Exception $e) {
        return 'Error: '.$e->getMessage();
    }
});

Route::get('/storage-link', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return 'Storage linked successfully! <br><a href="/">Go back home</a>';
    } catch (\Exception $e) {
        return 'Error creating storage link: ' . $e->getMessage();
    }
});
