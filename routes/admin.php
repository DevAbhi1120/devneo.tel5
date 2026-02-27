<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TimesheetController;
use App\Http\Controllers\Admin\ClaimSummaryController;
use App\Http\Controllers\Admin\ClaimProgressScheduleController;
use App\Http\Controllers\Admin\ProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\Admin\VariationController;
use App\Http\Controllers\Admin\EOTController;
use App\Http\Controllers\Admin\PlantController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\PaymentRuleController;
use App\Http\Controllers\Admin\UserPaymentFrequencyController;
use App\Http\Controllers\Admin\AdminTimesheetController;
use App\Http\Controllers\Admin\ProjectRegionController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\SubContractorController;
use App\Http\Controllers\Admin\DocketController;
use App\Http\Controllers\Admin\FuelDocketController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\DocumentCategoriesController;
use App\Http\Controllers\Admin\CashFlowController;
use App\Http\Controllers\Admin\SpendMoneyController;
use App\Http\Controllers\Admin\ReceiveMoneyController;
use App\Http\Controllers\Admin\ReceiptController;
use App\Http\Controllers\Admin\DiaryController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\ForecastController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectReportController;
use App\Http\Controllers\Admin\CashflowReportController;
use App\Http\Controllers\Admin\SupplierReportController;
use App\Http\Controllers\Admin\HrReportController;
use App\Http\Controllers\Admin\OfficeAssetController;
use App\Http\Controllers\Admin\CheckListController;
use App\Http\Controllers\Admin\NewCheckListController;
use App\Http\Controllers\Admin\ExpenseClaimController;
use App\Http\Controllers\Admin\DiaryProductController;
use Illuminate\Support\Facades\Route;


