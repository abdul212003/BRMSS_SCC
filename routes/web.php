<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

use App\Livewire\Executive\Dashboard as Executive;
use App\Livewire\Admin\{
    Dashboard, AdminRequest, ManageUser, Budget, GeneralBR,
    ManageRequest, TransmittalOfRequest, TransmittalPrintTemplate
};
use App\Livewire\User\{RegistrationView, UserTransactionHistory};
use App\Livewire\Department\{
    BFSU, BookStore, CAS, CBA, CCIS, CECD, CMAHS, COA, CTE, CTHEO, ETD,
    Extension, GeneralBudget, GSU, GTSU, HCourier, HRDO, HSU, HOUSING,
    ITSU, JHS, NSTP, OSAS, PresOffice, Research, SCollegian, SHS, SRSU,
    Torch, TSU, VPAA, DepartmentBudget, CSW
};
use App\Livewire\Profile\UserProfile;

// ------------------------------------------------------------
// 🏠 PUBLIC ROUTES
// ------------------------------------------------------------
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/bfsu/print', function () {
    return view('request-form-template.print-request-form');
})->name('request-form-template.print-request-form');

Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('welcome');
});

// ------------------------------------------------------------
// 📧 EMAIL VERIFICATION ROUTES
// ------------------------------------------------------------

// Show "verify your email" notice
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Handle the email verification link click
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); // mark user as verified
    return redirect('/dashboard'); // redirect after successful verification
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend verification link
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ------------------------------------------------------------
// 🔒 PROTECTED ROUTES (must be verified)
// ------------------------------------------------------------
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Role-based dashboard redirection
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'dean' => redirect()->route('department.department-budget'),
            'user' => redirect()->route('user.registration-view'),
            'staff' => redirect()->route('admin.admin-request'),
            'executive' => redirect()->route('executive.dashboard'),
            default => abort(403, 'Unauthorized'),
        };
    })->name('dashboard');

    // ------------------------------------------------------------
    // 🛠️ ADMIN ROUTES
    // ------------------------------------------------------------
    Route::get('/admin.dashboard', Dashboard::class)->name('admin.dashboard');
    Route::get('/admin.admin-request', AdminRequest::class)->name('admin.admin-request');
    Route::get('/admin.manage-user', ManageUser::class)->name('admin.manage-user');
    Route::get('/admin.budget', Budget::class)->name('admin.budget');
    Route::get('/admin.general-b-r', GeneralBR::class)->name('admin.general-b-r');
    // Route::get('/admin-g-b', AdminGB::class)->name('admin.admin-g-b');
    // Route::get('/admin.academic-g-b', AcademicGB::class)->name('admin.academic-g-b');
    Route::get('/admin.manage-request', ManageRequest::class)->name('admin.manage-request');
    Route::get('/admin.transmittal-of-request', TransmittalOfRequest::class)->name('admin.transmittal-of-request');
    Route::get('/transmittal/print/{id}', TransmittalPrintTemplate::class)->name('admin.transmittal-print-template');


    //EXECUTIVE ROUTES
    Route::get('/exe/dashboard',Executive::class)->name('executive.dashboard');

    // ------------------------------------------------------------
    // 👤 USER ROUTES
    // ------------------------------------------------------------
    Route::get('/new-reg', RegistrationView::class)->name('user.registration-view');
    Route::get('/user-transaction-history', UserTransactionHistory::class)->name('user-transaction-history');

    // ------------------------------------------------------------
    // 🏫 DEPARTMENT ROUTES
    // ------------------------------------------------------------
    Route::get('/department.c-s-w', CSW::class)->name('department.c-s-w');
    Route::get('/department.b-f-s-u', BFSU::class)->name('department.b-f-s-u');
    Route::get('/department.book-store', BookStore::class)->name('department.book-store');
    Route::get('/department.c-a-s', CAS::class)->name('department.c-a-s');
    Route::get('/department.c-b-a', CBA::class)->name('department.c-b-a');
    Route::get('/department.c-c-i-s', CCIS::class)->name('department.c-c-i-s');
    Route::get('/department.c-e-c-d', CECD::class)->name('department.c-e-c-d');
    Route::get('/department.c-m-a-h-s', CMAHS::class)->name('department.c-m-a-h-s');
    Route::get('/department.c-o-a', COA::class)->name('department.c-o-a');
    Route::get('/department.c-t-e', CTE::class)->name('department.c-t-e');
    Route::get('/department.c-t-h-e-o', CTHEO::class)->name('department.c-t-h-e-o');
    Route::get('/department.e-t-d', ETD::class)->name('department.e-t-d');
    Route::get('/department.extension', Extension::class)->name('department.extension');
    Route::get('/department.general-budget', GeneralBudget::class)->name('department.general-budget');
    Route::get('/department.g-s-u', GSU::class)->name('department.g-s-u');
    Route::get('/department.g-t-s-u', GTSU::class)->name('department.g-t-s-u');
    Route::get('/department.h-courier', HCourier::class)->name('department.h-courier');
    Route::get('/department.h-r-d-o', HRDO::class)->name('department.h-r-d-o');
    Route::get('/department.h-s-u', HSU::class)->name('department.h-s-u');
    Route::get('/department.h-o-u-s-i-n-g', HOUSING::class)->name('department.h-o-u-s-i-n-g');
    Route::get('/department.i-t-s-u', ITSU::class)->name('department.i-t-s-u');
    Route::get('/department.j-h-s', JHS::class)->name('department.j-h-s');
    Route::get('/department.n-s-t-p', NSTP::class)->name('department.n-s-t-p');
    Route::get('/department.o-s-a-s', OSAS::class)->name('department.o-s-a-s');
    Route::get('/department.pres-office', PresOffice::class)->name('department.pres-office');
    Route::get('/department.research', Research::class)->name('department.research');
    Route::get('/department.s-collegian', SCollegian::class)->name('department.s-collegian');
    Route::get('/department.s-h-s', SHS::class)->name('department.s-h-s');
    Route::get('/department.s-r-s-u', SRSU::class)->name('department.s-r-s-u');
    Route::get('/department.torch', Torch::class)->name('department.torch');
    Route::get('/department.t-s-u', TSU::class)->name('department.t-s-u');
    Route::get('/department.v-p-a-a', VPAA::class)->name('department.v-p-a-a');
    Route::get('/department/budget', DepartmentBudget::class)->name('department.department-budget');

    // ------------------------------------------------------------
    // ⚙️ PROFILE ROUTE
    // ------------------------------------------------------------
    Route::get('/profile', UserProfile::class)->name('profile.user-profile');
});
