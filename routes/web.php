<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\PaidCourseCategoryController;
use App\Http\Controllers\Admin\PaidCourseTypeController;
use App\Http\Controllers\Admin\PaidCourseController;
use App\Http\Controllers\Admin\MentorController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/all-notices', [HomeController::class, 'allNotices'])->name('all.notices');

Route::get('/institute-notices', [HomeController::class, 'instituteNotices'])->name('institute.notices');

Route::get('/admission-notices', [HomeController::class, 'admissionNotices'])->name('admission.notices');

Route::get('/notice/{id}', [HomeController::class, 'noticeDetails'])->name('notice.details');

Route::get('/our-mentor', [HomeController::class, 'mentor'])->name('mentor.welcome');

Route::get('/paid-courses', [HomeController::class, 'paidCourses'])
    ->name('paid.course.all');

Route::get('/paid-courses/online', [HomeController::class, 'onlineCourses'])
    ->name('paid.course.online');

Route::get('/paid-courses/offline', [HomeController::class, 'offlineCourses'])
    ->name('paid.course.offline');

// Route::get('/our-mentor', [MentorController::class,'index'])->name('mentor.index');


Route::get('/certificate-verification', [HomeController::class, 'verifyPage'])->name('certificate.verify');

// Route::post('/certificate-search',[HomeController::class,'search'])->name('certificate.search');
Route::get(
    '/certificate-search',
    [HomeController::class, 'search']
)->name('certificate.search');




// admin section


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // NoticeController

    Route::get('/admin/notice', [NoticeController::class, 'index'])->name('notice.index');

    Route::get('/admin/notice/create', [NoticeController::class, 'create'])->name('notice.create');

    Route::post('/admin/notice/store', [NoticeController::class, 'store'])->name('notice.store');

    Route::get('/admin/notice/edit/{id}', [NoticeController::class, 'edit'])->name('notice.edit');

    Route::post('/admin/notice/update/{id}', [NoticeController::class, 'update'])->name('notice.update');

    Route::get('/admin/notice/delete/{id}', [NoticeController::class, 'destroy'])->name('notice.delete');

    Route::get('/admin/notice/status/{id}', [NoticeController::class, 'status'])->name('notice.status');



    // CourseCategoryController


    Route::get('/course-category', [CourseCategoryController::class, 'index'])->name('course.category.index');

    Route::get('/course-category/create', [CourseCategoryController::class, 'create'])->name('course.category.create');

    Route::post('/course-category/store', [CourseCategoryController::class, 'store'])->name('course.category.store');

    Route::get('/course-category/edit/{id}', [CourseCategoryController::class, 'edit'])->name('course.category.edit');

    Route::post('/course-category/update/{id}', [CourseCategoryController::class, 'update'])->name('course.category.update');

    Route::get('/course-category/delete/{id}', [CourseCategoryController::class, 'destroy'])->name('course.category.delete');

    Route::get('/course-category/status/{id}', [CourseCategoryController::class, 'status'])->name('course.category.status');



    // course menegement


    Route::get(
        '/course',
        [CourseController::class, 'index']
    )->name('course.index');

    Route::get(
        '/course/create',
        [CourseController::class, 'create']
    )->name('course.create');

    Route::post(
        '/course/store',
        [CourseController::class, 'store']
    )->name('course.store');

    Route::get(
        '/course/edit/{id}',
        [CourseController::class, 'edit']
    )->name('course.edit');

    Route::post(
        '/course/update/{id}',
        [CourseController::class, 'update']
    )->name('course.update');

    Route::get(
        '/course/delete/{id}',
        [CourseController::class, 'destroy']
    )->name('course.delete');

    Route::get(
        '/course/status/{id}',
        [CourseController::class, 'status']
    )->name('course.status');

    // mentor

    Route::get(
        '/admin/mentor',
        [MentorController::class, 'adminIndex']
    )->name('mentor.admin.index');

    Route::get('/admin/mentor/create', [MentorController::class, 'create'])->name('mentor.create');

    Route::post('/admin/mentor/store', [MentorController::class, 'store'])->name('mentor.store');
    Route::get('/admin/mentor/edit/{id}', [MentorController::class, 'edit'])->name('mentor.edit');


    // ================= UPDATE =================

    Route::post('/admin/mentor/update/{id}', [MentorController::class, 'update'])->name('mentor.update');


    // ================= DELETE =================

    Route::get('/admin/mentor/delete/{id}', [MentorController::class, 'destroy'])->name('mentor.delete');

    //certificate

    Route::get('/admin/certificate', [CertificateController::class, 'adminIndex'])->name('certificate.admin.index');

    Route::get('/admin/certificate/create', [CertificateController::class, 'create'])->name('certificate.create');

    Route::post('/admin/certificate/store', [CertificateController::class, 'store'])->name('certificate.store');

    Route::get(
    '/admin/certificate/edit/{id}',
    [CertificateController::class,'edit']
)->name('certificate.edit');