// Admin routes
Route::group(['prefix' => 'admin','middleware' => ['auth']], function() {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('logout', [DashboardController::class, 'logout'])->name('admin.logout');
    
    // Email Templates
    Route::get('email/template', [EmailController::class, 'index'])->name('admin.email.template');
    Route::get('email/{id}', [EmailController::class, 'show'])->name('admin.email.show');
    Route::post('email/update', [EmailController::class, 'update'])->name('admin.email.update');
    Route::get('testmail', [EmailController::class, 'testmail'])->name('admin.email.test.mail');

    /* Role Management*/
    Route::get('role/list', [RoleController::class, 'index'])->name('admin.role.index');
    Route::get('role/add', [RoleController::class, 'create'])->name('admin.role.create');
    Route::post('role/store', [RoleController::class, 'store'])->name('admin.role.store');
    Route::get('role/edit/{id}', [RoleController::class, 'edit'])->name('admin.role.edit');
    Route::post('role/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
    Route::post('update/permissions', [RoleController::class, 'RoleUpdatePermissions'])->name('admin.update.permissions');
    Route::get('role/delete/{id}', [RoleController::class, 'destroy'])->name('admin.role.delete');
    Route::get('role/permissions', [RoleController::class, 'getRolePermissions'])->name('admin.role.permissions');

    /* User Management*/
    Route::get('my-detail/{id}', [UserController::class, 'EditMyDetail'])->name('admin.edit.my.detail');
    Route::post('my-detail/{id}', [UserController::class, 'UpdateMyDetail'])->name('admin.update.my.detail');
    Route::get('user/configuration', [UserController::class, 'configuration'])->name('admin.user.configuration');
    Route::get('change/password', [UserController::class, 'ChangePasswordUser'])->name('admin.change.password.index');
    Route::post('change/password', [UserController::class, 'UpdatePassword'])->name('admin.change.password.update');

    Route::post('user/certificate/title/list', [UserController::class, 'getUserCertificateTitleList'])->name('admin.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [UserController::class, 'UserCertificateTitleCreate'])->name('admin.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [UserController::class, 'UserCertificateTitleEdit'])->name('admin.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [UserController::class, 'UserCertificateTitleUpdate'])->name('admin.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [UserController::class, 'UserCertificateTitleDelete'])->name('admin.user.title.certificate.delete');

    Route::post('user/employment/type/list', [UserController::class, 'getUserEmploymentTypeList'])->name('admin.user.employment.type.list');
    Route::post('user/employment/type/create', [UserController::class, 'UserEmploymentTypeCreate'])->name('admin.user.employment.type.create');
    Route::get('user/employment/type/{id}', [UserController::class, 'UserEmploymentTypeEdit'])->name('admin.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [UserController::class, 'UserEmploymentTypeUpdate'])->name('admin.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [UserController::class, 'UserEmploymentTypeDelete'])->name('admin.user.employment.type.delete');

    Route::post('user/payment/frequency/list', [UserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('admin.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [UserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('admin.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [UserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('admin.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [UserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('admin.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [UserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('admin.user.payment.frequency.delete');

    Route::get('timesheet/list/{id?}', [AdminTimesheetController::class, 'index'])->name('admin.timesheet.list.index');
    Route::post('timesheet/datatable/list/{id?}', [AdminTimesheetController::class, 'getTimesheetDataTable'])->name('admin.timesheet.datatable.list');
    Route::get('timesheet/add', [AdminTimesheetController::class, 'create'])->name('admin.timesheet.user.add');
    Route::post('timesheet/store', [AdminTimesheetController::class, 'store'])->name('admin.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [AdminTimesheetController::class, 'edit'])->name('admin.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [AdminTimesheetController::class, 'update'])->name('admin.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [AdminTimesheetController::class, 'delete'])->name('admin.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [AdminTimesheetController::class, 'ShowTimeSheet'])->name('admin.timesheet.user.show');

    Route::get('/admin/timesheets/export/{id?}', [AdminTimesheetController::class, 'exportExcel'])->name('admin.timesheets.export');


    Route::get('user/list', [UserController::class, 'index'])->name('admin.user.index');
    Route::get('user/add', [UserController::class, 'create'])->name('admin.user.create');
    Route::post('user/store', [UserController::class, 'store'])->name('admin.user.store');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
    Route::post('user/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
    Route::get('user/delete/{id}', [UserController::class, 'destroy'])->name('admin.user.delete');
    Route::post('user/delete-attachment', [UserController::class, 'DeleteAttachment'])->name('admin.user.deleteAttachment');


    //Route::get('change-password', [UserController::class, 'ChangePasswordUser'])->name('admin.change.password.index');
    //Route::post('change-password', [UserController::class, 'UpdatePassword'])->name('admin.change.password.update');

    /* Permission Management*/
    Route::get('permission/list', [PermissionController::class, 'index'])->name('admin.permission.index');
    Route::get('permission/add', [PermissionController::class, 'create'])->name('admin.permission.create');
    Route::post('permission/store', [PermissionController::class, 'store'])->name('admin.permission.store');
    Route::get('permission/edit/{id}', [PermissionController::class, 'edit'])->name('admin.permission.edit');
    Route::post('permission/update/{id}', [PermissionController::class, 'update'])->name('admin.permission.update');
    Route::get('permission/delete/{id}', [PermissionController::class, 'destroy'])->name('admin.permission.delete');

    /* User Certificates or Qualifications Management */
    Route::post('user/add-certificate', [UserController::class, 'InsertCertificate'])->name('admin.user.add.certificate');
    Route::post('user/edit-certificate/{id}', [UserController::class, 'EditCertificate'])->name('admin.user.edit.certificate');
    Route::post('user/update-certificate/{id}', [UserController::class, 'UpdateCertificate'])->name('admin.user.update.certificate');
    Route::post('user/view-attachment', [UserController::class, 'ViewAttachment'])->name('admin.user.view.attachment');
    Route::post('user/store-attachment', [UserController::class, 'UploadAttachment'])->name('admin.user.store.attachment');
    Route::post('user/certificate/delete/{id}', [UserController::class, 'DestroyCertificate'])->name('admin.user.certificate.delete');

    /* Client Management*/
    Route::get('client/list', [ClientController::class, 'index'])->name('admin.client.index');
    Route::get('client/add', [ClientController::class, 'create'])->name('admin.client.create');
    Route::post('client/store', [ClientController::class, 'store'])->name('admin.client.store');
    Route::get('client/edit/{id}', [ClientController::class, 'edit'])->name('admin.client.edit');
    Route::post('client/update/{id}', [ClientController::class, 'update'])->name('admin.client.update');
    Route::post('client/status/update/{id}', [ClientController::class, 'StatusUpdate'])->name('admin.client.status.update');
    Route::get('client/view/{id}', [ClientController::class, 'show'])->name('admin.client.view');
    Route::get('client/delete/{id}', [ClientController::class, 'delete'])->name('admin.client.delete');
    Route::get('client/search', [ClientController::class, 'search'])->name('admin.client.search');
    Route::get('client/export/{id?}', [ClientController::class, 'DownloadClientList'])->name('admin.client.export');

    /* Project Management*/
    Route::get('project/configuration', [ProjectController::class, 'configuration'])->name('admin.project.configuration');
    Route::post('project/configuration/store', [ProjectController::class, 'configurationStore'])->name('admin.project.configuration.store');
    Route::get('project/configuration/delete', [ProjectController::class, 'configurationDelete'])->name('admin.project.configuration.delete');
    Route::post('project/configuration/code/category/list', [ProjectController::class, 'ProjectCodeCategoryList'])->name('admin.project.configuration.code.category.list');
    Route::post('project/configuration/code/category/create', [ProjectController::class, 'ProjectCodeCategorySave'])->name('admin.project.configuration.code.category.create');
    Route::get('project/configuration/code/category/{id}', [ProjectController::class, 'ProjectCodeCategoryEdit'])->name('admin.project.configuration.code.category.edit');
    Route::post('project/configuration/code/category/{id}', [ProjectController::class, 'ProjectCodeCategorySave'])->name('admin.project.configuration.code.category.update');
    Route::get('project/configuration/code/category/delete/{id}', [ProjectController::class, 'ProjectCodeCategoryDelete'])->name('admin.project.configuration.code.category.delete');

    Route::post('project/configuration/plant/type/list', [ProjectController::class, 'ProjectConfigPlantTypeList'])->name('admin.project.configuration.plant.type.list');
    Route::post('project/configuration/plant/type/create', [ProjectController::class, 'ProjectConfigPlantTypeSave'])->name('admin.project.configuration.plant.type.store');
    Route::get('project/configuration/plant/type/{id}', [ProjectController::class, 'ProjectConfigPlantTypeEdit'])->name('admin.project.configuration.plant.type.edit');
    Route::post('project/configuration/plant/type/update/{id}', [ProjectController::class, 'ProjectConfigPlantTypeSave'])->name('admin.project.configuration.plant.type.update');
    Route::get('project/configuration/plant/type/delete/{id}', [ProjectController::class, 'ProjectConfigPlantTypeDelete'])->name('admin.project.configuration.plant.type.delete');


    Route::post('project/configuration/plant/capacity/list', [ProjectController::class, 'ProjectConfigPlantCapacityList'])->name('admin.project.configuration.plant.capacity.list');
    Route::get('project/configuration/plant/types', [ProjectController::class, 'ProjectConfigPlantTypes'])->name('admin.project.configuration.plant.types');
    Route::post('project/configuration/plant/capacity/create', [ProjectController::class, 'ProjectConfigPlantCapacitySave'])->name('admin.project.configuration.plant.capacity.store');
    Route::get('project/configuration/plant/capacity/edit/{id}', [ProjectController::class, 'ProjectConfigPlantCapacityEdit'])->name('admin.project.configuration.plant.capacity.edit');
    Route::post('project/configuration/plant/capacity/update/{id}', [ProjectController::class, 'ProjectConfigPlantCapacitySave'])->name('admin.project.configuration.plant.capacity.update');
    Route::get('project/configuration/plant/capacity/delete/{id}', [ProjectController::class, 'ProjectConfigPlantCapacityDelete'])->name('admin.project.configuration.plant.capacity.delete');

     // project configuration region
    Route::post('project/configuration/project/region/list', [ProjectRegionController::class, 'ProjectConfigProjectRegionList'])->name('admin.project.configuration.project.region.list');
    Route::get('project/configuration/project/region/{id}', [ProjectRegionController::class, 'ProjectConfigProjectRegionEdit'])->name('admin.project.configuration.project.region.edit');
    Route::post('project/configuration/project/region/update/{id}', [ProjectRegionController::class, 'ProjectConfigProjectRegionSave'])->name('admin.project.configuration.project.region.update');
    Route::post('project/configuration/project/region/update', [ProjectRegionController::class, 'ProjectConfigProjectRegionSave'])->name('admin.project.configuration.project.region.store');
    Route::get('project/configuration/project/delete/{id}', [ProjectRegionController::class, 'ProjectConfigProjectRegionDelete'])->name('admin.project.configuration.project.region.delete');

    Route::get('project/list', [ProjectController::class, 'index'])->name('admin.project.index');
    Route::post('project/datatable/list', [ProjectController::class, 'ProjectDatatable'])->name('admin.project.datatable');
    Route::match(['get','post'],'project/add', [ProjectController::class, 'create'])->name('admin.project.create');
    Route::get('project/edit/{id}', [ProjectController::class, 'edit'])->name('admin.project.edit');
    Route::match(['get','post'],'project/store', [ProjectController::class, 'store'])->name('admin.project.store');
    Route::get('project/get/client', [ProjectController::class, 'getClient'])->name('admin.project.get.client');
    Route::post('project/client/create', [ProjectController::class, 'insertClient'])->name('admin.project.client.store');
    Route::get('project/get/bankguarantee/amount', [ProjectController::class, 'getBankGuaranteeAmount'])->name('admin.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [ProjectController::class, 'getCashRetentionsAmount'])->name('admin.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [ProjectController::class, 'delete'])->name('admin.project.delete');
    Route::post('project/number/generate', [ProjectController::class, 'getProjectNumberGenerate'])->name('admin.project.number.generate');

    // Project material route
    Route::match(['get','post'],'project/material/list', [ProjectController::class, 'ProjectMaterialList'])->name('admin.project.material.list');
    Route::post('project/material/store', [ProjectController::class, 'SaveMaterials'])->name('admin.project.material.store');
    Route::get('project/material/edit/{id}', [ProjectController::class, 'EditMaterials'])->name('admin.project.material.edit');
    Route::post('project/material/update/{id}', [ProjectController::class, 'UpdateMaterials'])->name('admin.project.material.update');
    Route::get('project/material/delete/{id}', [ProjectController::class, 'DeleteMaterials'])->name('admin.project.material.delete');
    Route::get('project/material/addtodairy', [ProjectController::class, 'UpdateAddToDairy'])->name('admin.project.material.addtodairy');
    
    Route::get('project/material/listing', [ProjectController::class, 'materialListing'])->name('admin.project.material.listing');
    Route::get('project/material/create/{pid}', [ProjectController::class, 'createMaterial'])->name('admin.project.material.create');

    Route::get('project/material/edit-material/{id}/{pid}', [ProjectController::class, 'editMaterialData'])->name('admin.project.material.editMaterial');

    Route::get('project/material/search', [ProjectController::class, 'searchMaterial'])->name('admin.project.material.search');

    // Project plant route
    Route::post('project/plantId/autocomplete', [ProjectController::class, 'ProjectAutocomplete'])->name('admin.project.plant.id.autocomplete');
    Route::post('project/plant/list', [ProjectController::class, 'ProjectPlantList'])->name('admin.project.plant.list');
    Route::post('project/plant/store', [ProjectController::class, 'SavePlant'])->name('admin.project.plant.store');
    Route::get('project/plant/edit/{id}', [ProjectController::class, 'EditPlant'])->name('admin.project.plant.edit');
    Route::post('project/plant/update/{id}', [ProjectController::class, 'UpdatePlant'])->name('admin.project.plant.update');
    Route::get('project/plant/delete/{id}', [ProjectController::class, 'DeletePlant'])->name('admin.project.plant.delete');
    Route::get('project/plant/addtodairy', [ProjectController::class, 'UpdatePlantAddToDairy'])->name('admin.project.plant.addtodairy');

    // Project labour route
    Route::get('project/labour/create/{pid}', [ProjectController::class, 'AddLabour'])->name('admin.project.labour.create');
    Route::get('project/labour/listing', [ProjectController::class, 'labourListing'])->name('admin.project.labour.listing');
    Route::get('project/labour/edit-labour/{id}/{pid}', [ProjectController::class, 'editLabourData'])->name('admin.project.labour.editLabour');

    
    // Route::get('project/labour/get-labour-neo-latest-record', [ProjectController::class, 'getLabourNeoLatestRecord'])->name('admin.project.labour.getLabourNeoLatestRecord');
    Route::match(['get','post'],'project/labour/list', [ProjectController::class, 'ProjectLabourList'])->name('admin.project.labour.list');
    Route::match(['get','post'],'project/labour/autocomplete', [ProjectController::class, 'AutocompleteLabour'])->name('admin.project.labour.autocomplete');
    Route::post('project/labour/store', [ProjectController::class, 'Savelabour'])->name('admin.project.labour.store');
    Route::get('project/labour/edit/{id}', [ProjectController::class, 'EditLabour'])->name('admin.project.labour.edit');
    Route::post('project/labour/update/{id}', [ProjectController::class, 'UpdateLabour'])->name('admin.project.labour.update');
    Route::get('project/labour/delete/{id}', [ProjectController::class, 'DeleteLabour'])->name('admin.project.labour.delete');
    Route::get('project/labour/addtodairy', [ProjectController::class, 'UpdateLabourAddToDairy'])->name('admin.project.labour.addtodairy');
    Route::get('project/labour/search', [ProjectController::class, 'search'])->name('admin.project.labour.search');
    Route::get('project/labour/export/{id?}', [ProjectController::class, 'DownloadProjectLabourList'])->name('admin.project.labour.export');
    
    //  My Project Register route
    Route::get('my/project/register/{id}', [ProjectController::class, 'MyProjectRegister'])->name('admin.my.project.register');
    Route::get('project/register/list', [ProjectController::class, 'MyProjectRegisterList'])->name('admin.my.project.register.list');
    Route::post('project/register/datatable/list', [ProjectController::class, 'MyProjectRegisterDatatableList'])->name('admin.my.project.register.datatable.list');
    Route::get('project/export/{id?}', [ProjectController::class, 'DownloadProjectList'])->name('admin.project.export');

    //Job Cash Control
    Route::get('project/job/cost/control/{project_id}', [ProjectController::class, 'getJobCostControl'])->name('admin.job.cost.control');

    Route::post('/project/update-status', [ProjectController::class, 'updateStatus'])->name('admin.project.update.status');
    // Invoice summary
    
    // Old routes
    // Route::get('project/invoice/summary/list/{id}', [ProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('admin.project.invoice.summary');
    // Route::get('project/invoice/create/summary/{id}', [ProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('admin.project.create.invoice.summary');
    // Route::get('project/invoice/edit/summary/{project_id}/{id}', [ProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('admin.project.edit.invoice.summary');
    
    //New Routes
    Route::get('project/claim/progress/summary/list/{id}', [ProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('admin.project.invoice.summary');
    Route::get('project/create/claim/payment/summaryy/{id}', [ProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('admin.project.create.invoice.summary');
    
    Route::post('project/invoice/summary/store/{id}', [ProjectClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('admin.project.store.invoice.summary');
    Route::post('project/invoice/summary/datatable/{id}', [ProjectClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('admin.project.invoice.summary.datatable');
    Route::get('project/claim/payment/edit/summary/{project_id}/{id}', [ProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('admin.project.edit.invoice.summary');
    Route::post('project/invoice/summary/update/{project_id}/{id}', [ProjectClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('admin.project.update.invoice.summary');

    // Claim progress summary
    Route::get('project/claim/progress/summary/{id}', [ClaimSummaryController::class, 'getClaimSummary'])->name('admin.project.claim.summary');
    Route::get('project/download/claim/summary/{id}', [ClaimSummaryController::class, 'DownloadClaimSummary'])->name('admin.project.download.claim.summary');
    Route::get('project/create/claim/payment/summary/{id}', [ClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('admin.project.create.claim.summary');
    Route::post('project/store/claim/payment/summary/{id}', [ClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('admin.project.store.claim.summary');
    Route::get('project/claim/payment/summary/list/{id}', [ClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('admin.project.claim.payment.summary.list');
    Route::post('project/claim/payment/summary/datatable/{id}', [ClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('admin.project.claim.payment.summary.datatable');
    Route::post('project/claim/payment/summary/status/update/', [ClaimSummaryController::class, 'PaymentClaimSummaryStatusUpdate'])->name('admin.project.claim.payment.status.update');
    Route::post('project/claim/amount/paid/update/', [ClaimSummaryController::class, 'AmountPaidUpdate'])->name('admin.project.amount.paid.update');

    Route::post('project/claim/amount/update', [ClaimSummaryController::class, 'updateClaimValue'])
     ->name('admin.project.claim.schedule.update');

    // Claim progress schedule
    Route::get('project/create/claim/progress/schedule/{id}', [ClaimProgressScheduleController::class, 'CreateClaim'])->name('admin.project.create.claim.progress.schedule');
    Route::post('project/claim/progress/schedule/store/{id}', [ClaimProgressScheduleController::class, 'StoreClaim'])->name('admin.project.store.claim.progress.schedule');

    // Variations Register
    Route::get('project/variations/{id}', [VariationController::class, 'getVariationList'])->name('admin.project.variation.list');
    Route::post('project/variations/datatable/{id}', [VariationController::class, 'getVariationDatatableList'])->name('admin.project.variation.datatable.list');
    Route::get('project/variation/add/{id}', [VariationController::class, 'CreateVariation'])->name('admin.project.variation.create');
    Route::post('project/variation/save/{id}', [VariationController::class, 'SaveVariation'])->name('admin.project.variation.save');
    Route::get('project/variation/edit/{id}/{project_id}', [VariationController::class, 'EditVariation'])->name('admin.project.variation.edit');
    Route::get('project/download/variation/{id}', [VariationController::class, 'DownloadVariation'])->name('admin.project.download.variation');
    Route::post('project/variation/status/update/', [VariationController::class, 'VariationStatusUpdate'])->name('admin.project.variation.status.update');
    Route::get('project/variation/{variation}/download-pdf',[VariationController::class, 'downloadPdf'])->name('admin.project.variation.download.pdf');

    // ETO Register
    Route::get('project/eot/{id}', [EOTController::class, 'getEotList'])->name('admin.project.eot.list');
    Route::post('project/eot/datatable/{id}', [EOTController::class, 'getEotDatatableList'])->name('admin.project.eot.datatable.list');
    Route::get('project/eot/add/{id}', [EOTController::class, 'CreateEot'])->name('admin.project.eot.create');
    Route::post('project/eot/save/{id}', [EOTController::class, 'SaveEot'])->name('admin.project.eot.save');
    Route::get('project/eot/edit/{id}/{project_id}', [EOTController::class, 'EditEot'])->name('admin.project.eot.edit');
    Route::get('project/download/eot/{id}', [EOTController::class, 'DownloadEot'])->name('admin.project.download.eot');
    Route::get('admin/project/eot/{eot}/download-pdf',[EOTController::class, 'downloadPdf'])->name('admin.project.eot.download.pdf');
    Route::get('admin/project/eot/{eot}/print',[EOTController::class, 'printEot'])->name('admin.project.eot.print');



    // Plant Register
    Route::get('project/plant/{id}', [PlantController::class, 'getPlantList'])->name('admin.project.plants.list');
    Route::post('project/plant/datatable/{id}', [PlantController::class, 'getPlantDatatableList'])->name('admin.project.plants.datatable.list');
    Route::get('project/plant/add/{id}', [PlantController::class, 'CreatePlant'])->name('admin.project.plants.create');
    Route::post('project/plant/store/{id}', [PlantController::class, 'StorePlant'])->name('admin.project.plants.store');
    Route::get('project/plant/edit/{id}/{project_id}', [PlantController::class, 'EditPlant'])->name('admin.project.edit.plants');
    Route::post('project/plant/delete/attachment/{id}', [PlantController::class, 'DeleteAttachment'])->name('admin.project.plants.delete.attachment');
    Route::post('project/plant/edit/{id}/{project_id}', [PlantController::class, 'UpdatePlant'])->name('admin.project.plants.update');
    Route::get('project/download/plant/{id}', [PlantController::class, 'DownloadPlant'])->name('admin.project.download.plants');
    Route::get('plant/capacity/list', [PlantController::class, 'getCapacityList'])->name('admin.plant.capacity.list');

    // Timesheet Approval Management
    Route::get('timesheet/office/list', [TimesheetController::class, 'index'])->name('admin.office.timesheet.list');
    Route::post('timesheet/office/weekend/datatable', [TimesheetController::class, 'TimesheetOfficeDatatable'])->name('admin.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/weekend/{id}/{start}/{end}', [TimesheetController::class, 'show'])->name('admin.timesheet.office.weekend.show');
    Route::get('timesheet/weekend/approval/{id}/{start}/{end}', [TimesheetController::class, 'approval'])->name('admin.timesheet.office.weekend.approval');
    Route::post('timesheet/weekend/approval/save/{id}/{start}/{end}', [TimesheetController::class, 'SaveApproval'])->name('admin.timesheet.office.weekend.save.approval');
    Route::get('timesheet/office/approval/list', [TimesheetController::class, 'getApprovalTimesheet'])->name('admin.office.approval.timesheet.list');
    Route::post('timesheet/office/weekend/approval/datatable', [TimesheetController::class, 'TimesheetOfficeApprovalDatatable'])->name('admin.timesheet.office.approval.weekend.datatable.list');

    /* Admin Setting  */
    Route::get('/setting', [SettingController::class, 'index'])->name('admin.setting.list');

    // Supplier configuration
    Route::get('supplier/configuration', [SupplierController::class, 'configuration'])->name('admin.supplier.configuration');
    Route::post('supplier/configuration/category/list', [SupplierController::class, 'SupplierCategoryList'])->name('admin.supplier.configuration.category.list');
    Route::post('supplier/configuration/category/create', [SupplierController::class, 'SupplierCategorySave'])->name('admin.supplier.configuration.category.create');
    Route::get('supplier/configuration/category/edit/{id}', [SupplierController::class, 'SupplierCategoryEdit'])->name('admin.supplier.configuration.category.edit');
    Route::post('supplier/configuration/category/update/{id}', [SupplierController::class, 'SupplierCategorySave'])->name('admin.supplier.configuration.category.update');
    Route::get('supplier/configuration/category/delete/{id}', [SupplierController::class, 'SupplierCategoryDelete'])->name('admin.supplier.configuration.category.delete');
    Route::post('supplier/rank/update/', [SupplierController::class, 'SupplierRankUpdate'])->name('admin.supplier.rank.update');

    // Asset configuration
    Route::get('asset/configuration', [AssetController::class, 'configuration'])->name('admin.asset.configuration');
    Route::post('asset/configuration/type/list', [AssetController::class, 'AssetTypeList'])->name('admin.asset.type.configuration.list');
    Route::post('asset/configuration/type/create', [AssetController::class, 'AssetTypeSave'])->name('admin.asset.type.configuration.create');
    Route::get('asset/configuration/type/edit/{id}', [AssetController::class, 'AssetTypeEdit'])->name('admin.asset.type.configuration.edit');
    Route::post('asset/configuration/type/update/{id}', [AssetController::class, 'AssetTypeSave'])->name('admin.asset.type.configuration.update');
    Route::get('asset/configuration/type/delete/{id}', [AssetController::class, 'AssetTypeDelete'])->name('admin.asset.type.configuration.delete');
    Route::get('asset/capacity', [AssetController::class, 'getCapacityList'])->name('admin.plant.capacity.list');

    // Payment Rule configuration
    Route::get('payment/rule/configuration', [PaymentRuleController::class, 'configuration'])->name('admin.payment.configuration');
    Route::post('payment/rule/configuration/list', [PaymentRuleController::class, 'FrequencyPaymentList'])->name('admin.payment.rule.configuration.list');
    Route::post('payment/rule/configuration/create', [PaymentRuleController::class, 'FrequencyPaymentSave'])->name('admin.payment.rule.configuration.create');
    Route::get('payment/rule/configuration/edit/{id}', [PaymentRuleController::class, 'FrequencyPaymentEdit'])->name('admin.payment.rule.configuration.edit');
    Route::post('payment/rule/configuration/update/{id}', [PaymentRuleController::class, 'FrequencyPaymentSave'])->name('admin.payment.rule.configuration.update');
    Route::get('payment/rule/configuration/delete/{id}', [PaymentRuleController::class, 'FrequencyPaymentDelete'])->name('admin.payment.rule.configuration.delete');
    Route::get('payment/rule/list', [PaymentRuleController::class, 'index'])->name('admin.payment.rule.list');
    Route::post('payment/rule/datatable/list', [PaymentRuleController::class, 'PaymentRuleDataTable'])->name('admin.payment.rule.datatable.list');
    Route::get('payment/rule/create', [PaymentRuleController::class, 'create'])->name('admin.payment.rule.create');
    Route::post('payment/rule/store', [PaymentRuleController::class, 'store'])->name('admin.payment.rule.store');
    Route::get('payment/rule/edit/{id}', [PaymentRuleController::class, 'edit'])->name('admin.payment.rule.edit');
    Route::post('payment/rule/update/{id}', [PaymentRuleController::class, 'update'])->name('admin.payment.rule.update');
    Route::post('payment/rule/delete/document/{id}', [PaymentRuleController::class, 'DeleteDocument'])->name('admin.payment.rule.document');
    Route::get('payment/rule/download', [PaymentRuleController::class, 'DownloadPaymentRule'])->name('admin.payment.rule.download');
    Route::get('payment/rule/view/{id}', [PaymentRuleController::class, 'view'])->name('admin.payment.rule.view');
    Route::delete('payment/rule/delete/{id}', [PaymentRuleController::class, 'destroy'])->name('admin.payment.rule.delete');
    Route::get('payment/rule/export/{id?}', [PaymentRuleController::class, 'exportExcel'])->name('admin.payment.rule.export');

    // Unit Configuration
    Route::get('unit/configuration', [UnitController::class, 'Configuration'])->name('admin.unit.configuration');
    Route::post('unit/configuration/list', [UnitController::class, 'ConfigurationList'])->name('admin.unit.configuration.list');
    Route::get('unit/configuration/edit/{id}', [UnitController::class, 'ConfigurationEdit'])->name('admin.unit.configuration.edit');
    Route::post('unit/configuration/update/{id}', [UnitController::class, 'ConfigurationSave'])->name('admin.unit.configuration.update');
    Route::get('unit/configuration/delete/{id}', [UnitController::class, 'ConfigurationDelete'])->name('admin.unit.configuration.delete');
    Route::post('unit/configuration/create', [UnitController::class, 'ConfigurationSave'])->name('admin.unit.configuration.create');

    // SubContractor  Configuration
    Route::get('subcontractor/configuration', [SubContractorController::class, 'SubcontractorNameConfiguration'])->name('admin.subcontractor.configuration');
    Route::post('subcontractor/name/configuration/list', [SubContractorController::class, 'SubcontractorNameConfigurationList'])->name('admin.subcontractor.name.configuration.list');
    Route::get('subcontractor/name/configuration/edit/{id}', [SubContractorController::class, 'SubcontractorNameConfigurationEdit'])->name('admin.subcontractor.name.configuration.edit');
    Route::post('subcontractor/name/configuration/update/{id}', [SubContractorController::class, 'SubcontractorNameConfigurationSave'])->name('admin.subcontractor.name.configuration.update');
    Route::get('subcontractor/name/configuration/delete/{id}', [SubContractorController::class, 'SubcontractorNameConfigurationDelete'])->name('admin.subcontractor.name.configuration.delete');
    Route::post('subcontractor/name/configuration/create', [SubContractorController::class, 'SubcontractorNameConfigurationSave'])->name('admin.subcontractor.name.configuration.create');

    //Product Configuration
    Route::get('product/categories', [ProductController::class, 'index'])->name('admin.product.category.configuration');
    Route::post('product/configuration/category/create', [ProductController::class, 'categorySave'])->name('admin.product.category.create');
    Route::post('product/getCategoryData', [ProductController::class, 'getCategoryData'])->name('admin.category.getData');
    Route::post('product/configuration/category/update', [ProductController::class, 'categoryUpdate'])->name('admin.product.category.update');
    Route::post('product/category/configuration/delete', [ProductController::class, 'productCategoryDelete'])->name('admin.product.category.configuration.delete');
    Route::post('product/configuration/create', [ProductController::class, 'productStore'])->name('admin.product.configuration.create');
    Route::post('product/configuration/delete', [ProductController::class, 'productDelete'])->name('admin.product.configuration.delete');
    Route::post('product/getProductData', [ProductController::class, 'getProductData'])->name('admin.product.getData');
    Route::post('product/configuration/update', [ProductController::class, 'productUpdate'])->name('admin.product.configuration.update');
    Route::get('product/configuration', [ProductController::class, 'index'])->name('admin.product.configuration');

     //  SubContractor type   Configuration
    Route::post('subcontractor/work/configuration/create', [SubContractorController::class, 'SubcontractorWorkConfigurationSave'])->name('admin.subcontractor.work.configuration.create');
    Route::get('subcontractor/work/configuration', [SubContractorController::class, 'SubcontractorWorkConfiguration'])->name('admin.subcontractor.work.configuration');
    Route::post('subcontractor/work/configuration/list', [SubContractorController::class, 'SubContractorWorkConfigurationList'])->name('admin.subcontractor.work.configuration.list');
    Route::get('subcontractor/work/configuration/edit/{id}', [SubContractorController::class, 'SubcontractorWorkConfigurationEdit'])->name('admin.subcontractor.work.configuration.edit');
    Route::post('subcontractor/work/configuration/update/{id}', [SubContractorController::class, 'SubcontractorWorkConfigurationSave'])->name('admin.subcontractor.work.configuration.update');
    Route::get('subcontractor/work/configuration/delete/{id}', [SubContractorController::class, 'SubcontractorWorkConfigurationDelete'])->name('admin.subcontractor.work.configuration.delete');
    
    // Sub contractor list
    Route::get('subcontractor/list', [SubContractorController::class, 'index'])->name('admin.subcontractor.index');
    Route::get('subcontractor/add', [SubContractorController::class, 'create'])->name('subcontractor.admin.create');
    Route::post('subcontractor/store', [SubContractorController::class, 'store'])->name('subcontractor.admin.store');
    Route::get('subcontractor/edit/{id}', [SubContractorController::class, 'edit'])->name('subcontractor.admin.edit');
    Route::get('subcontractor/view/{id}', [SubContractorController::class, 'show'])->name('subcontractor.admin.view');
    Route::get('subcontractor/delete/{id}', [SubContractorController::class, 'delete'])->name('subcontractor.admin.delete');
    Route::post('subcontractor/update/{id}', [SubContractorController::class, 'Update'])->name('subcontractor.admin.update');
    Route::get('subcontractor/export/{id?}', [SubContractorController::class, 'DownloadSubcontractorList'])->name('subcontractor.admin.export');

    //  Dockets list
    Route::get('docket/list', [DocketController::class, 'index'])->name('admin.docket.index');
    Route::get('docket/add', [DocketController::class, 'create'])->name('docket.admin.create');
    Route::post('docket/store', [DocketController::class, 'store'])->name('docket.admin.store');
    Route::get('docket/edit/{id}', [DocketController::class, 'edit'])->name('docket.admin.edit');
    Route::get('docket/view/{id}', [DocketController::class, 'show'])->name('docket.admin.view');
    Route::post('docket/update/{id}', [DocketController::class, 'Update'])->name('docket.admin.update');
    Route::get('docket/export/{id?}', [DocketController::class, 'DownloadDocketList'])->name('docket.admin.export');

    Route::get('diary-product/list', [DiaryProductController::class, 'index'])->name('admin.diaryProduct.index');
    Route::get('diary-product/add', [DiaryProductController::class, 'create'])->name('admin.diaryProduct.create');
    Route::post('diary-product/store', [DiaryProductController::class, 'store'])->name('admin.diaryProduct.store');
    Route::get('diary-product/edit/{id}', [DiaryProductController::class, 'edit'])->name('admin.diaryProduct.edit');
    Route::get('diary-product/view/{id}', [DiaryProductController::class, 'show'])->name('admin.diaryProduct.view');
    Route::post('diary-product/update/{id}', [DiaryProductController::class, 'Update'])->name('admin.diaryProduct.update');
    Route::get('diary-product/export/{id?}', [DiaryProductController::class, 'DownloadDocketList'])->name('admin.diaryProduct.export');
    Route::post('diary-product/change-status', [DiaryProductController::class, 'changeStatus'])->name('admin.diaryProduct.changeStatus');

    Route::get('fuel-docket/list/{id?}', [FuelDocketController::class, 'index'])->name('admin.fueldocket.index');
    Route::get('fuel-docket/add', [FuelDocketController::class, 'create'])->name('fueldocket.admin.create');
    Route::post('fuel-docket/store', [FuelDocketController::class, 'store'])->name('fueldocket.admin.store');
    Route::get('fuel-docket/edit/{id}', [FuelDocketController::class, 'edit'])->name('fueldocket.admin.edit');
    Route::get('fuel-docket/view/{id}', [FuelDocketController::class, 'show'])->name('fueldocket.admin.view');
    Route::match(['post', 'put'],'fuel-docket/update/{id}', [FuelDocketController::class, 'Update'])->name('fueldocket.admin.update');
    Route::match(['get','post'],'fuel-dockets/delete/{id}', [FuelDocketController::class, 'destroy'])->name('fueldocket.admin.destroy');
    Route::get('fuel/download', [FuelDocketController::class, 'DownloadFuelDocket'])->name('admin.fuel.download');

    Route::get('document/list/{project_id}', [DocumentController::class, 'getdocument'])->name('admin.document.project.list');
    Route::post('document/datatable/list/{project_id}', [DocumentController::class, 'DocumentDatatableList'])->name('admin.document.project.datatable.list');
    Route::post('/admin/document/{id}/archive', [DocumentController::class, 'archiveDocument'])->name('admin.document.archive');
    Route::post('/admin/document/{id}/toggle-archive', [DocumentController::class, 'toggleArchiveDocument'])->name('admin.document.toggle.archive');
    Route::get('document/add/{project_id}', [DocumentController::class, 'addDocument'])->name('admin.document.project.add');
    Route::post('document/store/{project_id}', [DocumentController::class, 'DocumentStore'])->name('admin.document.project.store');
    Route::get('document/edit/{id}/{project_id}', [DocumentController::class, 'editDocument'])->name('admin.document.project.edit');
    Route::get('document/delete/file/{id}', [DocumentController::class, 'DeleteDocumentFile'])->name('admin.document.project.file.delete');
    Route::post('document/update/{id}/{project_id}', [DocumentController::class, 'DocumentUpdate'])->name('admin.document.project.update');

    Route::get('document/view/{id}', [DocumentController::class, 'DocumentView'])->name('admin.document.project.view');

    //     Documents Category
    Route::get('document-categories/list', [DocumentCategoriesController::class, 'getDocumentCategory'])->name('admin.documentCategories.project.list');
    Route::post('document-categories/datatable/list', [DocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('admin.documentCategories.project.datatable.list');
    Route::get('document-categories/add', [DocumentCategoriesController::class, 'addDocumentCategory'])->name('admin.documentCategories.project.add');
    Route::post('document-categories/store', [DocumentCategoriesController::class, 'documentCategoryStore'])->name('admin.documentCategories.project.store');
    Route::get('document-categories/edit/{id}', [DocumentCategoriesController::class, 'editDocumentCategory'])->name('admin.documentCategories.project.edit');
    Route::get('document-categories/delete/{id}', [DocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('admin.documentCategories.project.file.delete');
    Route::post('document-categories/update/{id}', [DocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('admin.documentCategories.project.update');

    // Manage Photos
    Route::get('photo/list/{project_id}', [DocumentController::class, 'getPhoto'])->name('admin.photo.project.list');
    Route::post('photo/datatable/list/{project_id}', [DocumentController::class, 'PhotoDatatableList'])->name('admin.photo.project.datatable.list');
    Route::get('photo/add/{project_id}', [DocumentController::class, 'addPhoto'])->name('admin.photo.project.add');
    Route::post('photo/store/{project_id}', [DocumentController::class, 'PhotoStore'])->name('admin.photo.project.store');
    Route::get('photo/edit/{id}/{project_id}', [DocumentController::class, 'editPhoto'])->name('admin.photo.project.edit');
    Route::get('photo/delete/file/{id}/{project_id}', [DocumentController::class, 'DeletePhotoFile'])->name('admin.photo.project.file.delete');
    Route::post('photo/update/{id}/{project_id}', [DocumentController::class, 'PhotoUpdate'])->name('admin.photo.project.update');

    // Manage Supplier
    Route::get('supplier/list', [SupplierController::class, 'index'])->name('admin.supplier.list');
    Route::post('supplier/datatable/list', [SupplierController::class, 'SupplierDataTable'])->name('admin.supplier.datatable.list');
    Route::get('supplier/create', [SupplierController::class, 'create'])->name('admin.supplier.create');
    Route::post('supplier/store', [SupplierController::class, 'store'])->name('admin.supplier.store');
    Route::get('supplier/edit/{id}', [SupplierController::class, 'edit'])->name('admin.supplier.edit');
    Route::post('supplier/update/{id}', [SupplierController::class, 'update'])->name('admin.supplier.update');
    Route::get('supplier/show/{id}', [SupplierController::class, 'show'])->name('admin.supplier.show');
    Route::get('supplier/download', [SupplierController::class, 'DownloadSupplier'])->name('admin.supplier.download');

    // Asset Routes
    Route::get('asset/list', [AssetController::class, 'index'])->name('admin.asset.list');
    Route::post('asset/datatable/list', [AssetController::class, 'AssetDataTable'])->name('admin.asset.datatable.list');
    Route::get('asset/create', [AssetController::class, 'create'])->name('admin.asset.create');
    Route::post('asset/store', [AssetController::class, 'store'])->name('admin.asset.store');
    Route::get('asset/edit/{id}', [AssetController::class, 'edit'])->name('admin.asset.edit');
    Route::post('asset/update/{id}', [AssetController::class, 'update'])->name('admin.asset.update');
    Route::post('asset/delete/document/{id}', [AssetController::class, 'DeleteDocument'])->name('admin.asset.document');
    Route::get('asset/download', [AssetController::class, 'DownloadAsset'])->name('admin.asset.download');

    // Receipt Route
    Route::get('receipt/list', [ReceiptController::class, 'index'])->name('admin.receipt.user.list');
    Route::post('receipt/datatable/list', [ReceiptController::class, 'ReceiptDatatableList'])->name('admin.receipt.datatable.list');
    Route::get('receipt/add', [ReceiptController::class, 'create'])->name('admin.receipt.user.add');
    Route::post('receipt/save', [ReceiptController::class, 'store'])->name('admin.receipt.user.save');
    Route::get('receipt/show/{id}', [ReceiptController::class, 'show'])->name('admin.receipt.user.show');
    Route::get('receipt/action/{id}', [ReceiptController::class, 'action'])->name('admin.receipt.user.action');
    Route::post('receipt/save/{id}', [ReceiptController::class, 'ActionSave'])->name('admin.receipt.user.ActionSave');
    Route::get('/get-receipt-type-cards/{id}', [ReceiptController::class, 'getReceiptTypeCards'])->name('admin.receipt.user.getReceiptTypeCards');
    
    // Direct Debit
    Route::get('direct/debit/add', [CashFlowController::class, 'DirectDebitAdd'])->name('admin.direct.debit.add');
    Route::get('direct/debit/list', [CashFlowController::class, 'DirectDebitList'])->name('admin.direct.debit.list');
    Route::post('direct/debit/datatable/list', [CashFlowController::class, 'DirectDebitDataTableList'])->name('admin.direct.debit.datatable.list');
    Route::post('direct/items', [CashFlowController::class, 'getItemById'])->name('admin.direct.item.by.category.id');
    Route::post('direct/debit/store', [CashFlowController::class, 'DirectDebitStore'])->name('admin.direct.debit.store');
    Route::get('direct/debit/edit/{id}', [CashFlowController::class, 'DirectDebitEdit'])->name('admin.direct.debit.edit');
    Route::get('direct/debit/view/{id}', [CashFlowController::class, 'DirectDebitView'])->name('admin.direct.debit.view');
    Route::post('direct/debit/update/{id}', [CashFlowController::class, 'DirectDebitUpdate'])->name('admin.direct.debit.update');
    Route::get('direct/download', [CashFlowController::class, 'DownloadDirectDebit'])->name('admin.direct.debit.download');

    // Spend Money
    Route::get('spend/money/add', [SpendMoneyController::class, 'SpendMoneyAdd'])->name('admin.spend.money.add');
    Route::post('spend/money/store', [SpendMoneyController::class, 'SpendMoneyStore'])->name('admin.spend.money.store');
    Route::post('spend/items', [SpendMoneyController::class, 'getItemById'])->name('admin.spend.item.by.category.id');
    Route::get('spend/money/list', [SpendMoneyController::class, 'SpendMoneyList'])->name('admin.spend.money.list');
    Route::post('spend/money/datatable/list', [SpendMoneyController::class, 'SpendMoneyDataTableList'])->name('admin.spend.money.datatable.list');
    Route::get('spend/money/edit/{id}', [SpendMoneyController::class, 'SpendMoneyEdit'])->name('admin.spend.money.edit');
    Route::post('spend/money/update/{id}', [SpendMoneyController::class, 'SpendMoneyUpdate'])->name('admin.spend.money.update');
    Route::get('spend/money/view/{id}', [SpendMoneyController::class, 'SpendMoneyView'])->name('admin.spend.money.view');
    
    Route::post('/admin/spend-money/datatable', [CashFlowController::class, 'getSpendMoneyDatatable'])->name('admin.spend.money.datatable');
    

    //Recieve Money
    Route::get('receive/money/list',[ReceiveMoneyController::class,'index'])->name('admin.receive.money.list');
    Route::get('receive/money/create',[ReceiveMoneyController::class,'create'])->name('admin.receive.money.create');
    Route::post('receive/money/store', [ReceiveMoneyController::class, 'store'])->name('admin.receive.money.store');
    Route::post('receive/items', [ReceiveMoneyController::class, 'getItemById'])->name('admin.receive.item.by.category.id');
    Route::get('receive/money/edit/{id}', [ReceiveMoneyController::class, 'edit'])->name('admin.receive.money.edit');
    Route::post('receive/money/update/{id}', [ReceiveMoneyController::class, 'update'])->name('admin.receive.money.update');
    Route::get('receive/money/view/{id}',[ReceiveMoneyController::class,'view'])->name('admin.receive.money.view');
    Route::post('receive/money/datatable/list', [ReceiveMoneyController::class, 'ReceiveMoneyDataTableList'])->name('admin.receive.money.datatable.list');

    //  manage leave
    Route::get('leave/action/{id}', [LeaveController::class, 'AddleaveAction'])->name('admin.leave.user.action');
    Route::post('leave/action/{id}', [LeaveController::class, 'InsertleaveAction'])->name('admin.leave.user.insert.action');
    Route::get('leave/list', [LeaveController::class, 'index'])->name('admin.leave.list.index');
    Route::get('leave/add', [LeaveController::class, 'create'])->name('admin.leave.user.add');
    Route::post('leave/store', [LeaveController::class, 'store'])->name('admin.leave.user.store');
    Route::get('leave/edit/{id}', [LeaveController::class, 'edit'])->name('admin.leave.user.edit');
    Route::get('leave/certificate/delete/{id}', [LeaveController::class, 'DestroyCertificate'])->name('admin.leave.user.certificate.delete');
    Route::post('leave/update/{id}', [LeaveController::class, 'update'])->name('admin.leave.user.update');
    Route::get('leave/view/{id}', [LeaveController::class, 'show'])->name('admin.leave.user.show');
    Route::get('leave/delete/{id}', [LeaveController::class, 'delete'])->name('admin.leave.delete');
    Route::post('leave/certificates/{id}', [LeaveController::class, 'LeaveCertificates'])->name('admin.leave.user.certificates');
    Route::get('leave/download', [LeaveController::class, 'DownloadLeaves'])->name('admin.leave.download');
    Route::post('admin/leave/datatable', [LeaveController::class, 'leaveDatatable'])->name('admin.leave.datatable');

    //  Daily Diary Entry Management routes /
    Route::get('diary/list', [DiaryController::class, 'index'])->name('admin.diary.list');
    Route::post('diary/datatable/', [DiaryController::class, 'DiaryDatatable'])->name('admin.diary.datatable');
    Route::get('diary/add', [DiaryController::class, 'add'])->name('admin.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [DiaryController::class, 'create'])->name('admin.diary.create');
    Route::post('diary/submitted/user', [DiaryController::class, 'getSubmittedUser'])->name('admin.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [DiaryController::class, 'labourCreate'])->name('admin.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [DiaryController::class, 'labourStore'])->name('admin.diary.labour.store');
    Route::get('diary/labour/get-labour-neo-latest-record', [DiaryController::class, 'getLabourNeoLatestRecord'])->name('admin.diary.labour.getLabourNeoLatestRecord');
    Route::get('diary/labour/get-labour-hire-latest-record', [DiaryController::class, 'getLabourHireLatestRecord'])->name('admin.diary.labour.getLabourHireLatestRecord');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [DiaryController::class, 'PlantCreate'])->name('admin.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [DiaryController::class, 'PlantStore'])->name('admin.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [DiaryController::class, 'MaterialCreate'])->name('admin.diary.material.create');
    Route::post('diary/material/get-product-by-category', [DiaryController::class, 'getProductsByCategory'])->name('get-admin-products-withCategory');
    Route::get('diary/labour/get-material-latest-record', [DiaryController::class, 'getMaterialLatestRecord'])->name('admin.diary.material.getMaterialLatestRecord');
    Route::get('diary/labour/get-dry-plant-latest-record', [DiaryController::class, 'getDryPlantLatestRecord'])->name('admin.diary.dry.plant.getDryPlantLatestRecord');
    Route::post('diary/material/store/{date}/{id}/{identifier}', [DiaryController::class, 'MaterialStore'])->name('admin.diary.material.store');
    Route::get('diary/labour/list/{type}/{identifier}', [DiaryController::class, 'LabourList'])->name('admin.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [DiaryController::class, 'LabourDataTableList'])->name('admin.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [DiaryController::class, 'labourEdit'])->name('admin.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [DiaryController::class, 'labourShow'])->name('admin.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [DiaryController::class, 'labourUpdate'])->name('admin.diary.labour.update');
    Route::get('diary/plant/list/{identifier}', [DiaryController::class, 'PlantList'])->name('admin.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [DiaryController::class, 'PlantDataTableList'])->name('admin.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [DiaryController::class, 'plantEdit'])->name('admin.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [DiaryController::class, 'plantShow'])->name('admin.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [DiaryController::class, 'plantUpdate'])->name('admin.diary.plant.update');
    Route::get('diary/material/list/{identifier}', [DiaryController::class, 'MaterialList'])->name('admin.diary.material.list');
    Route::post('diary/material/list/{identifier}', [DiaryController::class, 'MaterialDataTableList'])->name('admin.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [DiaryController::class, 'MaterialEdit'])->name('admin.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [DiaryController::class, 'MaterialShow'])->name('admin.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [DiaryController::class, 'MaterialUpdate'])->name('admin.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [DiaryController::class, 'DiarySave'])->name('admin.diary.save');
    Route::get('diary/subcontractor/list/{identifier}', [DiaryController::class, 'SubcontractorList'])->name('admin.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [DiaryController::class, 'subcontractorCreate'])->name('admin.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [DiaryController::class, 'SubcontractorStore'])->name('admin.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [DiaryController::class, 'SubcontractorDataTableList'])->name('admin.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [DiaryController::class, 'subcontractorShow'])->name('admin.diary.subcontractor.show');
    Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [DiaryController::class, 'subcontractorEdit'])->name('admin.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date}/{id}/{identifier}', [DiaryController::class, 'SubcontractorUpdate'])->name('admin.diary.subcontractor.update');
    Route::get('diary/get-subcontractor-latest-record', [DiaryController::class, 'getSubcontractorLatestRecord'])->name('admin.diary.subcontractor.getSubcontractorLatestRecord');
    Route::get('diary/form/list', [DiaryController::class, 'FormList'])->name('admin.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [DiaryController::class, 'formCreate'])->name('admin.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [DiaryController::class, 'formStore'])->name('admin.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [DiaryController::class, 'formShow'])->name('admin.diary.form.show');
    Route::get('diary/minor/plant/list/{identifier}', [DiaryController::class, 'MinorPlantList'])->name('admin.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [DiaryController::class, 'minorPlantCreate'])->name('admin.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date?}/{id?}/{identifier?}', [DiaryController::class, 'minorPlantStore'])->name('admin.diary.minor.plant.store');
    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [DiaryController::class, 'MinorPlantEdit'])->name('admin.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [DiaryController::class, 'MinorPlantShow'])->name('admin.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [DiaryController::class, 'MinorPlantUpdate'])->name('admin.diary.minor.plant.update');
    Route::post('diary/status/update/', [DiaryController::class, 'DiaryStatusUpdate'])->name('admin.diary.status.update');

    // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [CashFlowController::class, 'InvoiceList'])->name('admin.invoice.summary');
    Route::get('invoice/listing/{id?}', [CashFlowController::class, 'InvoiceListing'])->name('admin.invoice.InvoiceListing');
    Route::get('invoice/view/{id}', [CashFlowController::class, 'InvoiceView'])->name('admin.invoice.view');
    Route::get('invoice/summary/download', [CashFlowController::class, 'DownloadInvoiceSummary'])->name('admin.invoice.summary.download');
    Route::get('invoice/listing/download', [CashFlowController::class, 'DownloadInvoiceListing'])->name('admin.invoice.listing.download');
    Route::get('/admin/invoice/listing/export/{id?}', [CashFlowController::class, 'exportInvoiceExcel'])->name('admin.invoice.listing.export');
    Route::get('/admin/timesheets/export/{id?}', [CashFlowController::class, 'exportExcel'])->name('admin.timesheets.export');
    Route::get('/admin/receipt/export/{id?}', [CashFlowController::class, 'exportReceiptExcel'])->name('admin.receipt.export');

    // RECIPET
    Route::get('receipt/summary/list/{id?}', [CashFlowController::class, 'RecipetList'])->name('admin.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [CashFlowController::class, 'DebitList'])->name('admin.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [CashFlowController::class, 'ShowSpendMoneyList'])->name('admin.show.spend.money.list');
    //Received Money
    Route::get('receive/money/datatable/list', [CashFlowController::class, 'ShowReceiveMoneyList'])->name('admin.show.receive.money.list');
    Route::get('receive/money/ajax/list',[CashFlowController::class, 'ReceiveMoneyAjaxList'])->name('admin.receive.money.ajax.list');


    Route::get('timesheet/summary/listing', [CashFlowController::class, 'TimesheetListing'])->name('admin.timesheet.listing');
    Route::get('timesheet/view/{id}', [CashFlowController::class, 'ShowTimeSheet'])->name('admin.timesheet.cashflow.view');

    //Forcast Controller
    Route::get('forecast/set_up/list',[ForecastController::class, 'index'])->name('admin.forcast.set_up.list');
    Route::get('forecast/set_up/create',[ForecastController::class, 'createSetup'])->name('admin.forcast.set_up.create');
    Route::get('forecast/getBudgetValue',[ForecastController::class, 'updateBudgetvalue'])->name('admin.forcast.budget.value');
    Route::get('forecast/set_up/view',[ForecastController::class, 'show'])->name('admin.forcast.set_up.view');
    Route::get('forecast/set_up/edit',[ForecastController::class, 'editSetup'])->name('admin.forcast.set_up.edit');
    Route::post('forecast/store',[ForecastController::class,'store'])->name('admin.forecast.store.setup');
    Route::post('forecast/update/{id}',[ForecastController::class,'update'])->name('admin.forecast.update.setup');
    Route::get('forecast/report',[ForecastController::class, 'report'])->name('admin.forcast.report');
    Route::post('forecast/submit/report',[ForecastController::class, 'reportStore'])->name('admin.forcast.report.store');

    //Report Routes
    //Projects
    Route::get('report/project/dashboard',[ProjectReportController::class,'index'])->name('project.report.dashboard');
    Route::get('report/project/claim-project-register',[ProjectReportController::class,'claimProjectRegister'])->name('project.claim.register.report');
    Route::get('report/project/invoice-summary',[ProjectReportController::class,'invoiceSummary'])->name('project.invoice.summary.report');
    Route::get('report/project/variation-register',[ProjectReportController::class,'variationRegister'])->name('project.variation.register.report');
    Route::get('report/project/eot-register',[ProjectReportController::class,'eotRegister'])->name('project.eot.register.report');
    Route::get('report/project/plant-register',[ProjectReportController::class,'plantRegister'])->name('project.plant.register.report');
    Route::get('report/project/field-doc-register',[ProjectReportController::class,'fieldDocRegister'])->name('project.field.doc.register.report');
    Route::get('report/project/labour-register',[ProjectReportController::class,'labourRegister'])->name('project.labour.register.report');
    Route::get('report/project/claim-progress-schedule/{id}',[ProjectReportController::class,'claimProgressSchedule'])->name('project.claim.progress.schedule.report');
    Route::get('report/project/job-cost-control/{id}',[ProjectReportController::class,'jobCostControl'])->name('project.job.cost.control.report');
    Route::get('report/project/forecasting',[ProjectReportController::class,'forecastingReport'])->name('project.forecasting.report');

    //Cashflow
    Route::get('report/cashflow/dashboard',[CashflowReportController::class,'index'])->name('cashflow.report.dashboard');
    Route::get('report/cashflow/reciept',[CashflowReportController::class,'recieptRegister'])->name('cashflow.report.reciept.register');
    Route::get('report/invoice/summary',[CashflowReportController::class,'invoiceSummary'])->name('cashflow.report.invoice.summary');
    Route::get('report/cashflow/direct/debit',[CashflowReportController::class,'directDebit'])->name('cashflow.report.direct.debit');
    Route::get('report/cashflow/spend-money',[CashflowReportController::class,'spendMoney'])->name('cashflow.report.spend.money');
    Route::get('report/cashflow/receive-money',[CashflowReportController::class,'receiveMoney'])->name('cashflow.report.receive.money');

    // Expense Claim
    Route::get('expense-claim/list/{id?}', [ExpenseClaimController::class, 'index'])->name('admin.expense.claim.list');
    Route::post('expense-claim/datatable/list', [ExpenseClaimController::class, 'ReceiptDatatableList'])->name('admin.expense.claim.datatable.list');
    Route::get('expense-claim/add', [ExpenseClaimController::class, 'create'])->name('admin.expense.claim.add');
    Route::post('expense-claim/save', [ExpenseClaimController::class, 'store'])->name('admin.expense.claim.save');
    Route::get('expense-claim/show/{id}', [ExpenseClaimController::class, 'show'])->name('admin.expense.claim.show');
    Route::get('expense-claim/get-supplier-options', [ExpenseClaimController::class, 'getSupplierOptions'])->name('admin.expense.claim.getSupplierOptions');
    Route::get('expense-claim/edit/{id}', [ExpenseClaimController::class, 'edit'])->name('admin.expense.claim.edit');
    Route::post('expense-claim/update/{id}', [ExpenseClaimController::class, 'update'])->name('admin.expense.claim.update');
    Route::get('expense-claim/export/{id?}', [ExpenseClaimController::class, 'exportExcel'])->name('admin.expense.claim.export');

    Route::get('report/supplier',[SupplierReportController::class,'index'])->name('supplier.report.index');
    Route::post('supplier/report/datatable/list', [SupplierReportController::class, 'SupplierReportDataTable'])->name('admin.report.supplier.datatable.list');

    Route::get('report/hr/dashboard',[HrReportController::class,'index'])->name('admin.hr.report.dashboard');
    Route::get('report/employee-register',[HrReportController::class,'employeeRegister'])->name('admin.hr.report.employee.register');
    Route::get('report/leave-register',[HrReportController::class,'leaveRegister'])->name('admin.hr.report.leave.register');
    Route::get('report/document-register',[HrReportController::class,'documentRegister'])->name('admin.hr.report.document.register');
    Route::get('report/timesheet-register',[HrReportController::class,'timesheetRegister'])->name('admin.hr.report.timesheet.register');

    /* Checklist Management*/
    Route::get('checklist/list', [CheckListController::class, 'index'])->name('admin.checklist.index');
    Route::get('checklist/add', [CheckListController::class, 'create'])->name('admin.checklist.create');
    Route::post('checklist/store', [CheckListController::class, 'store'])->name('admin.checklist.store');
    Route::get('checklist/edit/{id}', [CheckListController::class, 'edit'])->name('admin.checklist.edit');
    Route::post('checklist/update/{id}', [CheckListController::class, 'update'])->name('admin.checklist.update');
    Route::post('checklist/status/update/{id}', [CheckListController::class, 'StatusUpdate'])->name('admin.checklist.status.update');
    Route::get('checklist/view/{id}', [CheckListController::class, 'show'])->name('admin.checklist.view');
    Route::get('checklist/delete/{id}', [CheckListController::class, 'delete'])->name('admin.checklist.delete');
    Route::get('checklist/download', [CheckListController::class, 'DownloadCheckList'])->name('admin.checklist.download');

    // HR Assist Report
    Route::get('report/office-assignment-register',[HrReportController::class,'officeAssets'])->name('admin.hr.report.office.assets');
    Route::get('office-asset-register/index',[OfficeAssetController::class,'index'])->name('admin.hr.report.office.index');
    Route::get('office-asset-register/add', [OfficeAssetController::class, 'create'])->name('admin.hr.report.office.create');
    Route::post('office-asset-register/store', [OfficeAssetController::class, 'store'])->name('admin.hr.report.office.store');
    Route::get('office-asset-register/edit/{id}', [OfficeAssetController::class, 'edit'])->name('admin.hr.report.office.edit');
    Route::post('office-asset-register/update/{id}', [OfficeAssetController::class, 'update'])->name('admin.hr.report.office.update');
    Route::get('office-asset-register/view/{id}', [OfficeAssetController::class, 'show'])->name('admin.hr.report.office.view');
    Route::get('office-asset-register/delete/{id}', [OfficeAssetController::class, 'destroy'])->name('admin.hr.report.office.delete');

    /* new-Checklist Management*/
    Route::get('asset/checklist/list', [NewCheckListController::class, 'index'])->name('admin.asset.checklist.index');
    Route::get('asset/checklist/add', [NewCheckListController::class, 'create'])->name('admin.asset.checklist.create');
    Route::post('asset/checklist/store', [NewCheckListController::class, 'store'])->name('admin.asset.checklist.store');
    Route::get('asset/checklist/edit/{id}', [NewCheckListController::class, 'edit'])->name('admin.asset.checklist.edit');
    Route::post('asset/checklist/update/{id}', [NewCheckListController::class, 'update'])->name('admin.asset.checklist.update');
    Route::post('asset/checklist/status/update/{id}', [NewCheckListController::class, 'StatusUpdate'])->name('admin.asset.checklist.status.update');
    Route::get('asset/checklist/view/{id}', [NewCheckListController::class, 'show'])->name('admin.asset.checklist.view');
    Route::get('asset/checklist/delete/{id}', [NewCheckListController::class, 'delete'])->name('admin.asset.checklist.delete');
});
