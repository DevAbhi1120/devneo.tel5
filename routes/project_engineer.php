<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectEngineerManager\DashboardController as ProjectEngineerManagerDashboardController;
use App\Http\Controllers\ProjectEngineerManager\UserController as ProjectEngineerManagerUserController;
use App\Http\Controllers\ProjectEngineerManager\LeaveController as ProjectEngineerManagerLeaveController;
use App\Http\Controllers\ProjectEngineerManager\TimesheetController as ProjectEngineerManagerTimesheetController;
use App\Http\Controllers\ProjectEngineerManager\ReceiptController as ProjectEngineerManagerReceiptController;
use App\Http\Controllers\ProjectEngineerManager\FieldFormController as ProjectEngineerManagerFieldFormController;
use App\Http\Controllers\ProjectEngineerManager\DiaryController as ProjectEngineerManagerDiaryController;
use App\Http\Controllers\ProjectEngineerManager\DocketController as ProjectEngineerManagerDocketController;
use App\Http\Controllers\ProjectEngineerManager\SubContractorController as ProjectEngineerManagerSubContractorController;
use App\Http\Controllers\ProjectEngineerManager\UserPaymentFrequencyController as ProjectEngineerManagerUserPaymentFrequencyController;
use App\Http\Controllers\ProjectEngineerManager\SupplierController as ProjectEngineerManagerSupplierController;
use App\Http\Controllers\ProjectEngineerManager\AssetController as ProjectEngineerManagerAssetController;
use App\Http\Controllers\ProjectEngineerManager\CashFlowController as ProjectEngineerManagerCashFlowController;
use App\Http\Controllers\ProjectEngineerManager\ProjectController as ProjectEngineerManagerProjectController;
use App\Http\Controllers\ProjectEngineerManager\ClaimSummaryController as ProjectEngineerManagerClaimSummaryController;
use App\Http\Controllers\ProjectEngineerManager\ClaimProgressScheduleController as ProjectEngineerManagerClaimProgressScheduleController;
use App\Http\Controllers\ProjectEngineerManager\ProjectClaimsInvoiceSummariesController as ProjectEngineerManagerProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\ProjectEngineerManager\VariationController as ProjectEngineerManagerVariationController;
use App\Http\Controllers\ProjectEngineerManager\EOTController as ProjectEngineerManagerEOTController;
use App\Http\Controllers\ProjectEngineerManager\PlantController as ProjectEngineerManagerPlantController;

use App\Http\Controllers\ProjectEngineerManager\InvoiceController as ProjectEngineerManagerInvoiceController;
//report controller
use App\Http\Controllers\ProjectEngineerManager\ProjectReportController as ProjectEngineerManagerProjectReportController;
use App\Http\Controllers\ProjectEngineerManager\CashflowReportController as ProjectEngineerManagerCashflowReportController;
use App\Http\Controllers\ProjectEngineerManager\SupplierReportController as ProjectEngineerManagerSupplierReportController;
use App\Http\Controllers\ProjectEngineerManager\HrReportController as ProjectEngineerManagerHrReportController;
use App\Http\Controllers\ProjectEngineerManager\ClientController as ProjectEngineerManagerClientController;

use App\Http\Controllers\ProjectEngineerManager\DocumentController as ProjectEngineerManagerDocumentController;
use App\Http\Controllers\ProjectEngineerManager\DocumentCategoriesController as ProjectEngineerManagerDocumentCategoriesController;

