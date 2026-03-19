<?php

use App\Http\Controllers\DashboardController;
use App\Livewire\CreateEmployee;
use App\Models\Department;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::livewire('/profile','pages::profile.index')->name('profile.index');
    Route::livewire('/profile/edit','pages::profile.edit')->name('profile.edit');

    Route::livewire('/attendance','pages::attendance.index')->name('attendance.index');
    Route::livewire('/attendance/create','pages::attendance.create')->name('attendance.create');

    Route::livewire('/leave','pages::leave.index')->name('leave.index');
    Route::livewire('/leave/create','pages::leave.create')->name('leave.create');

    Route::livewire('/admin/leave-approval','pages::admin.leave-approval')->name('admin.leave');

    Route::livewire('/department','pages::department.index')->name('department.index');
    Route::livewire('/department/create','pages::department.create')->name('department.create');
    Route::livewire('/department/edit/{id}','pages::department.edit')->name('department.edit');

    Route::livewire('/employee','pages::employee.index')->name('employee.index');
    Route::livewire('/employee/create','pages::employee.create')->name('employee.create');
    Route::livewire('/employee/edit/{id}','pages::employee.edit')->name('employee.edit');

    Route::livewire('/position','pages::position.index')->name('position.index');
    Route::livewire('/position/create','pages::position.create')->name('position.create');

    Route::livewire('/role','pages::role.index')->name('role.index');
    Route::livewire('/role/create','pages::role.create')->name('role.create');
    Route::livewire('/role/edit/{id}','pages::role.edit')->name('role.edit');

    Route::livewire('/permission','pages::permission.index')->name('permission.index');
    Route::livewire('/permission/create','pages::permission.create')->name('permission.create');
    Route::livewire('/permission/edit/{id}','pages::permission.edit')->name('permission.edit');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


});

require __DIR__.'/settings.php';
