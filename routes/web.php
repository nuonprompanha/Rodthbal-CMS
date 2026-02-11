<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\SermonTblController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\HomeCarouselController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Models\HomeCarouselImage;
use App\Models\sermon_tbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $carousels = HomeCarouselImage::latest()->get();
    $sermons = sermon_tbl::latest()->take(3)->get();

    return view('welcome', compact('carousels', 'sermons'));
});

Route::get('/sermons/all', function () {
    $sermons = sermon_tbl::latest()->get();

    return view('home-all-sermon', compact('sermons'));
})->name('home.sermons.all');



Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Budget management routes
    Route::get('/Admin/budget', [BudgetController::class, 'index'])->name('Admin.budget');

    Route::resource('budgets', BudgetController::class);

    Route::prefix('Admin')->name('Admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);
        Route::resource('departments', DepartmentController::class)->only(['store', 'update', 'destroy']);
        Route::resource('roles', RoleController::class)->only(['store', 'update', 'destroy']);
        Route::resource('permissions', PermissionController::class)->only(['store', 'update', 'destroy']);
        Route::get('user-required', [UserController::class, 'required'])->name('users.required');
        Route::get('user-suspend', [UserController::class, 'suspended'])->name('users.suspended');
        Route::patch('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');

        Route::view('members/register', 'Admin.members.register')->name('members.register');
        Route::post('members', function (Request $request) {
            return back()->with('success', 'Member registration submitted.');
        })->name('members.store');

        Route::get('members', function () {
            $members = $sampleMembers();
            return view('Admin.members.index', ['members' => $members]);
        })->name('members.index');

        Route::get('members/{member}', function ($memberId) {
            $members = $sampleMembers();
            $member = $members->firstWhere('id', (int) $memberId);
            abort_unless($member, 404);

            return view('Admin.members.show', [
                'member' => $member,
            ]);
        })->name('members.show');
    });
    // web controller dashboard
    Route::get('/Admin/web-controll', function () {
        return view('Admin.web-controll.index');
    })->name('Admin.web-controll');

    Route::prefix('Admin/web-controll')->name('admin.web-controll.')->group(function () {
        Route::resource('home-carousel', HomeCarouselController::class)
            ->parameters(['home-carousel' => 'carousel'])
            ->except(['show']);
    });

    // Sermon management routes
    Route::get('/Admin/web-controll/sermons', [SermonTblController::class, 'index'])->name('Admin.sermon');
    Route::resource('sermons', SermonTblController::class);
});

// Admin author login page
Route::get('/Admin/login', function () {
    // ensure post-login redirects back to admin dashboard
    session(['url.intended' => route('Admin.dashboard')]);
    return view('Admin.Author.login');
})->name('admin.login');

// Admin dashboard: show dashboard when authenticated, otherwise redirect to admin login
Route::get('/Admin', function () {
    if (auth()->check()) {
        return view('Admin.dashboard');
    }
    return redirect()->route('admin.login');
})->name('Admin.dashboard');
require __DIR__.'/auth.php';

