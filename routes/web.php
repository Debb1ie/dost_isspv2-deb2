<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IsStrategyController;
use App\Http\Controllers\OrganizationProfileController;
use App\Http\Controllers\IctProjectController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/hello', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::get('/', function () {
    return redirect('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',

])->group(function () {

    Route::middleware('checkUserFirstLogin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, "dashboardPage"])->name('dashboard');
        //  Part 1

        Route::get('/part-one', [OrganizationProfileController::class, "index"])->name('part-one');
        Route::resource('/part-one', OrganizationProfileController::class);

        Route::get('/store-org', [OrganizationProfileController::class, "store"])->name('store-org');
        Route::resource('/store-org', OrganizationProfileController::class);

        Route::get('/store-annual', [OrganizationProfileController::class, "storePresentICT"])->name('store-annual');
        Route::resource('/store-annual', OrganizationProfileController::class);
        // Part 2
        Route::get('/part-two', [IsStrategyController::class, "partTwoPage"])->name('part-two');
        Route::get('/part-three', [IctProjectController::class, "partThreePage"])->name('part-three');

    });
    Route::get('/first-login', [DashboardController::class, "firstLoginPage"])->name('first-login');
    Route::post('/first-login-submit', [DashboardController::class, "firstLoginSubmit"])->name('first-login-submit');
});
