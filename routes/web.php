<?php

use App\Http\Controllers\{
    DashboardController,
    IsStrategyController,
    OrganizationProfileController,
    IctProjectController,
    ResourceRequirementsController,
    AgencyProfileController,
    ReportController,
    ExternalAPIController,
    OrgStructureController,
    StrategicPlanController
};
use App\Http\Controllers\Library\{
    LibraryController,
    AgencyController,
    OfficeController,
    ICTItemController,
    FundingSourceController,
    ItemCategoryController,
    UserAccountController,
    ISClassificationController
};
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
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


// Route::get('/csrf-token', function () {
//     return response()->json(['csrfToken' => csrf_token()]);
// });

Route::get('/', function () {
    return Inertia::render('Auth/Login', [
        'canResetPassword' => Route::has('password.request'),
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::middleware('checkUserFirstLogin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, "dashboardPage"])->name('dashboard');

        Route::get('/get-sp-ap-conditions/{agencyID}/{start}/{end}', [DashboardController::class, 'getSPAPConditions']);

        Route::get('/api/total-budget-data/{start}/{end}/{agencyID}', [DashboardController::class, 'getTotalBudgetData']);
        Route::get('/api/hr-data/{start}/{end}/{agencyID}', [DashboardController::class, 'fetchHRData']);
        Route::get('/api/info-systems-data/{start}/{end}/{agencyID}', [DashboardController::class, 'getInfoSystemsData']);
        Route::get('/api/ict-projects-data/{start}/{end}/{agencyID}', [DashboardController::class, 'getICTProjectsData']);
        Route::get('/api/agency-profiles/{start}/{end}/{agencyID}', [DashboardController::class, 'getAgencyProfiles']);
        Route::post('/update-status/{status}/{yrStart}/{yrEnd}', [DashboardController::class, 'updateStatus']);
        Route::post('/update-status-admin/{status}/{agencyID}/{sspID}/{remarks}', [DashboardController::class, 'updateStatusFromAdmin']);
        Route::get('/get-status/{start}/{end}/{agencyID?}', [DashboardController::class, 'getStatus']);
        Route::get('/get-admin/{usr_lvl}', [DashboardController::class, 'getAdmin']);
        Route::get('/api/hr-drilldown/{category}/{start}/{end}/{agency}', [DashboardController::class, 'fetchDrilldownData']);
        Route::get('/api/budget-drilldown/{category}/{start}/{end}/{agency}', [DashboardController::class, 'getDrilldownArrayBudget']);

        //Manage Agency Profile
        Route::resource('/agency-profile', AgencyProfileController::class);
        Route::get('/get-agency-profile/{start}/{end}/{agencyID}', [AgencyProfileController::class, 'getAgencyProfile']);
        Route::get('/get-agencies', [AgencyProfileController::class, 'getAgencies']);
        Route::get('/get-positions', [ExternalAPIController::class, 'getPositions']);
        Route::get('/get-vision-mission/{start}/{end}/{agencyID}', [AgencyProfileController::class, 'getVisionMission']);
        Route::get('/get-agency-id', [AgencyProfileController::class, 'getAgencyID']);
        Route::get('/get-agency-id-admin/{id}', [AgencyProfileController::class, 'getAgencyIDFromAdmin']);
        Route::get('/get-agn-code/{id}', [AgencyProfileController::class, 'getAgencyCode']);

        // Ensure specific route for Strategic Plan is defined
        Route::get('/strategic-plan', [StrategicPlanController::class, 'index'])->name('strategic-plan');
        Route::post('/update-rank', [StrategicPlanController::class, 'updateRanking']);

        // Manage Strategic Plan > Organizational Structure
        Route::get('/get-org-structure/{start}/{end}/{agencyID}', [OrgStructureController::class, 'getOrgStructure']);
        Route::get('/get-strat-concerns/{id}/{start}/{end}', [OrgStructureController::class, 'getStrategicConcerns']);
        Route::get('/get-ict-budget/{id}', [OrgStructureController::class, 'getICTBudget']);
        Route::get('/get-ict-uses/{id}', [OrgStructureController::class, 'getICTUses']);
        Route::get('/get-mfos/{ssp_id}', [OrgStructureController::class, 'getMFOs']);
        Route::get('/get-fund-sources', [OrgStructureController::class, 'getFundSources']);
        Route::delete('/del-strat_concern/{id}/{type}', [OrgStructureController::class, 'deleteStratConcern']);

        // Manage Strategic Plan > IS Strategy
        Route::get('/get-sel-dbreq/{id}', [IsStrategyController::class, 'getDBReqs']);
        Route::get('/get-dbreq-list/{start}/{end}/{agencyID}', [IsStrategyController::class, 'getDBReqList']);
        Route::get('/get-sel-is/{id}', [IsStrategyController::class, 'getPropIS']);
        Route::get('/get-is-list/{start}/{end}/{agencyID}', [IsStrategyController::class, 'getPropISList']);
        Route::get('/get-info-sys/{id}', [IsStrategyController::class, 'getInfoSys']);
        Route::get('/get-db-req/{id}', [IsStrategyController::class, 'getDBReq']);
        Route::delete('/del-is_strat/{id}/{type}', [IsStrategyController::class, 'deleteISStrat']);

        //Manage ICT Project
        Route::get('/get-ict-projects/{start}/{end}/{agencyID}', [IctProjectController::class, 'getICTProjects']);
        Route::get('/get-ict-projects-with-pagination/{start}/{end}/{agencyID}', [IctProjectController::class, 'getICTProjectsWithPagination']);
        Route::get('/get-resource-reqs', [IctProjectController::class, 'getResourceReqsList']);
        Route::get('/get-pmf', [IctProjectController::class, 'getPMFList']);
        Route::get('/get-info-proj/{id}', [IctProjectController::class, 'getInfoProj']);
        Route::delete('/del-ict_proj/{id}/{type}', [IctProjectController::class, 'deleteICTProject']);

        //Manage ICT Resource Requirements
        Route::get('/get-ict-items', [IctProjectController::class, 'getGroupedIctItems']);
        Route::get('/get-project-duration/{id}', [IctProjectController::class, 'getProjectDuration']);
        Route::get('/get-project-resources/{id}/{search?}/{classID}/{catID}/{revNo?}/{ictCategoryID}', [IctProjectController::class, 'getProjectResources']);
        Route::get('/get-proj-res-units/{id}', [IctProjectController::class, 'getProjectResourcesUnits']);
        Route::get('/get-item-cost/{id}', [IctProjectController::class, 'getItemCost']);
        Route::get('/get-item-info/{id}/{revNo?}', [IctProjectController::class, 'getItemInfo']);
        Route::get('/get-item-categories', [IctProjectController::class, 'getItemCategories']);
        Route::delete('/delete-ict-resource/{id}', [IctProjectController::class, 'destroyResourceReq']);
        Route::delete('/delete-pmf/{id}', [IctProjectController::class, 'destroyPMF']);

        //Manage PMF (Performance Measurement Framework)
        Route::get('/get-pmf/{id}/{search?}/{revNo?}/{ictCategoryID}', [IctProjectController::class, 'getPMF']);
        Route::get('/get-pmf-info/{id}/{revNo?}', [IctProjectController::class, 'getPMFInfo']);

        //Manage Resource Requirements
        //Office Productivity, Continuing Costs
        Route::get('/get-resource-ict', [ResourceRequirementsController::class, 'getResourceICTStruct']);
        Route::get('/get-resource-req/{id}/{start}/{end}/{search?}/{agencyID}/{classID}/{catID}/{revNo?}/{ictCategoryID}', [ResourceRequirementsController::class, 'getResourceRequirements']);
        Route::get('/get-res-info/{id}/{revNo?}', [ResourceRequirementsController::class, 'getResourceInfo']);
        Route::delete('/delete-resource-requirement/{id}', [ResourceRequirementsController::class, 'destroyResourceReq']);
        Route::delete('/delete-position/{id}/{type}', [ResourceRequirementsController::class, 'deletePosition']);

        // Manage Infrastructure Inventory

        //Validate Editable fields
        Route::middleware(['validateEditableSPAP'])->group(function () {
            Route::post('/store-agency-profile', [AgencyProfileController::class, 'saveAgencyProfile']);
            Route::post('/store-vision-mission', [AgencyProfileController::class, 'saveVisionMission']);
            Route::post('/store-org-outcome', [AgencyProfileController::class, 'saveOrgOutcome']);
            Route::get('/org-outcome', [AgencyProfileController::class, 'getOrgOutcomes']);
            Route::get('/office-name', [AgencyProfileController::class, 'fetchOfficeName']);
            Route::put('/{outcome_id}', [AgencyProfileController::class, 'updateAgencyOutcome']);
            Route::post('/store-org-struct', [OrgStructureController::class, 'saveOrgStructure']);
            Route::post('/store-stratConcern', [OrgStructureController::class, 'saveStratConcern']);
            Route::post('/store-proposed-is', [IsStrategyController::class, 'saveProposedIS']);
            Route::post('/store-db-req', [IsStrategyController::class, 'saveDBRequired']);
            Route::post('/store-is-strat', [IsStrategyController::class, 'saveISStrategy']);
            Route::post('/store-ict-project', [IctProjectController::class, 'saveICTProject']);
            Route::post('/store-ict-resource', [IctProjectController::class, 'storeResourceReq']);
            Route::post('/store-pmf', [IctProjectController::class, 'storePMF']);
            Route::post('/store-ict-structure', [ResourceRequirementsController::class, "storeResourceICTStruct"]);
            Route::post('/store-resource-req', [ResourceRequirementsController::class, "storeResourceReq"]);
            Route::post('/save-as-draft-agency', [AgencyProfileController::class, "saveAsDraftAgency"]);
            Route::post('/save-as-draft-org-structure', [OrgStructureController::class, "saveAsDraftOrgStructure"]);
            Route::post('/save-as-draft-is-strat', [IsStrategyController::class, "saveAsDraftISStrategy"]);
            Route::post('/save-as-draft-res-req', [ResourceRequirementsController::class, "saveAsDraftResReqs"]);
        });


        //Report
        Route::get('/report', [ReportController::class, "reportPage"]);
        Route::post('/report/store-pdf', [ReportController::class, "storePDFData"]);
        Route::get('/report/generate-pdf/{id}', [ReportController::class, "generatePDF"]);

        //Manage Library
        Route::get('/library', [LibraryController::class, "libraryPage"]);

        //Library > Agency / Institution
        //Route::get('/get-agencies', [AgencyController::class, "getAgency"]);
        Route::get('/get-agencies-with-pagination', [AgencyController::class, "getAgenciesWithPagination"]);
        Route::get('/get-agencies-library', [AgencyController::class, "getAgency"]);
        Route::get('/get-agency-list', [AgencyController::class, "getAgency"]);
        Route::post('/store-agency', [AgencyController::class, "saveAgency"]);
        Route::get('/check-existing-agency/{id}', [AgencyController::class, "checkExistingRecord"]);
        Route::delete('/del-agency/{id}', [AgencyController::class, "deleteAgency"]);

        //Library > Office
        Route::get('/get-offices', [OfficeController::class, "getOffice"]);
        Route::get('/get-officeList', [OfficeController::class, "getOfficeList"]);
        Route::post('/store-office', [OfficeController::class, "saveOffice"]);
        Route::delete('/del-office/{id}', [OfficeController::class, "deleteOffice"]);

        //Library > Funding Source
        Route::get('/get-funding', [FundingSourceController::class, "getFundingList"]); // needs to change
        Route::get('/get-funding-with-pagination', [FundingSourceController::class, "getFundingListWithPagination"]);
        Route::post('/store-funding', [FundingSourceController::class, "saveFunding"]);
        Route::delete('/del-funding/{id}', [FundingSourceController::class, "deleteFunding"]);

        //Library > ICT Category
        Route::get('/get-category', [ItemCategoryController::class, "getCategoryList"]);
        Route::post('/store-category', [ItemCategoryController::class, "saveCategory"]);
        Route::delete('/del-category/{id}', [ItemCategoryController::class, "deleteCategory"]);

        //Library > ICT Items
        Route::get('/get-items', [ICTItemController::class, "getItems"]);
        Route::get('/get-categories', [ICTItemController::class, "getItemCategories"]);
        Route::get('/get-units', [ICTItemController::class, "getUnits"]);
        Route::get('/get-itemList', [ICTItemController::class, "getItemList"]);
        Route::post('/store-item', [ICTItemController::class, "saveItem"]);
        Route::delete('/del-item/{id}', [ICTItemController::class, "deleteItem"]);

         //Library > IS Classification
         Route::get('/get-is-classification', [ISClassificationController::class, "getISClassifications"]);
         Route::get('/get-is-class', [ISClassificationController::class, "getISClass"]);
         Route::post('/store-is-classification', [ISClassificationController::class, "saveClassification"]);
         Route::delete('/del-is-classification/{id}', [ISClassificationController::class, "deleteClassification"]);

        //Library > User Accounts
        Route::get('/get-users', [UserAccountController::class, "getUsers"]);
        Route::get('/get-agency-offices/{agencyID}', [UserAccountController::class, "getOffices"]);
        Route::post('/store-user', [UserAccountController::class, "saveUser"]);
        Route::delete('/del-user/{id}', [UserAccountController::class, "deleteUser"]);
        Route::get('/auto-suggest-user/{query}', [UserAccountController::class, "getSuggestedNames"]);
        Route::post('/send-invite-confirmation', [UserAccountController::class, 'sendInviteConfirmation']);


        //Get ISSP versions if any
        Route::get('/get-versions/{id}/{start}/{end}', [StrategicPlanController::class, "getVersions"]);
        // Route::get('/get-version-no', [StrategicPlanController::class, "getVersionNo"]);
        Route::get('/get-revisions/{mainSection}/{agencyID}/{start}/{end}/{tabSection}/{sspID}/{revNo?}', [StrategicPlanController::class, "getRevisions"]);
        Route::get('/get-all-revisions/{mainSection}/{agencyID}/{start}/{end}/{tabSection}/{sspID}/{revNo?}', [StrategicPlanController::class, "getAllRevisions"]);
    });

    Route::get('/first-login', [DashboardController::class, 'firstLoginPage'])->name('first-login');
    Route::post('/first-login-submit', [DashboardController::class, 'firstLoginSubmit'])->name('first-login-submit');
});
