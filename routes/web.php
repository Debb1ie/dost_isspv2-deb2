<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IsStrategyController;
use App\Http\Controllers\OrganizationProfileController;
use App\Http\Controllers\IctProjectController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ResourceRequirementsController;
use App\Http\Controllers\AgencyProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExternalAPIController;
use App\Http\Controllers\OrgStructureController;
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
        //Manage Agency Profile
        Route::get('/agency-profile', [AgencyProfileController::class, "index"])->name('agency-profile');
        Route::resource('/agency-profile', AgencyProfileController::class);
        Route::post('/store-agency-profile', [AgencyProfileController::class, "saveAgencyProfile"]);
        Route::get('/get-positions', [ExternalApiController::class, 'getPositions']);
        //Manage Vision / Mission Statements
        Route::post('/store-vision-mission', [AgencyProfileController::class, "saveVisionMission"]);

        //Manage Strategic Plan > IS Strategy
        Route::get('/get-sel-dbreq', [IsStrategyController::class, 'getDBReqs']);
        Route::get('/get-dbreq-list', [IsStrategyController::class, 'getDBReqList']);
        Route::get('/get-sel-is', [IsStrategyController::class, 'getPropIS']);
        Route::get('/get-is-list', [IsStrategyController::class, 'getPropISList']);
        Route::post('/store-proposed-is', [IsStrategyController::class, 'saveProposedIS']);
        Route::post('/store-db-req', [IsStrategyController::class, 'saveDBRequired']);
        Route::post('/store-is-strat', [IsStrategyController::class, 'saveISStrategy']);
        
        //  Part 1
        //Route::get('/part-one', [OrganizationProfileController::class, "index"])->name('part-one');
        Route::resource('/part-one', OrganizationProfileController::class);
        Route::get('/store-org', [OrganizationProfileController::class, "store"])->name('store-org');
        Route::resource('/store-org', OrganizationProfileController::class);
        Route::get('get-vis-mission', [OrganizationProfileController::class, 'getVisMission']);
        //Route::get('/store-annual', [OrganizationProfileController::class, "storePresentICT"])->name('store-annual');
        Route::post('/store-annual', [OrganizationProfileController::class, "storePresentICT"]);

        Route::get('/store-services', [OrganizationProfileController::class, "storeFrontlineServices"])->name('store-services');
        Route::post('/store-services', [OrganizationProfileController::class, "storeFrontlineServices"]);
        
        Route::get('/store-functionalChart', [OrganizationProfileController::class, "storeFunctional"])->name('store-functionalChart');
        Route::post('/store-functionalChart', [OrganizationProfileController::class, "storeFunctional"]);

        Route::get('/store-orgstruct', [OrganizationProfileController::class, "storeOrgStruct"])->name('store-orgstruct');
        Route::post('/store-orgstruct', [OrganizationProfileController::class, "storeOrgStruct"]);

        Route::get('/store-isplanner', [OrganizationProfileController::class, "storeISPlanner"])->name('store-isplanner');
        Route::post('/store-isplanner', [OrganizationProfileController::class, "storeISPlanner"]);

        Route::get('/store-major', [OrganizationProfileController::class, "storeMajor"])->name('store-major');
        Route::post('/store-major', [OrganizationProfileController::class,"storeMajor"]);

        Route::get('/store-stratConcern', [OrganizationProfileController::class, "storeStratConcern"])->name('store-stratConcern');
        Route::post('/store-stratConcern', [OrganizationProfileController::class, "storeStratConcern"]);

        Route::get('get-strategic-concerns', [OrganizationProfileController::class, 'getStrategicConcerns']);
        Route::get('get-major', [OrganizationProfileController::class, 'getMajorInput']);

        // Part 2

        // saving org structure
        Route::post('/store-org-struct', [OrgStructureController::class, "saveOrgStructure"]);

        Route::get('/store-stratConcern', [OrgStructureController::class, "storeStratConcern"])->name('store-stratConcern');
        Route::post('/store-stratConcern', [OrgStructureController::class, "storeStratConcern"]);

        Route::get('get-strategic-concerns', [OrgStructureController::class, 'getStrategicConcerns']);
        Route::get('get-major', [OrgStructureController::class, 'getMajorInput']);


        Route::get('/part-two', [IsStrategyController::class, "index"])->name('part-two');
        Route::resource('/part-two', IsStrategyController::class);

        Route::get('/store-conceptualDiagram', [IsStrategyController::class, "store"])->name('store-conceptualDiagram');
        Route::post('/store-conceptualDiagram', [IsStrategyController::class, "store"]);

        Route::get('/store-network', [IsStrategyController::class, "storeNetwork"])->name('store-network');
        Route::post('/store-network', [IsStrategyController::class, "storeNetwork"]);

        Route::get('/store-infoSystem', [IsStrategyController::class, "storeInfoSystem"])->name('store-infoSystem');
        Route::post('/store-infoSystem', [IsStrategyController::class, "storeInfoSystem"]);

        Route::get('/store-database', [IsStrategyController::class, "storeDatabase"])->name('store-database');
        Route::post('/store-database', [IsStrategyController::class, "storeDatabase"]);

        Route::get('get-infosystem', [IsStrategyController::class, 'getInfoSystem']);
        Route::get('get-database', [IsStrategyController::class, 'getDatabase']);

        //part 3
        Route::get('/part-three', [IctProjectController::class, "partThreePage"])->name('part-three');

        Route::get('/store-ict', [IctProjectController::class, "storeICTStruct"])->name('store-ict');
        Route::post('/store-ict', [IctProjectController::class, "storeICTStruct"]);

        Route::get('/store-internal', [IctProjectController::class, "storeInternalICT"])->name('store-internal');
        Route::post('/store-internal', [IctProjectController::class,"storeInternalICT"]);

        Route::get('/store-cross-agency', [IctProjectController::class, "storeCrossAgency"])->name('store-cross-agency');
        Route::post('/store-cross-agency', [IctProjectController::class,"storeCrossAgency"]);
        
        Route::get('/store-deliverables', [IctProjectController::class, "storeDeliverablesICT"])->name('store-deliverables');
        Route::post('/store-deliverables', [IctProjectController::class,"storeDeliverablesICT"]);

        Route::get('/store-cross-deliverables', [IctProjectController::class, "storeAgencyDeliverables"])->name('store-cross-deliverables');
        Route::post('/store-cross-deliverables', [IctProjectController::class,"storeAgencyDeliverables"]);

        Route::get('/store-pmf', [IctProjectController::class, "storePmf"])->name('store-pmf');
        Route::post('/store-pmf', [IctProjectController::class,"storePmf"]);

        Route::get('get-internal',[IctProjectController::class,'getInternal']);
        Route::get('get-cross',[IctProjectController::class,'getCrossAgency']);
        Route::get('get-pmf',[IctProjectController::class,'getPmf']);
        //part 4
        Route::get('/part-four', [ResourceRequirementsController::class, "partFourPage"])->name('part-four');

        Route::get('/store-resource-ict', [ResourceRequirementsController::class, "storeResourceICTStruct"])->name('store-resource-ict');
        Route::post('/store-resource-ict', [ResourceRequirementsController::class, "storeResourceICTStruct"]);
        Route::get('get-resource-ict', [ResourceRequirementsController::class, 'getResourceICTStruct']);

        //Report
        Route::get('/report', [ReportController::class, "reportPage"]);

        //Library
        // Route::get('/part-six', [LibraryController::class, "partSixPage"])->name('part-six');
        Route::get('/library', [LibraryController::class, "libraryPage"]);

        Route::get('/store-offices', [LibraryController::class, "storeOffices"])->name('store-offices');
        Route::post('/store-offices', [LibraryController::class, "storeOffices"]);
        Route::get('get-office', [LibraryController::class, 'getOffice']);

        Route::get('/store-offices-users', [LibraryController::class, "storeOfficeUsers"])->name('store-offices-users');
        Route::post('/store-offices-users', [LibraryController::class, "storeOfficeUsers"]);
        Route::get('get-office-user', [LibraryController::class, 'getOfficeUsers']);

        Route::get('/store-funding', [LibraryController::class, "storeFunding"])->name('store-funding');
        Route::post('/store-funding', [LibraryController::class, "storeFunding"]);

        Route::get('/store-agency', [LibraryController::class, "storeAgency"])->name('store-agency');
        Route::post('/store-agency', [LibraryController::class, "storeAgency"]);

        Route::get('/store-item', [LibraryController::class, "storeItem"])->name('store-item');
        Route::post('/store-item', [LibraryController::class, "storeItem"]);

        Route::get('get-agency', [LibraryController::class, 'getAgency']);
        Route::get('get-funding', [LibraryController::class, 'getFundingSource']);
        Route::get('get-item', [LibraryController::class, 'getItem']);
    });
    Route::get('/first-login', [DashboardController::class, "firstLoginPage"])->name('first-login');
    Route::post('/first-login-submit', [DashboardController::class, "firstLoginSubmit"])->name('first-login-submit');
});
