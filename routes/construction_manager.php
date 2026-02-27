<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConstructionManager\DashboardController as ConstructionManagerDashboardController;
use App\Http\Controllers\ConstructionManager\UserController as ConstructionManagerUserController;
use App\Http\Controllers\ConstructionManager\LeaveController as ConstructionManagerLeaveController;
use App\Http\Controllers\ConstructionManager\FieldFormController as ConstructionManagerFieldFormController;
use App\Http\Controllers\ConstructionManager\TimesheetController as ConstructionManagerTimesheetController;
use App\Http\Controllers\ConstructionManager\ReceiptController as ConstructionManagerReceiptController;
use App\Http\Controllers\ConstructionManager\DiaryController as ConstructionManagerDiaryController;
use App\Http\Controllers\ConstructionManager\DocketController as ConstructionManagerDocketController;
use App\Http\Controllers\ConstructionManager\SubContractorController as ConstructionManagerSubContractorController;
use App\Http\Controllers\ConstructionManager\UserPaymentFrequencyController as ConstructionManagerUserPaymentFrequencyController;
use App\Http\Controllers\ConstructionManager\SupplierController as ConstructionManagerSupplierController;
use App\Http\Controllers\ConstructionManager\AssetController as ConstructionManagerAssetController;
use App\Http\Controllers\ConstructionManager\CashFlowController as ConstructionManagerCashFlowController;
use App\Http\Controllers\ConstructionManager\ProjectController as ConstructionManagerProjectController;
use App\Http\Controllers\ConstructionManager\ClaimSummaryController as ConstructionManagerClaimSummaryController;
use App\Http\Controllers\ConstructionManager\ClaimProgressScheduleController as ConstructionManagerClaimProgressScheduleController;
use App\Http\Controllers\ConstructionManager\ProjectClaimsInvoiceSummariesController as ConstructionManagerProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\ConstructionManager\VariationController as ConstructionManagerVariationController;
use App\Http\Controllers\ConstructionManager\EOTController as ConstructionManagerEOTController;
use App\Http\Controllers\ConstructionManager\PlantController as ConstructionManagerPlantController;
use App\Http\Controllers\ConstructionManager\InvoiceController as ConstructionManagerInvoiceController;
//report controller
use App\Http\Controllers\ConstructionManager\ProjectReportController as ConstructionManagerProjectReportController;
use App\Http\Controllers\ConstructionManager\CashflowReportController as ConstructionManagerCashflowReportController;
use App\Http\Controllers\ConstructionManager\SupplierReportController as ConstructionManagerSupplierReportController;
use App\Http\Controllers\ConstructionManager\HrReportController as ConstructionManagerHrReportController;
use App\Http\Controllers\ConstructionManager\ClientController as ConstructionManagerClientController;

use App\Http\Controllers\ConstructionManager\DocumentController as ConstructionManagerDocumentController;
use App\Http\Controllers\ConstructionManager\DocumentCategoriesController as ConstructionManagerDocumentCategoriesController;