// ================= UPDATE =================

Route::post(
    '/admin/certificate/update/{id}',
    [CertificateController::class,'update']
)->name('certificate.update');


// ================= DELETE =================

Route::get(
    '/admin/certificate/delete/{id}',
    [CertificateController::class,'destroy']
)->name('certificate.delete');


// =========================================
// Paid Course Category
// =========================================

Route::get(
    '/admin/paid-course-category',
    [PaidCourseCategoryController::class, 'index']
)->name('paid.course.category.index');

Route::get(
    '/admin/paid-course-category/create',
    [PaidCourseCategoryController::class, 'create']
)->name('paid.course.category.create');

Route::post(
    '/admin/paid-course-category/store',
    [PaidCourseCategoryController::class, 'store']
)->name('paid.course.category.store');

Route::get(
    '/admin/paid-course-category/edit/{id}',
    [PaidCourseCategoryController::class, 'edit']
)->name('paid.course.category.edit');

Route::post(
    '/admin/paid-course-category/update/{id}',
    [PaidCourseCategoryController::class, 'update']
)->name('paid.course.category.update');

Route::get(
    '/admin/paid-course-category/delete/{id}',
    [PaidCourseCategoryController::class, 'destroy']
)->name('paid.course.category.delete');

Route::get(
    '/admin/paid-course-category/status/{id}',
    [PaidCourseCategoryController::class, 'status']
)->name('paid.course.category.status');


// ==========================================
//
// PAID COURSE TYPE
//
// ==========================================

// INDEX

Route::get(
    '/admin/paid-course-type',
    [PaidCourseTypeController::class, 'index']
)->name('paid.course.type.index');


// CREATE

Route::get(
    '/admin/paid-course-type/create',
    [PaidCourseTypeController::class, 'create']
)->name('paid.course.type.create');


// STORE

Route::post(
    '/admin/paid-course-type/store',
    [PaidCourseTypeController::class, 'store']
)->name('paid.course.type.store');


// EDIT

Route::get(
    '/admin/paid-course-type/edit/{id}',
    [PaidCourseTypeController::class, 'edit']
)->name('paid.course.type.edit');


// UPDATE

Route::post(
    '/admin/paid-course-type/update/{id}',
    [PaidCourseTypeController::class, 'update']
)->name('paid.course.type.update');


// DELETE

Route::get(
    '/admin/paid-course-type/delete/{id}',
    [PaidCourseTypeController::class, 'destroy']
)->name('paid.course.type.delete');


// STATUS

Route::get(
    '/admin/paid-course-type/status/{id}',
    [PaidCourseTypeController::class, 'status']
)->name('paid.course.type.status');



Route::get('/admin/paid-course', [PaidCourseController::class,'index'])->name('paid.course.index');

Route::get('/admin/paid-course/create', [PaidCourseController::class,'create'])->name('paid.course.create');

Route::post('/admin/paid-course/store', [PaidCourseController::class,'store'])->name('paid.course.store');

Route::get('/admin/paid-course/edit/{id}', [PaidCourseController::class,'edit'])->name('paid.course.edit');

Route::post('/admin/paid-course/update/{id}', [PaidCourseController::class,'update'])->name('paid.course.update');

Route::get('/admin/paid-course/delete/{id}', [PaidCourseController::class,'destroy'])->name('paid.course.delete');

Route::get('/admin/paid-course/status/{id}', [PaidCourseController::class,'status'])->name('paid.course.status');



});









Route::get('/course-category/{slug}', [HomeController::class, 'courseCategory'])->name('course.category.show');
// Route::get('/course-category/{slug}',[HomeController::class,'courseCategory'])->name('course.category.show');
Route::get('/course-details/{id}', [HomeController::class, 'courseDetails'])->name('course.details');

// TeacherController

Route::middleware(['auth', 'teacher'])
    ->group(function () {

        Route::get(
            '/teacher/dashboard',
            [TeacherController::class, 'dashboard']
        );
    });


// Student section



Route::middleware(['auth', 'student'])
    ->group(function () {

        Route::get(
            '/student/dashboard',
            [StudentController::class, 'dashboard']
        );
    });


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__ . '/auth.php';