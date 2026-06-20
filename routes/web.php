<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Employee\Attendance\AttendanceIndex;
use App\Livewire\Employee\Invitation\AcceptInvitation;
use App\Livewire\Employee\Invitation\InvitationIndex;
use App\Livewire\Employer\Company\CompanyIndex;
use App\Livewire\Employer\Company\CompanyShow;
use App\Livewire\Settings\ProfileSettings;
use App\Livewire\Settings\SecuritySettings;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->get('/', function () {
    return view('pages.welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.dashboard');
    })->name('dashboard');

    Route::get('/employer/companies', CompanyIndex::class)
        ->middleware('role:employer')
        ->name('employer.companies');

    Route::get('/employer/companies/{company}', CompanyShow::class)
        ->middleware('role:employer')
        ->name('employer.companies.show');

    Route::get('/employee/invitations', InvitationIndex::class)
        ->middleware('role:employee')
        ->name('employee.invitations');

    Route::get('/invitations/accept/{token}', AcceptInvitation::class)
        ->middleware('role:employee')
        ->name('employee.invitations.accept');

    Route::get('/employee/attendance', AttendanceIndex::class)
        ->middleware('role:employee')
        ->name('employee.attendance');

    Route::get('/profile-settings', ProfileSettings::class)->name('profile-settings');

    Route::get('/security-settings', SecuritySettings::class)->name('security-settings');

    Route::post('/logout', function () {
        auth()->logout();

        return redirect()->route('welcome');
    })->name('logout');
});