Route::group(['prefix' => 'project-engineer','middleware' => ['auth','role:Project Engineer|project engineer']], function() {

    Route::get('dashboard', [ProjectEngineerManagerDashboardController::class, 'index'])->name('project.engineer.dashboard');
    Route::get('projects_dashboard', [engineerDashboardController::class, 'project_dashboard'])->name('manager.project.dashboard');

    Route::get('logout', [ProjectEngineerManagerDashboardController::class, 'logout'])->name('project.engineer.logout');
    //Route::get('profile/dashboard', [ProjectEngineerManagerUserController::class, 'index'])->name('project.engineer.profile.dashboard.index');

     //Manage My Detail
     Route::get('my-detail/{id}', [ProjectEngineerManagerUserController::class, 'EditMyDetail'])->name('project.engineer.edit.my.detail');
     Route::post('my-detail/{id}', [ProjectEngineerManagerUserController::class, 'UpdateMyDetail'])->name('project.engineer.update.my.detail');
     Route::get('my-contract/{id}', [ProjectEngineerManagerUserController::class, 'EditMyContract'])->name('project.engineer.edit.my.contract');
     Route::post('my-contract/{id}', [ProjectEngineerManagerUserController::class, 'UpdateMyContract'])->name('project.engineer.update.my.contract');

    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [ProjectEngineerManagerUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('project.engineer.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [ProjectEngineerManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('project.engineer.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [ProjectEngineerManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('project.engineer.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [ProjectEngineerManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('project.engineer.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [ProjectEngineerManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('project.engineer.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [ProjectEngineerManagerTimesheetController::class, 'getUserTimeSheetList'])->name('project.engineer.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [ProjectEngineerManagerTimesheetController::class, 'UserTimeSheetCreate'])->name('project.engineer.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [ProjectEngineerManagerTimesheetController::class, 'UserTimeSheetEdit'])->name('project.engineer.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [ProjectEngineerManagerTimesheetController::class, 'UserTimeSheetUpdate'])->name('project.engineer.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [ProjectEngineerManagerTimesheetController::class, 'UserTimeSheetDelete'])->name('project.engineer.user.timesheet.required.delete');

    Route::get('timesheet/export/{id?}', [ProjectEngineerManagerTimesheetController::class, 'exportExcel'])->name('project.engineer.timesheet.user.export');


     /** User Certificates or Qualifications Management */

     Route::get('my-certificates/{id}', [ProjectEngineerManagerUserController::class, 'EditMyCertificates'])->name('project.engineer.edit.my.certificates');

      Route::post('user/add-certificates', [ProjectEngineerManagerUserController::class, 'InsertCertificate'])->name('project.engineer.user.add.certificate');
      Route::post('user/edit-certificate/{id}', [ProjectEngineerManagerUserController::class, 'EditCertificate'])->name('project.engineer.user.edit.certificate');
      Route::post('user/update-certificate/{id}', [ProjectEngineerManagerUserController::class, 'UpdateCertificate'])->name('project.engineer.user.update.certificate');
      Route::post('user/view-attachment', [ProjectEngineerManagerUserController::class, 'ViewAttachment'])->name('project.engineer.user.view.attachment');
      Route::post('user/store-attachment', [ProjectEngineerManagerUserController::class, 'UploadAttachment'])->name('project.engineer.user.store.attachment');
      Route::post('user/certificate/delete/{id}', [ProjectEngineerManagerUserController::class, 'DestroyCertificate'])->name('project.engineer.user.certificate.delete');

      Route::post('user/add-profile-certificates/{id}', [ProjectEngineerManagerUserController::class, 'InsertProfileCertificate'])->name('project.engineer.user.add.profile.certificate');

    // new getUserCertificateTitleList
      Route::post('user/certificate/title/list', [ProjectEngineerManagerUserController::class, 'getUserCertificateTitleList'])->name('project.engineer.user.configuration.title.certificate.list');
      Route::post('user/certificate/title/create', [ProjectEngineerManagerUserController::class, 'UserCertificateTitleCreate'])->name('project.engineer.user.title.certificate.create');
      Route::get('user/certificate/title/{id}', [ProjectEngineerManagerUserController::class, 'UserCertificateTitleEdit'])->name('project.engineer.user.title.certificate.edit');
      Route::post('user/certificate/title/{id}', [ProjectEngineerManagerUserController::class, 'UserCertificateTitleUpdate'])->name('project.engineer.user.title.certificate.update');
      Route::get('user/certificate/delete/title/{id}', [ProjectEngineerManagerUserController::class, 'UserCertificateTitleDelete'])->name('project.engineer.user.title.certificate.delete');

    Route::post('user/employment/type/list', [ProjectEngineerManagerUserController::class, 'getUserEmploymentTypeList'])->name('project.engineer.user.employment.type.list');
    Route::post('user/employment/type/create', [ProjectEngineerManagerUserController::class, 'UserEmploymentTypeCreate'])->name('project.engineer.user.employment.type.create');
    Route::get('user/employment/type/{id}', [ProjectEngineerManagerUserController::class, 'UserEmploymentTypeEdit'])->name('project.engineer.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [ProjectEngineerManagerUserController::class, 'UserEmploymentTypeUpdate'])->name('project.engineer.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [ProjectEngineerManagerUserController::class, 'UserEmploymentTypeDelete'])->name('project.engineer.user.employment.type.delete');

    Route::get('user/list', [ProjectEngineerManagerUserController::class, 'index'])->name('project.engineer.user.index');
    Route::get('user/add', [ProjectEngineerManagerUserController::class, 'create'])->name('project.engineer.user.create');
    Route::post('user/store', [ProjectEngineerManagerUserController::class, 'store'])->name('project.engineer.user.store');
    Route::get('user/edit/{id}', [ProjectEngineerManagerUserController::class, 'edit'])->name('project.engineer.user.edit');
    Route::post('user/update/{id}', [ProjectEngineerManagerUserController::class, 'update'])->name('project.engineer.user.update');
    Route::get('user/delete/{id}', [ProjectEngineerManagerUserController::class, 'destroy'])->name('project.engineer.user.delete');
    //Manage Leave route

    // Route::get('leave/list', [ProjectEngineerManagerLeaveController::class, 'index'])->name('project.engineer.leave.list.index');
    // Route::get('leave/action/{id}', [ProjectEngineerManagerLeaveController::class, 'AddleaveAction'])->name('project.engineer.leave.user.action');
    // Route::get('leave/view/{id}', [ProjectEngineerManagerLeaveController::class, 'show'])->name('project.engineer.leave.user.show');
    // Route::post('leave/action/{id}', [ProjectEngineerManagerLeaveController::class, 'InsertleaveAction'])->name('project.engineer.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [ProjectEngineerManagerLeaveController::class, 'LeaveCertificates'])->name('project.engineer.leave.user.certificates');

    // Route::get('leave/list', [ProjectEngineerManagerLeaveController::class, 'index'])->name('project.engineer.leave.list.index');
    Route::get('leave/action/{id}', [ProjectEngineerManagerLeaveController::class, 'AddleaveAction'])->name('project.engineer.leave.user.action');
    // Route::get('leave/view/{id}', [ProjectEngineerManagerLeaveController::class, 'show'])->name('project.engineer.leave.user.show');
    Route::post('leave/action/{id}', [ProjectEngineerManagerLeaveController::class, 'InsertleaveAction'])->name('project.engineer.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [ProjectEngineerManagerLeaveController::class, 'LeaveCertificates'])->name('project.engineer.leave.user.certificates');

    Route::get('leave/list', [ProjectEngineerManagerLeaveController::class, 'index'])->name('project.engineer.leave.list.index');

    Route::get('leave/add', [ProjectEngineerManagerLeaveController::class, 'create'])->name('project.engineer.leave.user.add');

    Route::post('leave/store', [ProjectEngineerManagerLeaveController::class, 'store'])->name('project.engineer.leave.user.store');

    Route::get('leave/edit/{id}', [ProjectEngineerManagerLeaveController::class, 'edit'])->name('project.engineer.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [ProjectEngineerManagerLeaveController::class, 'DestroyCertificate'])->name('project.engineer.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [ProjectEngineerManagerLeaveController::class, 'update'])->name('project.engineer.leave.user.update');

    Route::get('leave/view/{id}', [ProjectEngineerManagerLeaveController::class, 'show'])->name('project.engineer.leave.user.show');

    Route::get('leave/delete/{id}', [ProjectEngineerManagerLeaveController::class, 'delete'])->name('project.engineer.leave.delete');

    Route::post('leave/certificates/{id}', [ProjectEngineerManagerLeaveController::class, 'LeaveCertificates'])->name('project.engineer.leave.user.certificates');

    Route::get('leave/export/{id?}', [ProjectEngineerManagerLeaveController::class, 'exportExcel'])->name('project.engineer.leave.user.export');

    // Manage timesheet route

    //Timesheet management routes
    Route::get('timesheet/list', [ProjectEngineerManagerTimesheetController::class, 'index'])->name('project.engineer.timesheet.list.index');
    Route::get('timesheet/add', [ProjectEngineerManagerTimesheetController::class, 'create'])->name('project.engineer.timesheet.user.add');
    Route::post('timesheet/store', [ProjectEngineerManagerTimesheetController::class, 'store'])->name('project.engineer.timesheet.user.store');
    Route::post('timesheet/datatable/list', [ProjectEngineerManagerTimesheetController::class, 'getTimesheetDataTable'])->name('project.engineer.timesheet.datatable.list');
    Route::get('timesheet/action/{id}', [ProjectEngineerManagerTimesheetController::class, 'AddTimeSheetAction'])->name('project.engineer.timesheet.user.action');
    Route::post('timesheet/action/{id}', [ProjectEngineerManagerTimesheetController::class, 'InsertTimesheetAction'])->name('project.engineer.timesheet.user.insert.action');

    Route::get('timesheet/edit/{id}', [ProjectEngineerManagerTimesheetController::class, 'edit'])->name('project.engineer.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [ProjectEngineerManagerTimesheetController::class, 'update'])->name('project.engineer.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [ProjectEngineerManagerTimesheetController::class, 'delete'])->name('project.engineer.timesheet.user.delete');

    Route::get('timesheet/show/{id}', [ProjectEngineerManagerTimesheetController::class, 'ShowTimeSheet'])->name('project.engineer.timesheet.user.show');
    Route::get('timesheet/office/list', [ProjectEngineerManagerTimesheetController::class, 'OfficeTimesheet'])->name('project.engineer.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [ProjectEngineerManagerTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('project.engineer.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [ProjectEngineerManagerTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('project.engineer.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [ProjectEngineerManagerTimesheetController::class, 'getOfficeTimeSheetAction'])->name('project.engineer.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [ProjectEngineerManagerTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('project.engineer.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [ProjectEngineerManagerTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('project.engineer.timesheet.office.week.commencing');

    Route::post('timesheet/office/weekend/datatable/list/{id}', [ProjectEngineerManagerTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('project.engineer.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [ProjectEngineerManagerTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('project.engineer.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [ProjectEngineerManagerTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('project.engineer.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [ProjectEngineerManagerTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('project.engineer.timesheet.office.update.data');
    

    /** Receipt management routes */
    // Route::get('receipt/list', [ProjectEngineerManagerReceiptController::class, 'index'])->name('project.engineer.receipt.user.list');
    // Route::post('receipt/datatable/list', [ProjectEngineerManagerReceiptController::class, 'ReceiptDatatableList'])->name('project.engineer.receipt.datatable.list');
    // Route::get('receipt/action/{id}', [ProjectEngineerManagerReceiptController::class, 'action'])->name('project.engineer.receipt.user.action');
    // Route::post('receipt/save/{id}', [ProjectEngineerManagerReceiptController::class, 'ActionSave'])->name('project.engineer.receipt.user.save');
    // Route::get('receipt/show/{id}', [ProjectEngineerManagerReceiptController::class, 'show'])->name('project.engineer.receipt.user.show');

    Route::get('receipt/list', [ProjectEngineerManagerReceiptController::class, 'index'])->name('project.engineer.receipt.user.list');
    Route::post('receipt/datatable/list', [ProjectEngineerManagerReceiptController::class, 'ReceiptDatatableList'])->name('project.engineer.receipt.datatable.list');
    Route::get('receipt/add', [ProjectEngineerManagerReceiptController::class, 'create'])->name('project.engineer.receipt.user.add');
    Route::post('receipt/save', [ProjectEngineerManagerReceiptController::class, 'store'])->name('project.engineer.receipt.user.save');
    Route::get('receipt/show/{id}', [ProjectEngineerManagerReceiptController::class, 'show'])->name('project.engineer.receipt.user.show');
    Route::get('receipt/action/{id}', [ProjectEngineerManagerReceiptController::class, 'action'])->name('project.engineer.receipt.user.action');
    Route::post('receipt/save/{id}', [ProjectEngineerManagerReceiptController::class, 'ActionSave'])->name('project.engineer.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [ProjectEngineerManagerReceiptController::class, 'exportExcel'])->name('project.engineer.receipt.user.export');


    /** Daily Diary Entry Management routes */
    Route::get('diary/list', [ProjectEngineerManagerDiaryController::class, 'index'])->name('project.engineer.diary.list');
    Route::post('diary/datatable/', [ProjectEngineerManagerDiaryController::class, 'DiaryDatatable'])->name('project.engineer.diary.datatable');

    Route::get('diary/add', [ProjectEngineerManagerDiaryController::class, 'add'])->name('project.engineer.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'create'])->name('project.engineer.diary.create');
    Route::post('diary/submitted/user', [ProjectEngineerManagerDiaryController::class, 'getSubmittedUser'])->name('project.engineer.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'labourCreate'])->name('project.engineer.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'labourStore'])->name('project.engineer.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'PlantCreate'])->name('project.engineer.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'PlantStore'])->name('project.engineer.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'MaterialCreate'])->name('project.engineer.diary.material.create');
    Route::post('diary/material/store/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialStore'])->name('project.engineer.diary.material.store');

    Route::post('diary/material/get-product-by-category', [ProjectEngineerManagerDiaryController::class, 'getProductsByCategory'])->name('get-project-engineer-products-withCategory');

    Route::get('diary/labour/list/{type}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'LabourList'])->name('project.engineer.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'LabourDataTableList'])->name('project.engineer.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'labourEdit'])->name('project.engineer.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'labourShow'])->name('project.engineer.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'labourUpdate'])->name('project.engineer.diary.labour.update');


    Route::get('diary/plant/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'PlantList'])->name('project.engineer.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'PlantDataTableList'])->name('project.engineer.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'plantEdit'])->name('project.engineer.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'plantShow'])->name('project.engineer.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'plantUpdate'])->name('project.engineer.diary.plant.update');

    Route::get('diary/material/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialList'])->name('project.engineer.diary.material.list');
    Route::post('diary/material/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialDataTableList'])->name('project.engineer.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialEdit'])->name('project.engineer.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialShow'])->name('project.engineer.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MaterialUpdate'])->name('project.engineer.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'DiarySave'])->name('project.engineer.diary.save');
    Route::post('diary/action/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'DiaryAction'])->name('project.engineer.diary.action');


    Route::get('diary/subcontractor/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'SubcontractorList'])->name('project.engineer.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'subcontractorCreate'])->name('project.engineer.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'SubcontractorStore'])->name('project.engineer.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [ProjectEngineerManagerDiaryController::class, 'SubcontractorDataTableList'])->name('project.engineer.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'subcontractorShow'])->name('project.engineer.diary.subcontractor.show');

    Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'subcontractorEdit'])->name('project.engineer.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'SubcontractorUpdate'])->name('project.engineer.diary.subcontractor.update');


    Route::get('diary/form/list', [ProjectEngineerManagerDiaryController::class, 'FormList'])->name('project.engineer.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'formCreate'])->name('project.engineer.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'formStore'])->name('project.engineer.diary.form.store');
     Route::get('diary/form/show/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'formShow'])->name('project.engineer.diary.form.show');

    Route::get('diary/minor/plant/list', [ProjectEngineerManagerDiaryController::class, 'minorPlantList'])->name('project.engineer.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'minorPlantCreate'])->name('project.engineer.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'minorPlantStore'])->name('project.engineer.diary.minor.plant.store');

    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MinorPlantEdit'])->name('project.engineer.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [ProjectEngineerManagerDiaryController::class, 'MinorPlantShow'])->name('project.engineer.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [ProjectEngineerManagerDiaryController::class, 'MinorPlantUpdate'])->name('project.engineer.diary.minor.plant.update');


    Route::post('diary/status/update/', [ProjectEngineerManagerDiaryController::class, 'DiaryStatusUpdate'])->name('project.engineer.diary.status.update');
     //  Dockets list
    Route::get('docket/list', [ProjectEngineerManagerDocketController::class, 'index'])->name('project.engineer.docket.index');
    Route::get('docket/add', [ProjectEngineerManagerDocketController::class, 'create'])->name('docket.project.engineer.create');
    Route::post('docket/store', [ProjectEngineerManagerDocketController::class, 'store'])->name('docket.project.engineer.store');
    Route::get('docket/edit/{id}', [ProjectEngineerManagerDocketController::class, 'edit'])->name('docket.project.engineer.edit');
    Route::get('docket/view/{id}', [ProjectEngineerManagerDocketController::class, 'show'])->name('docket.project.engineer.view');
    Route::post('docket/update/{id}', [ProjectEngineerManagerDocketController::class, 'Update'])->name('docket.project.engineer.update');
    Route::get('docket/export/{id?}', [ProjectEngineerManagerDocketController::class, 'exportDocketExcel'])->name('docket.project.engineer.export');

     // Sub contractor list
    Route::get('subcontractor/list', [ProjectEngineerManagerSubContractorController::class, 'index'])->name('project.engineer.subcontractor.index');
    Route::get('subcontractor/add', [ProjectEngineerManagerSubContractorController::class, 'create'])->name('subcontractor.project.engineer.create');
    Route::post('subcontractor/store', [ProjectEngineerManagerSubContractorController::class, 'store'])->name('subcontractor.project.engineer.store');
    Route::get('subcontractor/edit/{id}', [ProjectEngineerManagerSubContractorController::class, 'edit'])->name('subcontractor.project.engineer.edit');
    Route::get('subcontractor/view/{id}', [ProjectEngineerManagerSubContractorController::class, 'show'])->name('subcontractor.project.engineer.view');
    Route::get('subcontractor/delete/{id}', [ProjectEngineerManagerSubContractorController::class, 'delete'])->name('subcontractor.project.engineer.delete');
    Route::post('subcontractor/update/{id}', [ProjectEngineerManagerSubContractorController::class, 'Update'])->name('subcontractor.project.engineer.update');



    // Route::get('leave/add', [ProjectEngineerManagerLeaveController::class, 'create'])->name('project.engineer.leave.user.add');
    // Route::post('leave/store', [ProjectEngineerManagerLeaveController::class, 'store'])->name('project.engineer.leave.user.store');
    // Route::get('leave/edit/{id}', [ProjectEngineerManagerLeaveController::class, 'edit'])->name('project.engineer.leave.user.edit');
    // Route::get('leave/certificate/delete/{id}', [ProjectEngineerManagerLeaveController::class, 'DestroyCertificate'])->name('project.engineer.leave.user.certificate.delete');
    // Route::post('leave/update/{id}', [ProjectEngineerManagerLeaveController::class, 'update'])->name('project.engineer.leave.user.update');
    // Route::get('leave/delete/{id}', [ProjectEngineerManagerLeaveController::class, 'delete'])->name('project.engineer.leave.delete');

    // Change password
    Route::get('change/password', [ProjectEngineerManagerUserController::class, 'ChangePasswordUser'])->name('project.engineer.change.password.index');
    Route::post('change/password', [ProjectEngineerManagerUserController::class, 'UpdatePassword'])->name('project.engineer.change.password.update');


        // Manage Supplier
    Route::get('supplier/list', [ProjectEngineerManagerSupplierController::class, 'index'])->name('project.engineer.supplier.list');
    Route::post('supplier/datatable/list', [ProjectEngineerManagerSupplierController::class, 'SupplierDataTable'])->name('project.engineer.supplier.datatable.list');
    Route::get('supplier/create', [ProjectEngineerManagerSupplierController::class, 'create'])->name('project.engineer.supplier.create');
    Route::post('supplier/store', [ProjectEngineerManagerSupplierController::class, 'store'])->name('project.engineer.supplier.store');
    Route::get('supplier/edit/{id}', [ProjectEngineerManagerSupplierController::class, 'edit'])->name('project.engineer.supplier.edit');
    Route::post('supplier/update/{id}', [ProjectEngineerManagerSupplierController::class, 'update'])->name('project.engineer.supplier.update');
    Route::get('supplier/download', [ProjectEngineerManagerSupplierController::class, 'DownloadSupplier'])->name('project.engineer.supplier.download');
    Route::post('supplier/rank/update/', [ProjectEngineerManagerSupplierController::class, 'SupplierRankUpdate'])->name('project.engineer.supplier.rank.update');

    // Manage Asset
    Route::get('asset/list', [ProjectEngineerManagerAssetController::class, 'index'])->name('project.engineer.asset.list');
    Route::post('asset/datatable/list', [ProjectEngineerManagerAssetController::class, 'AssetDataTable'])->name('project.engineer.asset.datatable.list');
    Route::get('asset/capacity', [ProjectEngineerManagerAssetController::class, 'getCapacityList'])->name('project.engineer.capacity.list');
    Route::get('asset/create', [ProjectEngineerManagerAssetController::class, 'create'])->name('project.engineer.asset.create');
    Route::post('asset/store', [ProjectEngineerManagerAssetController::class, 'store'])->name('project.engineer.asset.store');
    Route::get('asset/edit/{id}', [ProjectEngineerManagerAssetController::class, 'edit'])->name('project.engineer.asset.edit');
    Route::post('asset/update/{id}', [ProjectEngineerManagerAssetController::class, 'update'])->name('project.engineer.asset.update');
    Route::post('asset/delete/document/{id}', [ProjectEngineerManagerAssetController::class, 'DeleteDocument'])->name('project.engineer.asset.document');
    Route::get('asset/download', [ProjectEngineerManagerAssetController::class, 'DownloadAsset'])->name('project.engineer.asset.download');

    // Invoice Module
    Route::get('invoice/upload/list', [ProjectEngineerManagerInvoiceController::class, 'InvoiceUploadList'])->name('project.engineer.invoice.upload.list');
    Route::get('invoice/entering/process/edit/{id}', [ProjectEngineerManagerInvoiceController::class, 'EditEnteringProcess'])->name('project.engineer.invoice.edit.entering.process');
    Route::post('submit/process/edit/{id}', [ProjectEngineerManagerInvoiceController::class, 'updateInvoice'])->name('project.engineer.invoice.update');
     // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [ProjectEngineerManagerCashFlowController::class, 'InvoiceList'])->name('project.engineer.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [ProjectEngineerManagerCashFlowController::class, 'RecipetList'])->name('project.engineer.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [ProjectEngineerManagerCashFlowController::class, 'DebitList'])->name('project.engineer.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [ProjectEngineerManagerCashFlowController::class, 'ShowSpendMoneyList'])->name('project.engineer.show.spend.money.list');

    //  My Project Register route
    Route::get('my/project/register/{id}', [ProjectEngineerManagerProjectController::class, 'MyProjectRegister'])->name('project.engineer.my.project.register');
    Route::get('project/register/list', [ProjectEngineerManagerProjectController::class, 'MyProjectRegisterList'])->name('project.engineer.my.project.register.list');
    Route::post('project/register/datatable/list', [ProjectEngineerManagerProjectController::class, 'MyProjectRegisterDatatableList'])->name('project.engineer.my.project.register.datatable.list');

    Route::get('project/list', [ProjectEngineerManagerProjectController::class, 'index'])->name('project.engineer.project.index');
    Route::post('project/datatable/list', [ProjectEngineerManagerProjectController::class, 'ProjectDatatable'])->name('project.engineer.project.datatable');
    Route::match(['get','post'],'project/add', [ProjectEngineerManagerProjectController::class, 'create'])->name('project.engineer.project.create');
    Route::get('project/edit/{id}', [ProjectEngineerManagerProjectController::class, 'edit'])->name('project.engineer.project.edit');
    Route::match(['get','post'],'project/store', [ProjectEngineerManagerProjectController::class, 'store'])->name('project.engineer.project.store');
    Route::get('project/get/client', [ProjectEngineerManagerProjectController::class, 'getClient'])->name('project.engineer.project.get.client');
    Route::post('project/client/create', [ProjectEngineerManagerProjectController::class, 'insertClient'])->name('project.engineer.project.client.store');
    Route::get('project/get/bankguarantee/amount', [ProjectEngineerManagerProjectController::class, 'getBankGuaranteeAmount'])->name('project.engineer.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [ProjectEngineerManagerProjectController::class, 'getCashRetentionsAmount'])->name('project.engineer.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [ProjectEngineerManagerProjectController::class, 'delete'])->name('project.engineer.project.delete');
    Route::post('project/number/generate', [ProjectEngineerManagerProjectController::class, 'getProjectNumberGenerate'])->name('project.engineer.project.number.generate');
    Route::post('project/status/update/', [ProjectEngineerManagerProjectController::class, 'ProjectStatusUpdate'])->name('project.engineer.project.status.update');

    // Project material route
    Route::post('project/material/list', [ProjectEngineerManagerProjectController::class, 'ProjectMaterialList'])->name('project.engineer.project.material.list');
    Route::post('project/material/store', [ProjectEngineerManagerProjectController::class, 'SaveMaterials'])->name('project.engineer.project.material.store');
    Route::get('project/material/edit/{id}', [ProjectEngineerManagerProjectController::class, 'EditMaterials'])->name('project.engineer.project.material.edit');
    Route::post('project/material/update/{id}', [ProjectEngineerManagerProjectController::class, 'UpdateMaterials'])->name('project.engineer.project.material.update');
    Route::get('project/material/delete/{id}', [ProjectEngineerManagerProjectController::class, 'DeleteMaterials'])->name('project.engineer.project.material.delete');
    Route::get('project/material/addtodairy', [ProjectEngineerManagerProjectController::class, 'UpdateAddToDairy'])->name('project.engineer.project.material.addtodairy');

    // Project plant route
    Route::post('project/plantId/autocomplete', [ProjectEngineerManagerProjectController::class, 'ProjectAutocomplete'])->name('project.engineer.project.plant.id.autocomplete');
    Route::post('project/plant/list', [ProjectEngineerManagerProjectController::class, 'ProjectPlantList'])->name('project.engineer.project.plant.list');
    Route::post('project/plant/store', [ProjectEngineerManagerProjectController::class, 'SavePlant'])->name('project.engineer.project.plant.store');
    Route::get('project/plant/edit/{id}', [ProjectEngineerManagerProjectController::class, 'EditPlant'])->name('project.engineer.project.plant.edit');
    Route::post('project/plant/update/{id}', [ProjectEngineerManagerProjectController::class, 'UpdatePlant'])->name('project.engineer.project.plant.update');
    Route::get('project/plant/delete/{id}', [ProjectEngineerManagerProjectController::class, 'DeletePlant'])->name('project.engineer.project.plant.delete');
    Route::get('project/plant/addtodairy', [ProjectEngineerManagerProjectController::class, 'UpdatePlantAddToDairy'])->name('project.engineer.project.plant.addtodairy');

    // Project labour route
    Route::match(['get','post'],'project/labour/list', [ProjectEngineerManagerProjectController::class, 'ProjectLabourList'])->name('project.engineer.project.labour.list');
    Route::POST('project/labour/autocomplete', [ProjectEngineerManagerProjectController::class, 'AutocompleteLabour'])->name('project.engineer.project.labour.autocomplete');
    Route::post('project/labour/store', [ProjectEngineerManagerProjectController::class, 'Savelabour'])->name('project.engineer.project.labour.store');
    Route::match(['get','post'],'project/labour/edit/{id}', [ProjectEngineerManagerProjectController::class, 'EditLabour'])->name('project.engineer.project.labour.edit');
    Route::post('project/labour/update/{id}', [ProjectEngineerManagerProjectController::class, 'UpdateLabour'])->name('project.engineer.project.labour.update');
    Route::get('project/labour/delete/{id}', [ProjectEngineerManagerProjectController::class, 'DeleteLabour'])->name('project.engineer.project.labour.delete');
    Route::get('project/labour/addtodairy', [ProjectEngineerManagerProjectController::class, 'UpdateLabourAddToDairy'])->name('project.engineer.project.labour.addtodairy');


    Route::get('project/job/cost/control/{project_id}', [ProjectEngineerManagerProjectController::class, 'getJobCostControl'])->name('project.engineer.job.cost.control');
     // Invoice summary
     Route::get('project/invoice/summary/list/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('project.engineer.project.invoice.summary');
     Route::get('project/invoice/create/summary/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('project.engineer.project.create.invoice.summary');
     Route::post('project/invoice/summary/store/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('project.engineer.project.store.invoice.summary');
     Route::post('project/invoice/summary/datatable/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('project.engineer.project.invoice.summary.datatable');
     Route::get('project/invoice/edit/summary/{project_id}/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('project.engineer.project.edit.invoice.summary');
     Route::post('project/invoice/summary/update/{project_id}/{id}', [ProjectEngineerManagerProjectClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('project.engineer.project.update.invoice.summary');

     // Claim progress summary
     Route::get('project/claim/progress/summary/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'getClaimSummary'])->name('project.engineer.project.claim.summary');
     Route::get('project/download/claim/summary/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'DownloadClaimSummary'])->name('project.engineer.project.download.claim.summary');
     Route::get('project/create/claim/payment/summary/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('project.engineer.project.create.claim.summary');
     Route::post('project/store/claim/payment/summary/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('project.engineer.project.store.claim.summary');
     Route::get('project/claim/payment/summary/list/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('project.engineer.project.claim.payment.summary.list');
     Route::post('project/claim/payment/summary/datatable/{id}', [ProjectEngineerManagerClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('project.engineer.project.claim.payment.summary.datatable');

     // Claim progress schedule
     Route::get('project/create/claim/progress/schedule/{id}', [ProjectEngineerManagerClaimProgressScheduleController::class, 'CreateClaim'])->name('project.engineer.project.create.claim.progress.schedule');
     Route::post('project/claim/progress/schedule/store/{id}', [ProjectEngineerManagerClaimProgressScheduleController::class, 'StoreClaim'])->name('project.engineer.project.store.claim.progress.schedule');

     // Variations Register
     Route::get('project/variations/{id}', [ProjectEngineerManagerVariationController::class, 'getVariationList'])->name('project.engineer.project.variation.list');
     Route::post('project/variations/datatable/{id}', [ProjectEngineerManagerVariationController::class, 'getVariationDatatableList'])->name('project.engineer.project.variation.datatable.list');
     Route::get('project/variation/add/{id}', [ProjectEngineerManagerVariationController::class, 'CreateVariation'])->name('project.engineer.project.variation.create');
     Route::post('project/variation/save/{id}', [ProjectEngineerManagerVariationController::class, 'SaveVariation'])->name('project.engineer.project.variation.save');
     Route::get('project/variation/edit/{id}/{project_id}', [ProjectEngineerManagerVariationController::class, 'EditVariation'])->name('project.engineer.project.variation.edit');
     Route::get('project/download/variation/{id}', [ProjectEngineerManagerVariationController::class, 'DownloadVariation'])->name('project.engineer.project.download.variation');
     Route::post('project/variation/status/update/', [ProjectEngineerManagerVariationController::class, 'VariationStatusUpdate'])->name('project.engineer.project.variation.status.update');

     // ETO Register
     Route::get('project/eot/{id}', [ProjectEngineerManagerEOTController::class, 'getEotList'])->name('project.engineer.project.eot.list');
     Route::post('project/eot/datatable/{id}', [ProjectEngineerManagerEOTController::class, 'getEotDatatableList'])->name('project.engineer.project.eot.datatable.list');
     Route::get('project/eot/add/{id}', [ProjectEngineerManagerEOTController::class, 'CreateEot'])->name('project.engineer.project.eot.create');
     Route::post('project/eot/save/{id}', [ProjectEngineerManagerEOTController::class, 'SaveEot'])->name('project.engineer.project.eot.save');
     Route::get('project/eot/edit/{id}/{project_id}', [ProjectEngineerManagerEOTController::class, 'EditEot'])->name('project.engineer.project.eot.edit');
     Route::get('project/download/eot/{id}', [ProjectEngineerManagerEOTController::class, 'DownloadEot'])->name('project.engineer.project.download.eot');

     // Plant Register

     Route::get('project/plant/{id}', [ProjectEngineerManagerPlantController::class, 'getPlantList'])->name('project.engineer.project.plants.list');
     Route::post('project/plant/datatable/{id}', [ProjectEngineerManagerPlantController::class, 'getPlantDatatableList'])->name('project.engineer.project.plants.datatable.list');
     Route::get('project/plant/add/{id}', [ProjectEngineerManagerPlantController::class, 'CreatePlant'])->name('project.engineer.project.plants.create');
     Route::post('project/plant/store/{id}', [ProjectEngineerManagerPlantController::class, 'StorePlant'])->name('project.engineer.project.plants.store');
     Route::get('project/plant/edit/{id}/{project_id}', [ProjectEngineerManagerPlantController::class, 'EditPlant'])->name('project.engineer.project.edit.plants');
     Route::post('project/plant/delete/attachment/{id}', [ProjectEngineerManagerPlantController::class, 'DeleteAttachment'])->name('project.engineer.project.plants.delete.attachment');
     Route::post('project/plant/edit/{id}/{project_id}', [ProjectEngineerManagerPlantController::class, 'UpdatePlant'])->name('project.engineer.project.plants.update');
     Route::get('project/download/plant/{id}', [ProjectEngineerManagerPlantController::class, 'DownloadPlant'])->name('project.engineer.project.download.plants');
     
     
     
     // Project Document routes

    // Manage Document

    Route::get('document/list/{project_id}', [ProjectEngineerManagerDocumentController::class, 'getdocument'])->name('project.engineer.document.project.list');
    Route::post('document/datatable/list/{project_id}', [ProjectEngineerManagerDocumentController::class, 'DocumentDatatableList'])->name('project.engineer.document.project.datatable.list');
    Route::get('document/add/{project_id}', [ProjectEngineerManagerDocumentController::class, 'addDocument'])->name('project.engineer.document.project.add');
    Route::post('document/store/{project_id}', [ProjectEngineerManagerDocumentController::class, 'DocumentStore'])->name('project.engineer.document.project.store');
    Route::get('document/edit/{id}/{project_id}', [ProjectEngineerManagerDocumentController::class, 'editDocument'])->name('project.engineer.document.project.edit');
    Route::get('document/delete/file/{id}', [ProjectEngineerManagerDocumentController::class, 'DeleteDocumentFile'])->name('project.engineer.document.project.file.delete');
    Route::post('document/update/{id}/{project_id}', [ProjectEngineerManagerDocumentController::class, 'DocumentUpdate'])->name('project.engineer.document.project.update');

    // Document Category
    Route::get('document-categories/list', [ProjectEngineerManagerDocumentCategoriesController::class, 'getDocumentCategory'])->name('project.engineer.documentCategories.project.list');
    Route::post('document-categories/datatable/list', [ProjectEngineerManagerDocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('project.engineer.documentCategories.project.datatable.list');
    Route::get('document-categories/add', [ProjectEngineerManagerDocumentCategoriesController::class, 'addDocumentCategory'])->name('project.engineer.documentCategories.project.add');
    Route::post('document-categories/store', [ProjectEngineerManagerDocumentCategoriesController::class, 'documentCategoryStore'])->name('project.engineer.documentCategories.project.store');
    Route::get('document-categories/edit/{id}', [ProjectEngineerManagerDocumentCategoriesController::class, 'editDocumentCategory'])->name('project.engineer.documentCategories.project.edit');
    Route::get('document-categories/delete/{id}', [ProjectEngineerManagerDocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('project.engineer.documentCategories.project.file.delete');
    Route::post('document-categories/update/{id}', [ProjectEngineerManagerDocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('project.engineer.documentCategories.project.update');
    
    // Manage Photos

    Route::get('photo/list/{project_id}', [ProjectEngineerManagerDocumentController::class, 'getPhoto'])->name('project.engineer.photo.project.list');
    Route::post('photo/datatable/list/{project_id}', [ProjectEngineerManagerDocumentController::class, 'PhotoDatatableList'])->name('project.engineer.photo.project.datatable.list');
    Route::get('photo/add/{project_id}', [ProjectEngineerManagerDocumentController::class, 'addPhoto'])->name('project.engineer.photo.project.add');
    Route::post('photo/store/{project_id}', [ProjectEngineerManagerDocumentController::class, 'PhotoStore'])->name('project.engineer.photo.project.store');
    Route::get('photo/edit/{id}/{project_id}', [ProjectEngineerManagerDocumentController::class, 'editPhoto'])->name('project.engineer.photo.project.edit');
    Route::get('photo/delete/file/{id}/{project_id}', [ProjectEngineerManagerDocumentController::class, 'DeletePhotoFile'])->name('project.engineer.photo.project.file.delete');
    Route::post('photo/update/{id}/{project_id}', [ProjectEngineerManagerDocumentController::class, 'PhotoUpdate'])->name('project.engineer.photo.project.update');
    
    
    
    Route::get('asset/capacity', [ProjectEngineerManagerAssetController::class, 'getCapacityList'])->name('project.engineer.plant.capacity.list');


     


     //Report Routes
        //Projects
        Route::get('report/project/dashboard',[ProjectEngineerManagerProjectReportController::class,'index'])->name('project.engineer.project.report.dashboard');
        Route::get('report/project/claim-project-register',[ProjectEngineerManagerProjectReportController::class,'claimProjectRegister'])->name('project.engineer.project.claim.register.report');
        Route::get('report/project/invoice-summary',[ProjectEngineerManagerProjectReportController::class,'invoiceSummary'])->name('project.engineer.project.invoice.summary.report');
        Route::get('report/project/variation-register',[ProjectEngineerManagerProjectReportController::class,'variationRegister'])->name('project.engineer.project.variation.register.report');
        Route::get('report/project/eot-register',[ProjectEngineerManagerProjectReportController::class,'eotRegister'])->name('project.engineer.project.eot.register.report');
        Route::get('report/project/plant-register',[ProjectEngineerManagerProjectReportController::class,'plantRegister'])->name('project.engineer.project.plant.register.report');
        Route::get('report/project/field-doc-register',[ProjectEngineerManagerProjectReportController::class,'fieldDocRegister'])->name('project.engineer.project.field.doc.register.report');
        Route::get('report/project/labour-register',[ProjectEngineerManagerProjectReportController::class,'labourRegister'])->name('project.engineer.project.labour.register.report');
        Route::get('report/project/claim-progress-schedule/{id}',[ProjectEngineerManagerProjectReportController::class,'claimProgressSchedule'])->name('project.engineer.project.claim.progress.schedule.report');
        Route::get('report/project/job-cost-control/{id}',[ProjectEngineerManagerProjectReportController::class,'jobCostControl'])->name('project.engineer.project.job.cost.control.report');
        Route::get('report/project/forecasting',[ProjectEngineerManagerProjectReportController::class,'forecastingReport'])->name('project.engineer.project.forecasting.report');

        //Cashflow
        Route::get('report/cashflow/dashboard',[ProjectEngineerManagerCashflowReportController::class,'index'])->name('project.engineer.cashflow.report.dashboard');
        Route::get('report/cashflow/reciept',[ProjectEngineerManagerCashflowReportController::class,'recieptRegister'])->name('project.engineer.cashflow.report.reciept.register');
        Route::get('report/invoice/summary',[ProjectEngineerManagerCashflowReportController::class,'invoiceSummary'])->name('project.engineer.cashflow.report.invoice.summary');
        Route::get('report/cashflow/direct/debit',[ProjectEngineerManagerCashflowReportController::class,'directDebit'])->name('project.engineer.cashflow.report.direct.debit');
        Route::get('report/cashflow/spend-money',[ProjectEngineerManagerCashflowReportController::class,'spendMoney'])->name('project.engineer.cashflow.report.spend.money');
        Route::get('report/cashflow/receive-money',[ProjectEngineerManagerCashflowReportController::class,'receiveMoney'])->name('project.engineer.cashflow.report.receive.money');

        Route::get('report/supplier',[ProjectEngineerManagerSupplierReportController::class,'index'])->name('project.engineer.supplier.report.index');
        Route::post('supplier/report/datatable/list', [ProjectEngineerManagerSupplierReportController::class, 'SupplierReportDataTable'])->name('project.engineer.report.supplier.datatable.list');


        //Hr Report
        Route::get('report/hr/dashboard',[ProjectEngineerManagerHrReportController::class,'index'])->name('project.engineer.hr.report.dashboard');

        Route::get('report/employee-register',[ProjectEngineerManagerHrReportController::class,'employeeRegister'])->name('project.engineer.hr.report.employee.register');

        Route::get('report/office-assignment-register',[ProjectEngineerManagerHrReportController::class,'officeAssets'])->name('project.engineer.hr.report.office.assets');

        Route::get('report/leave-register',[ProjectEngineerManagerHrReportController::class,'leaveRegister'])->name('project.engineer.hr.report.leave.register');

        Route::get('report/document-register',[ProjectEngineerManagerHrReportController::class,'documentRegister'])->name('project.engineer.hr.report.document.register');

        Route::get('report/timesheet-register',[ProjectEngineerManagerHrReportController::class,'timesheetRegister'])->name('project.engineer.hr.report.timesheet.register');



        Route::get('client/list', [ProjectEngineerManagerClientController::class, 'index'])->name('project.engineer.client.index');
        Route::get('client/add', [ProjectEngineerManagerClientController::class, 'create'])->name('project.engineer.client.create');
        Route::post('client/store', [ProjectEngineerManagerClientController::class, 'store'])->name('project.engineer.client.store');
        Route::get('client/edit/{id}', [ProjectEngineerManagerClientController::class, 'edit'])->name('project.engineer.client.edit');
        Route::post('client/update/{id}', [ProjectEngineerManagerClientController::class, 'update'])->name('project.engineer.client.update');
        Route::post('client/status/update/{id}', [ProjectEngineerManagerClientController::class, 'StatusUpdate'])->name('project.engineer.client.status.update');
        Route::get('client/view/{id}', [ProjectEngineerManagerClientController::class, 'show'])->name('project.engineer.client.view');
        Route::get('client/delete/{id}', [ProjectEngineerManagerClientController::class, 'delete'])->name('project.engineer.client.delete');

        Route::get('field-form/list', [ProjectEngineerManagerFieldFormController::class, 'getdocument'])->name('project.engineer.field.form.user.list');
        Route::post('field-form/datatable/list', [ProjectEngineerManagerFieldFormController::class, 'DocumentDatatableList'])->name('project.engineer.field.form.datatable.list');
        Route::get('field-form/add', [ProjectEngineerManagerFieldFormController::class, 'addDocument'])->name('project.engineer.field.form.user.add');
        Route::post('field-form/store', [ProjectEngineerManagerFieldFormController::class, 'DocumentStore'])->name('project.engineer.field.form.user.store');
        Route::get('field-form/edit/{id}', [ProjectEngineerManagerFieldFormController::class, 'editDocument'])->name('project.engineer.field.form.user.edit');

        Route::get('field-form/export/{id?}', [ProjectEngineerManagerFieldFormController::class, 'exportFieldFormExcel'])->name('project.engineer.field.form.export');

        Route::match(['get','post'],'field-form/delete/file/{id}', [ProjectEngineerManagerFieldFormController::class, 'DestroyCertificate'])->name('project.engineer.field.form.user.file.delete');

        Route::post('field-form/update/{id}', [ProjectEngineerManagerFieldFormController::class, 'DocumentUpdate'])->name('project.engineer.field.form.user.update');


    });
