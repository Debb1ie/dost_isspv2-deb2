<?php

use App\Http\Controllers\{
    DashboardController,
    IsStrategyController,
    OrganizationProfileController,
    IctProjectController,
    LibraryController,
    ResourceRequirementsController,
    AgencyProfileController,
    ReportController,
    ExternalAPIController,
    OrgStructureController,
    StrategicPlanController
};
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

Route::get('/', function () {
    return redirect('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    Route::middleware('checkUserFirstLogin')->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'dashboardPage'])->name('dashboard');
        
        // Manage Agency Profile
        Route::resource('/agency-profile', AgencyProfileController::class);
        Route::post('/store-agency-profile', [AgencyProfileController::class, 'saveAgencyProfile']);
        Route::post('/store-vision-mission', [AgencyProfileController::class, 'saveVisionMission']);
        Route::get('/get-positions', [ExternalAPIController::class, 'getPositions']);

        // Manage Strategic Plan > Organizational Structure
        Route::get('/strategic-plan', [OrgStructureController::class, 'index']);
        Route::get('/get-org-structure', [OrgStructureController::class, 'getOrgStructure']);
        Route::get('/get-strat-concerns/{id}', [OrgStructureController::class, 'getStrategicConcerns']);
        Route::get('/get-ict-budget', [OrgStructureController::class, 'getICTBudget']);
        Route::get('/get-mfos', [OrgStructureController::class, 'getMFOs']);
        Route::post('/store-org-struct', [OrgStructureController::class, 'saveOrgStructure']);
        Route::post('/store-stratConcern', [OrgStructureController::class, 'saveStratConcern']);
        
        // Ensure specific route for Strategic Plan is defined
        Route::get('/strategic-plan', [StrategicPlanController::class, 'index'])->name('strategic-plan');
        Route::get('/strategic-plan/concerns/{id}', [StrategicPlanController::class, 'getStrategicConcerns']);

        // Manage Strategic Plan > IS Strategy
        Route::get('/get-sel-dbreq', [IsStrategyController::class, 'getDBReqs']);
        Route::get('/get-dbreq-list', [IsStrategyController::class, 'getDBReqList']);
        Route::get('/get-sel-is', [IsStrategyController::class, 'getPropIS']);
        Route::get('/get-is-list', [IsStrategyController::class, 'getPropISList']);
        Route::post('/store-proposed-is', [IsStrategyController::class, 'saveProposedIS']);
        Route::post('/store-db-req', [IsStrategyController::class, 'saveDBRequired']);
        Route::post('/store-is-strat', [IsStrategyController::class, 'saveISStrategy']);
        
        // Part 1
        Route::resource('/part-one', OrganizationProfileController::class);
        Route::post('/store-annual', [OrganizationProfileController::class, 'storePresentICT']);
        Route::post('/store-services', [OrganizationProfileController::class, 'storeFrontlineServices']);
        Route::post('/store-functionalChart', [OrganizationProfileController::class, 'storeFunctional']);
        Route::post('/store-orgstruct', [OrganizationProfileController::class, 'storeOrgStruct']);
        Route::post('/store-isplanner', [OrganizationProfileController::class, 'storeISPlanner']);
        Route::post('/store-major', [OrganizationProfileController::class, 'storeMajor']);
        Route::get('/get-vis-mission', [OrganizationProfileController::class, 'getVisMission']);
        
        // Part 2
        Route::get('/get-strategic-concerns', [OrgStructureController::class, 'getStrategicConcerns']);
        Route::get('/get-major', [OrgStructureController::class, 'getMajorInput']);
        
        // Part 3
        Route::get('/part-three', [IctProjectController::class, 'partThreePage'])->name('part-three');
        Route::post('/store-ict', [IctProjectController::class, 'storeICTStruct']);
        Route::post('/store-internal', [IctProjectController::class, 'storeInternalICT']);
        Route::post('/store-cross-agency', [IctProjectController::class, 'storeCrossAgency']);
        Route::post('/store-deliverables', [IctProjectController::class, 'storeDeliverablesICT']);
        Route::post('/store-cross-deliverables', [IctProjectController::class, 'storeAgencyDeliverables']);
        Route::post('/store-pmf', [IctProjectController::class, 'storePmf']);
        Route::get('/get-internal', [IctProjectController::class, 'getInternal']);
        Route::get('/get-cross', [IctProjectController::class, 'getCrossAgency']);
        Route::get('/get-pmf', [IctProjectController::class, 'getPmf']);
        
        // Part 4
        Route::get('/part-four', [ResourceRequirementsController::class, 'partFourPage'])->name('part-four');
        Route::post('/store-resource-ict', [ResourceRequirementsController::class, 'storeResourceICTStruct']);
        Route::get('/get-resource-ict', [ResourceRequirementsController::class, 'getResourceICTStruct']);
        
        // Report
        Route::get('/report', [ReportController::class, 'reportPage']);
        
        // Library
        Route::get('/library', [LibraryController::class, 'libraryPage']);
        Route::post('/store-offices', [LibraryController::class, 'storeOffices']);
        Route::post('/store-offices-users', [LibraryController::class, 'storeOfficeUsers']);
        Route::post('/store-funding', [LibraryController::class, 'storeFunding']);
        Route::post('/store-agency', [LibraryController::class, 'storeAgency']);
        Route::post('/store-item', [LibraryController::class, 'storeItem']);
        Route::get('/get-office', [LibraryController::class, 'getOffice']);
        Route::get('/get-office-user', [LibraryController::class, 'getOfficeUsers']);
        Route::get('/get-agency', [LibraryController::class, 'getAgency']);
        Route::get('/get-funding', [LibraryController::class, 'getFundingSource']);
        Route::get('/get-item', [LibraryController::class, 'getItem']);
    });
    
    Route::get('/first-login', [DashboardController::class, 'firstLoginPage'])->name('first-login');
    Route::post('/first-login-submit', [DashboardController::class, 'firstLoginSubmit'])->name('first-login-submit');
});