Route::group(['prefix' => 'construction-manager','middleware' => ['auth','role:Construction Manager|construction manager']], function() {

    Route::get('dashboard', [ConstructionManagerDashboardController::class, 'index'])->name('construction.manager.dashboard');
    Route::get('projects_dashboard', [ConstructionManagerDashboardController::class, 'project_dashboard'])->name('manager.project.dashboard');

    Route::get('logout', [ConstructionManagerDashboardController::class, 'logout'])->name('construction.manager.logout');
    //Route::get('profile/dashboard', [ConstructionManagerUserController::class, 'index'])->name('construction.manager.profile.dashboard.index');

     //Manage My Detail
    Route::get('my-detail/{id}', [ConstructionManagerUserController::class, 'EditMyDetail'])->name('construction.manager.edit.my.detail');
    Route::post('my-detail/{id}', [ConstructionManagerUserController::class, 'UpdateMyDetail'])->name('construction.manager.update.my.detail');
    Route::get('my-contract/{id}', [ConstructionManagerUserController::class, 'EditMyContract'])->name('construction.manager.edit.my.contract');
    Route::post('my-contract/{id}', [ConstructionManagerUserController::class, 'UpdateMyContract'])->name('construction.manager.update.my.contract');

    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [ConstructionManagerUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('construction.manager.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [ConstructionManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('construction.manager.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [ConstructionManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('construction.manager.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [ConstructionManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('construction.manager.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [ConstructionManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('construction.manager.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [ConstructionManagerTimesheetController::class, 'getUserTimeSheetList'])->name('construction.manager.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [ConstructionManagerTimesheetController::class, 'UserTimeSheetCreate'])->name('construction.manager.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [ConstructionManagerTimesheetController::class, 'UserTimeSheetEdit'])->name('construction.manager.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [ConstructionManagerTimesheetController::class, 'UserTimeSheetUpdate'])->name('construction.manager.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [ConstructionManagerTimesheetController::class, 'UserTimeSheetDelete'])->name('construction.manager.user.timesheet.required.delete');
    Route::get('/admin/timesheets/export/{id?}', [ConstructionManagerTimesheetController::class, 'exportExcel'])->name('construction.manager.timesheets.export');

     /** User Certificates or Qualifications Management */
    Route::get('my-certificates/{id}', [ConstructionManagerUserController::class, 'EditMyCertificates'])->name('construction.manager.edit.my.certificates');
    Route::post('user/add-certificates', [ConstructionManagerUserController::class, 'InsertCertificate'])->name('construction.manager.user.add.certificate');
    Route::post('user/edit-certificate/{id}', [ConstructionManagerUserController::class, 'EditCertificate'])->name('construction.manager.user.edit.certificate');
    Route::post('user/update-certificate/{id}', [ConstructionManagerUserController::class, 'UpdateCertificate'])->name('construction.manager.user.update.certificate');
    Route::post('user/view-attachment', [ConstructionManagerUserController::class, 'ViewAttachment'])->name('construction.manager.user.view.attachment');
    Route::post('user/store-attachment', [ConstructionManagerUserController::class, 'UploadAttachment'])->name('construction.manager.user.store.attachment');
    Route::post('user/certificate/delete/{id}', [ConstructionManagerUserController::class, 'DestroyCertificate'])->name('construction.manager.user.certificate.delete');

    Route::post('user/add-profile-certificates/{id}', [ConstructionManagerUserController::class, 'InsertProfileCertificate'])->name('construction.manager.user.add.profile.certificate');

    // new getUserCertificateTitleList
    Route::post('user/certificate/title/list', [ConstructionManagerUserController::class, 'getUserCertificateTitleList'])->name('construction.manager.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [ConstructionManagerUserController::class, 'UserCertificateTitleCreate'])->name('construction.manager.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [ConstructionManagerUserController::class, 'UserCertificateTitleEdit'])->name('construction.manager.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [ConstructionManagerUserController::class, 'UserCertificateTitleUpdate'])->name('construction.manager.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [ConstructionManagerUserController::class, 'UserCertificateTitleDelete'])->name('construction.manager.user.title.certificate.delete');

    Route::post('user/employment/type/list', [ConstructionManagerUserController::class, 'getUserEmploymentTypeList'])->name('construction.manager.user.employment.type.list');
    Route::post('user/employment/type/create', [ConstructionManagerUserController::class, 'UserEmploymentTypeCreate'])->name('construction.manager.user.employment.type.create');
    Route::get('user/employment/type/{id}', [ConstructionManagerUserController::class, 'UserEmploymentTypeEdit'])->name('construction.manager.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [ConstructionManagerUserController::class, 'UserEmploymentTypeUpdate'])->name('construction.manager.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [ConstructionManagerUserController::class, 'UserEmploymentTypeDelete'])->name('construction.manager.user.employment.type.delete');

    Route::get('user/list', [ConstructionManagerUserController::class, 'index'])->name('construction.manager.user.index');
    Route::get('user/add', [ConstructionManagerUserController::class, 'create'])->name('construction.manager.user.create');
    Route::post('user/store', [ConstructionManagerUserController::class, 'store'])->name('construction.manager.user.store');
    Route::get('user/edit/{id}', [ConstructionManagerUserController::class, 'edit'])->name('construction.manager.user.edit');
    Route::post('user/update/{id}', [ConstructionManagerUserController::class, 'update'])->name('construction.manager.user.update');
    Route::get('user/delete/{id}', [ConstructionManagerUserController::class, 'destroy'])->name('construction.manager.user.delete');

    //Manage Leave route
    Route::get('leave/list', [ConstructionManagerLeaveController::class, 'index'])->name('construction.manager.leave.list.index');
    Route::get('leave/action/{id}', [ConstructionManagerLeaveController::class, 'AddleaveAction'])->name('construction.manager.leave.user.action');
    Route::get('leave/view/{id}', [ConstructionManagerLeaveController::class, 'show'])->name('construction.manager.leave.user.show');
    Route::post('leave/action/{id}', [ConstructionManagerLeaveController::class, 'InsertleaveAction'])->name('construction.manager.leave.user.insert.action');
    Route::post('leave/certificates/{id}', [ConstructionManagerLeaveController::class, 'LeaveCertificates'])->name('construction.manager.leave.user.certificates');
    Route::get('leave/export/{id?}', [ConstructionManagerLeaveController::class, 'exportExcel'])->name('construction.manager.leave.user.export');

    // Manage timesheet route

    //Timesheet management routes
    Route::get('timesheet/list', [ConstructionManagerTimesheetController::class, 'index'])->name('construction.manager.timesheet.list.index');
    Route::get('timesheet/add', [ConstructionManagerTimesheetController::class, 'create'])->name('construction.manager.timesheet.user.add');
    Route::post('timesheet/store', [ConstructionManagerTimesheetController::class, 'store'])->name('construction.manager.timesheet.user.store');
    Route::post('timesheet/datatable/list', [ConstructionManagerTimesheetController::class, 'getTimesheetDataTable'])->name('construction.manager.timesheet.datatable.list');
    Route::get('timesheet/action/{id}', [ConstructionManagerTimesheetController::class, 'AddTimeSheetAction'])->name('construction.manager.timesheet.user.action');
    Route::post('timesheet/action/{id}', [ConstructionManagerTimesheetController::class, 'InsertTimesheetAction'])->name('construction.manager.timesheet.user.insert.action');
    Route::get('timesheet/edit/{id}', [ConstructionManagerTimesheetController::class, 'edit'])->name('construction.manager.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [ConstructionManagerTimesheetController::class, 'update'])->name('construction.manager.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [ConstructionManagerTimesheetController::class, 'delete'])->name('construction.manager.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [ConstructionManagerTimesheetController::class, 'ShowTimeSheet'])->name('construction.manager.timesheet.user.show');
    Route::get('timesheet/office/list', [ConstructionManagerTimesheetController::class, 'OfficeTimesheet'])->name('construction.manager.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [ConstructionManagerTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('construction.manager.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [ConstructionManagerTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('construction.manager.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [ConstructionManagerTimesheetController::class, 'getOfficeTimeSheetAction'])->name('construction.manager.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [ConstructionManagerTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('construction.manager.timesheet.office.save.data');
    Route::get('timesheet/office/week/commencing/{id}', [ConstructionManagerTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('construction.manager.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [ConstructionManagerTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('construction.manager.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [ConstructionManagerTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('construction.manager.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [ConstructionManagerTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('construction.manager.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [ConstructionManagerTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('construction.manager.timesheet.office.update.data');

    /** Receipt management routes */
    // Route::get('receipt/list', [ConstructionManagerReceiptController::class, 'index'])->name('construction.manager.receipt.user.list');
    // Route::post('receipt/datatable/list', [ConstructionManagerReceiptController::class, 'ReceiptDatatableList'])->name('construction.manager.receipt.datatable.list');
    // Route::get('receipt/action/{id}', [ConstructionManagerReceiptController::class, 'action'])->name('construction.manager.receipt.user.action');
    // Route::post('receipt/save/{id}', [ConstructionManagerReceiptController::class, 'ActionSave'])->name('construction.manager.receipt.user.save');
    // Route::get('receipt/show/{id}', [ConstructionManagerReceiptController::class, 'show'])->name('construction.manager.receipt.user.show');

    Route::get('receipt/list', [ConstructionManagerReceiptController::class, 'index'])->name('construction.manager.receipt.user.list');
    Route::post('receipt/datatable/list', [ConstructionManagerReceiptController::class, 'ReceiptDatatableList'])->name('construction.manager.receipt.datatable.list');
    Route::get('receipt/add', [ConstructionManagerReceiptController::class, 'create'])->name('construction.manager.receipt.user.add');
    Route::post('receipt/save', [ConstructionManagerReceiptController::class, 'store'])->name('construction.manager.receipt.user.save');
    Route::get('receipt/show/{id}', [ConstructionManagerReceiptController::class, 'show'])->name('construction.manager.receipt.user.show');
    Route::get('receipt/action/{id}', [ConstructionManagerReceiptController::class, 'action'])->name('construction.manager.receipt.user.action');
    Route::post('receipt/save/{id}', [ConstructionManagerReceiptController::class, 'ActionSave'])->name('construction.manager.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [ConstructionManagerReceiptController::class, 'exportExcel'])->name('construction.manager.receipt.export');

    /** Daily Diary Entry Management routes */
    Route::get('diary/list', [ConstructionManagerDiaryController::class, 'index'])->name('construction.manager.diary.list');
    Route::post('diary/datatable/', [ConstructionManagerDiaryController::class, 'DiaryDatatable'])->name('construction.manager.diary.datatable');
    Route::get('diary/add', [ConstructionManagerDiaryController::class, 'add'])->name('construction.manager.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'create'])->name('construction.manager.diary.create');
    Route::post('diary/submitted/user', [ConstructionManagerDiaryController::class, 'getSubmittedUser'])->name('construction.manager.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [ConstructionManagerDiaryController::class, 'labourCreate'])->name('construction.manager.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [ConstructionManagerDiaryController::class, 'labourStore'])->name('construction.manager.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [ConstructionManagerDiaryController::class, 'PlantCreate'])->name('construction.manager.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'PlantStore'])->name('construction.manager.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [ConstructionManagerDiaryController::class, 'MaterialCreate'])->name('construction.manager.diary.material.create');
    Route::post('diary/material/store/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialStore'])->name('construction.manager.diary.material.store');

    Route::get('diary/labour/list/{type}/{identifier}', [ConstructionManagerDiaryController::class, 'LabourList'])->name('construction.manager.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [ConstructionManagerDiaryController::class, 'LabourDataTableList'])->name('construction.manager.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [ConstructionManagerDiaryController::class, 'labourEdit'])->name('construction.manager.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [ConstructionManagerDiaryController::class, 'labourShow'])->name('construction.manager.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [ConstructionManagerDiaryController::class, 'labourUpdate'])->name('construction.manager.diary.labour.update');


    Route::get('diary/plant/list/{identifier}', [ConstructionManagerDiaryController::class, 'PlantList'])->name('construction.manager.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [ConstructionManagerDiaryController::class, 'PlantDataTableList'])->name('construction.manager.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'plantEdit'])->name('construction.manager.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'plantShow'])->name('construction.manager.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'plantUpdate'])->name('construction.manager.diary.plant.update');

    Route::get('diary/material/list/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialList'])->name('construction.manager.diary.material.list');
    Route::post('diary/material/list/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialDataTableList'])->name('construction.manager.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialEdit'])->name('construction.manager.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialShow'])->name('construction.manager.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'MaterialUpdate'])->name('construction.manager.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'DiarySave'])->name('construction.manager.diary.save');
    Route::post('diary/action/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'DiaryAction'])->name('construction.manager.diary.action');


    Route::get('diary/subcontractor/list/{identifier}', [ConstructionManagerDiaryController::class, 'SubcontractorList'])->name('construction.manager.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [ConstructionManagerDiaryController::class, 'subcontractorCreate'])->name('construction.manager.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'SubcontractorStore'])->name('construction.manager.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [ConstructionManagerDiaryController::class, 'SubcontractorDataTableList'])->name('construction.manager.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'subcontractorShow'])->name('construction.manager.diary.subcontractor.show');

    Route::get('diary/form/list', [ConstructionManagerDiaryController::class, 'FormList'])->name('construction.manager.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [ConstructionManagerDiaryController::class, 'formCreate'])->name('construction.manager.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'formStore'])->name('construction.manager.diary.form.store');
     Route::get('diary/form/show/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'formShow'])->name('construction.manager.diary.form.show');

    Route::get('diary/minor/plant/list', [ConstructionManagerDiaryController::class, 'minorPlantList'])->name('construction.manager.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'minorPlantCreate'])->name('construction.manager.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [ConstructionManagerDiaryController::class, 'minorPlantStore'])->name('construction.manager.diary.minor.plant.store');


    Route::post('diary/status/update/', [ConstructionManagerDiaryController::class, 'DiaryStatusUpdate'])->name('construction.manager.diary.status.update');
     //  Dockets list
     Route::get('docket/list', [ConstructionManagerDocketController::class, 'index'])->name('construction.manager.docket.index');
     Route::get('docket/add', [ConstructionManagerDocketController::class, 'create'])->name('docket.construction.manager.create');
     Route::post('docket/store', [ConstructionManagerDocketController::class, 'store'])->name('docket.construction.manager.store');
     Route::get('docket/edit/{id}', [ConstructionManagerDocketController::class, 'edit'])->name('docket.construction.manager.edit');
     Route::get('docket/view/{id}', [ConstructionManagerDocketController::class, 'show'])->name('docket.construction.manager.view');
     Route::post('docket/update/{id}', [ConstructionManagerDocketController::class, 'Update'])->name('docket.construction.manager.update');
     Route::get('docket/export/{id?}', [ConstructionManagerDocketController::class, 'exportExcel'])->name('docket.construction.manager.export');

     // Sub contractor list
    Route::get('subcontractor/list', [ConstructionManagerSubContractorController::class, 'index'])->name('construction.manager.subcontractor.index');
    Route::get('subcontractor/add', [ConstructionManagerSubContractorController::class, 'create'])->name('subcontractor.construction.manager.create');
    Route::post('subcontractor/store', [ConstructionManagerSubContractorController::class, 'store'])->name('subcontractor.construction.manager.store');
    Route::get('subcontractor/edit/{id}', [ConstructionManagerSubContractorController::class, 'edit'])->name('subcontractor.construction.manager.edit');
    Route::get('subcontractor/view/{id}', [ConstructionManagerSubContractorController::class, 'show'])->name('subcontractor.construction.manager.view');
    Route::get('subcontractor/delete/{id}', [ConstructionManagerSubContractorController::class, 'delete'])->name('subcontractor.construction.manager.delete');
    Route::post('subcontractor/update/{id}', [ConstructionManagerSubContractorController::class, 'Update'])->name('subcontractor.construction.manager.update');



    Route::get('leave/add', [ConstructionManagerLeaveController::class, 'create'])->name('construction.manager.leave.user.add');
    Route::post('leave/store', [ConstructionManagerLeaveController::class, 'store'])->name('construction.manager.leave.user.store');
    Route::get('leave/edit/{id}', [ConstructionManagerLeaveController::class, 'edit'])->name('construction.manager.leave.user.edit');
    Route::get('leave/certificate/delete/{id}', [ConstructionManagerLeaveController::class, 'DestroyCertificate'])->name('construction.manager.leave.user.certificate.delete');
    Route::post('leave/update/{id}', [ConstructionManagerLeaveController::class, 'update'])->name('construction.manager.leave.user.update');
    Route::get('leave/delete/{id}', [ConstructionManagerLeaveController::class, 'delete'])->name('construction.manager.leave.delete');

    // Change password
    Route::get('change/password', [ConstructionManagerUserController::class, 'ChangePasswordUser'])->name('construction.manager.change.password.index');
    Route::post('change/password', [ConstructionManagerUserController::class, 'UpdatePassword'])->name('construction.manager.change.password.update');


        // Manage Supplier
    Route::get('supplier/list', [ConstructionManagerSupplierController::class, 'index'])->name('construction.manager.supplier.list');
    Route::post('supplier/datatable/list', [ConstructionManagerSupplierController::class, 'SupplierDataTable'])->name('construction.manager.supplier.datatable.list');
    Route::get('supplier/create', [ConstructionManagerSupplierController::class, 'create'])->name('construction.manager.supplier.create');
    Route::post('supplier/store', [ConstructionManagerSupplierController::class, 'store'])->name('construction.manager.supplier.store');
    Route::get('supplier/edit/{id}', [ConstructionManagerSupplierController::class, 'edit'])->name('construction.manager.supplier.edit');
    Route::post('supplier/update/{id}', [ConstructionManagerSupplierController::class, 'update'])->name('construction.manager.supplier.update');
    Route::get('supplier/download', [ConstructionManagerSupplierController::class, 'DownloadSupplier'])->name('construction.manager.supplier.download');

    // Manage Asset
    Route::get('asset/list', [ConstructionManagerAssetController::class, 'index'])->name('construction.manager.asset.list');
    Route::post('asset/datatable/list', [ConstructionManagerAssetController::class, 'AssetDataTable'])->name('construction.manager.asset.datatable.list');
    Route::get('asset/capacity', [ConstructionManagerAssetController::class, 'getCapacityList'])->name('construction.manager.capacity.list');
    Route::get('asset/create', [ConstructionManagerAssetController::class, 'create'])->name('construction.manager.asset.create');
    Route::post('asset/store', [ConstructionManagerAssetController::class, 'store'])->name('construction.manager.asset.store');
    Route::get('asset/edit/{id}', [ConstructionManagerAssetController::class, 'edit'])->name('construction.manager.asset.edit');
    Route::post('asset/update/{id}', [ConstructionManagerAssetController::class, 'update'])->name('construction.manager.asset.update');
    Route::post('asset/delete/document/{id}', [ConstructionManagerAssetController::class, 'DeleteDocument'])->name('construction.manager.asset.document');
    Route::get('asset/download', [ConstructionManagerAssetController::class, 'DownloadAsset'])->name('construction.manager.asset.download');

    // Invoice Module
    Route::get('invoice/upload/list', [ConstructionManagerInvoiceController::class, 'InvoiceUploadList'])->name('construction.manager.invoice.upload.list');
    Route::get('invoice/entering/process/edit/{id}', [ConstructionManagerInvoiceController::class, 'EditEnteringProcess'])->name('construction.manager.invoice.edit.entering.process');
    Route::post('submit/process/edit/{id}', [ConstructionManagerInvoiceController::class, 'updateInvoice'])->name('construction.manager.invoice.update');
     // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [ConstructionManagerCashFlowController::class, 'InvoiceList'])->name('construction.manager.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [ConstructionManagerCashFlowController::class, 'RecipetList'])->name('construction.manager.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [ConstructionManagerCashFlowController::class, 'DebitList'])->name('construction.manager.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [ConstructionManagerCashFlowController::class, 'ShowSpendMoneyList'])->name('construction.manager.show.spend.money.list');

    //  My Project Register route
    Route::get('my/project/register/{id}', [ConstructionManagerProjectController::class, 'MyProjectRegister'])->name('construction.manager.my.project.register');
    Route::get('project/register/list', [ConstructionManagerProjectController::class, 'MyProjectRegisterList'])->name('construction.manager.my.project.register.list');
    Route::post('project/register/datatable/list', [ConstructionManagerProjectController::class, 'MyProjectRegisterDatatableList'])->name('construction.manager.my.project.register.datatable.list');

    Route::get('project/list', [ConstructionManagerProjectController::class, 'index'])->name('construction.manager.project.index');
    Route::post('project/datatable/list', [ConstructionManagerProjectController::class, 'ProjectDatatable'])->name('construction.manager.project.datatable');
    Route::match(['get','post'],'project/add', [ConstructionManagerProjectController::class, 'create'])->name('construction.manager.project.create');
    Route::get('project/edit/{id}', [ConstructionManagerProjectController::class, 'edit'])->name('construction.manager.project.edit');
    Route::match(['get','post'],'project/store', [ConstructionManagerProjectController::class, 'store'])->name('construction.manager.project.store');
    Route::get('project/get/client', [ConstructionManagerProjectController::class, 'getClient'])->name('construction.manager.project.get.client');
    Route::post('project/client/create', [ConstructionManagerProjectController::class, 'insertClient'])->name('construction.manager.project.client.store');
    Route::get('project/get/bankguarantee/amount', [ConstructionManagerProjectController::class, 'getBankGuaranteeAmount'])->name('construction.manager.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [ConstructionManagerProjectController::class, 'getCashRetentionsAmount'])->name('construction.manager.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [ConstructionManagerProjectController::class, 'delete'])->name('construction.manager.project.delete');
    Route::post('project/number/generate', [ConstructionManagerProjectController::class, 'getProjectNumberGenerate'])->name('construction.manager.project.number.generate');
    Route::post('project/status/update/', [ConstructionManagerProjectController::class, 'ProjectStatusUpdate'])->name('construction.manager.project.status.update');

    // Project material route
    Route::post('project/material/list', [ConstructionManagerProjectController::class, 'ProjectMaterialList'])->name('construction.manager.project.material.list');
    Route::post('project/material/store', [ConstructionManagerProjectController::class, 'SaveMaterials'])->name('construction.manager.project.material.store');
    Route::get('project/material/edit/{id}', [ConstructionManagerProjectController::class, 'EditMaterials'])->name('construction.manager.project.material.edit');
    Route::post('project/material/update/{id}', [ConstructionManagerProjectController::class, 'UpdateMaterials'])->name('construction.manager.project.material.update');
    Route::get('project/material/delete/{id}', [ConstructionManagerProjectController::class, 'DeleteMaterials'])->name('construction.manager.project.material.delete');
    Route::get('project/material/addtodairy', [ConstructionManagerProjectController::class, 'UpdateAddToDairy'])->name('construction.manager.project.material.addtodairy');

    // Project plant route
    Route::post('project/plantId/autocomplete', [ConstructionManagerProjectController::class, 'ProjectAutocomplete'])->name('construction.manager.project.plant.id.autocomplete');
    Route::post('project/plant/list', [ConstructionManagerProjectController::class, 'ProjectPlantList'])->name('construction.manager.project.plant.list');
    Route::post('project/plant/store', [ConstructionManagerProjectController::class, 'SavePlant'])->name('construction.manager.project.plant.store');
    Route::get('project/plant/edit/{id}', [ConstructionManagerProjectController::class, 'EditPlant'])->name('construction.manager.project.plant.edit');
    Route::post('project/plant/update/{id}', [ConstructionManagerProjectController::class, 'UpdatePlant'])->name('construction.manager.project.plant.update');
    Route::get('project/plant/delete/{id}', [ConstructionManagerProjectController::class, 'DeletePlant'])->name('construction.manager.project.plant.delete');
    Route::get('project/plant/addtodairy', [ConstructionManagerProjectController::class, 'UpdatePlantAddToDairy'])->name('construction.manager.project.plant.addtodairy');

    // Project labour route
    Route::match(['get','post'],'project/labour/list', [ConstructionManagerProjectController::class, 'ProjectLabourList'])->name('construction.manager.project.labour.list');
    Route::POST('project/labour/autocomplete', [ConstructionManagerProjectController::class, 'AutocompleteLabour'])->name('construction.manager.project.labour.autocomplete');
    Route::post('project/labour/store', [ConstructionManagerProjectController::class, 'Savelabour'])->name('construction.manager.project.labour.store');
    Route::match(['get','post'],'project/labour/edit/{id}', [ConstructionManagerProjectController::class, 'EditLabour'])->name('construction.manager.project.labour.edit');
    Route::post('project/labour/update/{id}', [ConstructionManagerProjectController::class, 'UpdateLabour'])->name('construction.manager.project.labour.update');
    Route::get('project/labour/delete/{id}', [ConstructionManagerProjectController::class, 'DeleteLabour'])->name('construction.manager.project.labour.delete');
    Route::get('project/labour/addtodairy', [ConstructionManagerProjectController::class, 'UpdateLabourAddToDairy'])->name('construction.manager.project.labour.addtodairy');


    Route::get('project/job/cost/control/{project_id}', [ConstructionManagerProjectController::class, 'getJobCostControl'])->name('construction.manager.job.cost.control');
     // Invoice summary
     Route::get('project/invoice/summary/list/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('construction.manager.project.invoice.summary');
     Route::get('project/invoice/create/summary/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('construction.manager.project.create.invoice.summary');
     Route::post('project/invoice/summary/store/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('construction.manager.project.store.invoice.summary');
     Route::post('project/invoice/summary/datatable/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('construction.manager.project.invoice.summary.datatable');
     Route::get('project/invoice/edit/summary/{project_id}/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('construction.manager.project.edit.invoice.summary');
     Route::post('project/invoice/summary/update/{project_id}/{id}', [ConstructionManagerProjectClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('construction.manager.project.update.invoice.summary');

     // Claim progress summary
     Route::get('project/claim/progress/summary/{id}', [ConstructionManagerClaimSummaryController::class, 'getClaimSummary'])->name('construction.manager.project.claim.summary');
     Route::get('project/download/claim/summary/{id}', [ConstructionManagerClaimSummaryController::class, 'DownloadClaimSummary'])->name('construction.manager.project.download.claim.summary');
     Route::get('project/create/claim/payment/summary/{id}', [ConstructionManagerClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('construction.manager.project.create.claim.summary');
     Route::post('project/store/claim/payment/summary/{id}', [ConstructionManagerClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('construction.manager.project.store.claim.summary');
     Route::get('project/claim/payment/summary/list/{id}', [ConstructionManagerClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('construction.manager.project.claim.payment.summary.list');
     Route::post('project/claim/payment/summary/datatable/{id}', [ConstructionManagerClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('construction.manager.project.claim.payment.summary.datatable');

     // Claim progress schedule
     Route::get('project/create/claim/progress/schedule/{id}', [ConstructionManagerClaimProgressScheduleController::class, 'CreateClaim'])->name('construction.manager.project.create.claim.progress.schedule');
     Route::post('project/claim/progress/schedule/store/{id}', [ConstructionManagerClaimProgressScheduleController::class, 'StoreClaim'])->name('construction.manager.project.store.claim.progress.schedule');

     // Variations Register
     Route::get('project/variations/{id}', [ConstructionManagerVariationController::class, 'getVariationList'])->name('construction.manager.project.variation.list');
     Route::post('project/variations/datatable/{id}', [ConstructionManagerVariationController::class, 'getVariationDatatableList'])->name('construction.manager.project.variation.datatable.list');
     Route::get('project/variation/add/{id}', [ConstructionManagerVariationController::class, 'CreateVariation'])->name('construction.manager.project.variation.create');
     Route::post('project/variation/save/{id}', [ConstructionManagerVariationController::class, 'SaveVariation'])->name('construction.manager.project.variation.save');
     Route::get('project/variation/edit/{id}/{project_id}', [ConstructionManagerVariationController::class, 'EditVariation'])->name('construction.manager.project.variation.edit');
     Route::get('project/download/variation/{id}', [ConstructionManagerVariationController::class, 'DownloadVariation'])->name('construction.manager.project.download.variation');
     Route::post('project/variation/status/update/', [ConstructionManagerVariationController::class, 'VariationStatusUpdate'])->name('construction.manager.project.variation.status.update');

     // ETO Register
     Route::get('project/eot/{id}', [ConstructionManagerEOTController::class, 'getEotList'])->name('construction.manager.project.eot.list');
     Route::post('project/eot/datatable/{id}', [ConstructionManagerEOTController::class, 'getEotDatatableList'])->name('construction.manager.project.eot.datatable.list');
     Route::get('project/eot/add/{id}', [ConstructionManagerEOTController::class, 'CreateEot'])->name('construction.manager.project.eot.create');
     Route::post('project/eot/save/{id}', [ConstructionManagerEOTController::class, 'SaveEot'])->name('construction.manager.project.eot.save');
     Route::get('project/eot/edit/{id}/{project_id}', [ConstructionManagerEOTController::class, 'EditEot'])->name('construction.manager.project.eot.edit');
     Route::get('project/download/eot/{id}', [ConstructionManagerEOTController::class, 'DownloadEot'])->name('construction.manager.project.download.eot');

     // Plant Register

     Route::get('project/plant/{id}', [ConstructionManagerPlantController::class, 'getPlantList'])->name('construction.manager.project.plants.list');
     Route::post('project/plant/datatable/{id}', [ConstructionManagerPlantController::class, 'getPlantDatatableList'])->name('construction.manager.project.plants.datatable.list');
     Route::get('project/plant/add/{id}', [ConstructionManagerPlantController::class, 'CreatePlant'])->name('construction.manager.project.plants.create');
     Route::post('project/plant/store/{id}', [ConstructionManagerPlantController::class, 'StorePlant'])->name('construction.manager.project.plants.store');
     Route::get('project/plant/edit/{id}/{project_id}', [ConstructionManagerPlantController::class, 'EditPlant'])->name('construction.manager.project.edit.plants');
     Route::post('project/plant/delete/attachment/{id}', [ConstructionManagerPlantController::class, 'DeleteAttachment'])->name('construction.manager.project.plants.delete.attachment');
     Route::post('project/plant/edit/{id}/{project_id}', [ConstructionManagerPlantController::class, 'UpdatePlant'])->name('construction.manager.project.plants.update');
     Route::get('project/download/plant/{id}', [ConstructionManagerPlantController::class, 'DownloadPlant'])->name('construction.manager.project.download.plants');
     
     
     
     // Project Document routes

    // Manage Document

    Route::get('document/list/{project_id}', [ConstructionManagerDocumentController::class, 'getdocument'])->name('construction.manager.document.project.list');
    Route::post('document/datatable/list/{project_id}', [ConstructionManagerDocumentController::class, 'DocumentDatatableList'])->name('construction.manager.document.project.datatable.list');
    Route::get('document/add/{project_id}', [ConstructionManagerDocumentController::class, 'addDocument'])->name('construction.manager.document.project.add');
    Route::post('document/store/{project_id}', [ConstructionManagerDocumentController::class, 'DocumentStore'])->name('construction.manager.document.project.store');
    Route::get('document/edit/{id}/{project_id}', [ConstructionManagerDocumentController::class, 'editDocument'])->name('construction.manager.document.project.edit');
    Route::get('document/delete/file/{id}', [ConstructionManagerDocumentController::class, 'DeleteDocumentFile'])->name('construction.manager.document.project.file.delete');
    Route::post('document/update/{id}/{project_id}', [ConstructionManagerDocumentController::class, 'DocumentUpdate'])->name('construction.manager.document.project.update');

    // Document Category
    Route::get('document-categories/list', [ConstructionManagerDocumentCategoriesController::class, 'getDocumentCategory'])->name('construction.manager.documentCategories.project.list');
    Route::post('document-categories/datatable/list', [ConstructionManagerDocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('construction.manager.documentCategories.project.datatable.list');
    Route::get('document-categories/add', [ConstructionManagerDocumentCategoriesController::class, 'addDocumentCategory'])->name('construction.manager.documentCategories.project.add');
    Route::post('document-categories/store', [ConstructionManagerDocumentCategoriesController::class, 'documentCategoryStore'])->name('construction.manager.documentCategories.project.store');
    Route::get('document-categories/edit/{id}', [ConstructionManagerDocumentCategoriesController::class, 'editDocumentCategory'])->name('construction.manager.documentCategories.project.edit');
    Route::get('document-categories/delete/{id}', [ConstructionManagerDocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('construction.manager.documentCategories.project.file.delete');
    Route::post('document-categories/update/{id}', [ConstructionManagerDocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('construction.manager.documentCategories.project.update');
    
    // Manage Photos

    Route::get('photo/list/{project_id}', [ConstructionManagerDocumentController::class, 'getPhoto'])->name('construction.manager.photo.project.list');
    Route::post('photo/datatable/list/{project_id}', [ConstructionManagerDocumentController::class, 'PhotoDatatableList'])->name('construction.manager.photo.project.datatable.list');
    Route::get('photo/add/{project_id}', [ConstructionManagerDocumentController::class, 'addPhoto'])->name('construction.manager.photo.project.add');
    Route::post('photo/store/{project_id}', [ConstructionManagerDocumentController::class, 'PhotoStore'])->name('construction.manager.photo.project.store');
    Route::get('photo/edit/{id}/{project_id}', [ConstructionManagerDocumentController::class, 'editPhoto'])->name('construction.manager.photo.project.edit');
    Route::get('photo/delete/file/{id}/{project_id}', [ConstructionManagerDocumentController::class, 'DeletePhotoFile'])->name('construction.manager.photo.project.file.delete');
    Route::post('photo/update/{id}/{project_id}', [ConstructionManagerDocumentController::class, 'PhotoUpdate'])->name('construction.manager.photo.project.update');
    
    
    
    Route::get('asset/capacity', [ConstructionManagerAssetController::class, 'getCapacityList'])->name('construction.manager.plant.capacity.list');


     


     //Report Routes
        //Projects
        Route::get('report/project/dashboard',[ConstructionManagerProjectReportController::class,'index'])->name('construction.manager.project.report.dashboard');
        Route::get('report/project/claim-project-register',[ConstructionManagerProjectReportController::class,'claimProjectRegister'])->name('construction.manager.project.claim.register.report');
        Route::get('report/project/invoice-summary',[ConstructionManagerProjectReportController::class,'invoiceSummary'])->name('construction.manager.project.invoice.summary.report');
        Route::get('report/project/variation-register',[ConstructionManagerProjectReportController::class,'variationRegister'])->name('construction.manager.project.variation.register.report');
        Route::get('report/project/eot-register',[ConstructionManagerProjectReportController::class,'eotRegister'])->name('construction.manager.project.eot.register.report');
        Route::get('report/project/plant-register',[ConstructionManagerProjectReportController::class,'plantRegister'])->name('construction.manager.project.plant.register.report');
        Route::get('report/project/field-doc-register',[ConstructionManagerProjectReportController::class,'fieldDocRegister'])->name('construction.manager.project.field.doc.register.report');
        Route::get('report/project/labour-register',[ConstructionManagerProjectReportController::class,'labourRegister'])->name('construction.manager.project.labour.register.report');
        Route::get('report/project/claim-progress-schedule/{id}',[ConstructionManagerProjectReportController::class,'claimProgressSchedule'])->name('construction.manager.project.claim.progress.schedule.report');
        Route::get('report/project/job-cost-control/{id}',[ConstructionManagerProjectReportController::class,'jobCostControl'])->name('construction.manager.project.job.cost.control.report');
        Route::get('report/project/forecasting',[ConstructionManagerProjectReportController::class,'forecastingReport'])->name('construction.manager.project.forecasting.report');

        //Cashflow
        Route::get('report/cashflow/dashboard',[ConstructionManagerCashflowReportController::class,'index'])->name('construction.manager.cashflow.report.dashboard');
        Route::get('report/cashflow/reciept',[ConstructionManagerCashflowReportController::class,'recieptRegister'])->name('construction.manager.cashflow.report.reciept.register');
        Route::get('report/invoice/summary',[ConstructionManagerCashflowReportController::class,'invoiceSummary'])->name('construction.manager.cashflow.report.invoice.summary');
        Route::get('report/cashflow/direct/debit',[ConstructionManagerCashflowReportController::class,'directDebit'])->name('construction.manager.cashflow.report.direct.debit');
        Route::get('report/cashflow/spend-money',[ConstructionManagerCashflowReportController::class,'spendMoney'])->name('construction.manager.cashflow.report.spend.money');
        Route::get('report/cashflow/receive-money',[ConstructionManagerCashflowReportController::class,'receiveMoney'])->name('construction.manager.cashflow.report.receive.money');

        Route::get('report/supplier',[ConstructionManagerSupplierReportController::class,'index'])->name('construction.manager.supplier.report.index');
        Route::post('supplier/report/datatable/list', [ConstructionManagerSupplierReportController::class, 'SupplierReportDataTable'])->name('construction.manager.report.supplier.datatable.list');


        //Hr Report
        Route::get('report/hr/dashboard',[ConstructionManagerHrReportController::class,'index'])->name('construction.manager.hr.report.dashboard');

        Route::get('report/employee-register',[ConstructionManagerHrReportController::class,'employeeRegister'])->name('construction.manager.hr.report.employee.register');

        Route::get('report/office-assignment-register',[ConstructionManagerHrReportController::class,'officeAssets'])->name('construction.manager.hr.report.office.assets');

        Route::get('report/leave-register',[ConstructionManagerHrReportController::class,'leaveRegister'])->name('construction.manager.hr.report.leave.register');

        Route::get('report/document-register',[ConstructionManagerHrReportController::class,'documentRegister'])->name('construction.manager.hr.report.document.register');

        Route::get('report/timesheet-register',[ConstructionManagerHrReportController::class,'timesheetRegister'])->name('construction.manager.hr.report.timesheet.register');



        Route::get('client/list', [ConstructionManagerClientController::class, 'index'])->name('construction.manager.client.index');
        Route::get('client/add', [ConstructionManagerClientController::class, 'create'])->name('construction.manager.client.create');
        Route::post('client/store', [ConstructionManagerClientController::class, 'store'])->name('construction.manager.client.store');
        Route::get('client/edit/{id}', [ConstructionManagerClientController::class, 'edit'])->name('construction.manager.client.edit');
        Route::post('client/update/{id}', [ConstructionManagerClientController::class, 'update'])->name('construction.manager.client.update');
        Route::post('client/status/update/{id}', [ConstructionManagerClientController::class, 'StatusUpdate'])->name('construction.manager.client.status.update');
        Route::get('client/view/{id}', [ConstructionManagerClientController::class, 'show'])->name('construction.manager.client.view');
        Route::get('client/delete/{id}', [ConstructionManagerClientController::class, 'delete'])->name('construction.manager.client.delete');
        Route::get('client/export/{id?}', [ConstructionManagerClientController::class, 'DownloadClientList'])->name('construction.manager.client.export');

        Route::get('field-form/list', [ConstructionManagerFieldFormController::class, 'getdocument'])->name('construction.manager.field.form.user.list');
        Route::post('field-form/datatable/list', [ConstructionManagerFieldFormController::class, 'DocumentDatatableList'])->name('construction.manager.field.form.datatable.list');
        Route::get('field-form/add', [ConstructionManagerFieldFormController::class, 'addDocument'])->name('construction.manager.field.form.user.add');
        Route::post('field-form/store', [ConstructionManagerFieldFormController::class, 'DocumentStore'])->name('construction.manager.field.form.user.store');
        Route::get('field-form/edit/{id}', [ConstructionManagerFieldFormController::class, 'editDocument'])->name('construction.manager.field.form.user.edit');
        Route::post('field-form/delete/file/{id}', [ConstructionManagerFieldFormController::class, 'DestroyCertificate'])->name('construction.manager.field.form.user.file.delete');
        Route::post('field-form/update/{id}', [ConstructionManagerFieldFormController::class, 'DocumentUpdate'])->name('construction.manager.field.form.user.update');
        Route::get('field-form/export/{id?}', [ConstructionManagerFieldFormController::class, 'exportExcel'])->name('construction.manager.field.form.export');
    });
