<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\UserController as ManagerUserController;
use App\Http\Controllers\Manager\LeaveController as ManagerLeaveController;
use App\Http\Controllers\Manager\FieldFormController as ManagerFieldFormController;
use App\Http\Controllers\Manager\TimesheetController as ManagerTimesheetController;
use App\Http\Controllers\Manager\ReceiptController as ManagerReceiptController;
use App\Http\Controllers\Manager\DiaryController as ManagerDiaryController;
use App\Http\Controllers\Manager\DocketController as ManagerDocketController;
use App\Http\Controllers\Manager\SubContractorController as ManagerSubContractorController;
use App\Http\Controllers\Manager\UserPaymentFrequencyController as ManagerUserPaymentFrequencyController;
use App\Http\Controllers\Manager\SupplierController as ManagerSupplierController;
use App\Http\Controllers\Manager\AssetController as ManagerAssetController;
use App\Http\Controllers\Manager\CashFlowController as ManagerCashFlowController;
use App\Http\Controllers\Manager\ProjectController as ManagerProjectController;
use App\Http\Controllers\Manager\ClaimSummaryController as ManagerClaimSummaryController;
use App\Http\Controllers\Manager\ClaimProgressScheduleController as ManagerClaimProgressScheduleController;
use App\Http\Controllers\Manager\ProjectClaimsInvoiceSummariesController as ManagerProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\Manager\VariationController as ManagerVariationController;
use App\Http\Controllers\Manager\EOTController as ManagerEOTController;
use App\Http\Controllers\Manager\PlantController as ManagerPlantController;

use App\Http\Controllers\Manager\InvoiceController as ManagerInvoiceController;
//report controller
use App\Http\Controllers\Manager\ProjectReportController as ManagerProjectReportController;
use App\Http\Controllers\Manager\CashflowReportController as ManagerCashflowReportController;
use App\Http\Controllers\Manager\SupplierReportController as ManagerSupplierReportController;
use App\Http\Controllers\Manager\HrReportController as ManagerHrReportController;
use App\Http\Controllers\Manager\ClientController as ManagerClientController;

use App\Http\Controllers\Manager\DocumentController as ManagerDocumentController;
use App\Http\Controllers\Manager\DocumentCategoriesController as ManagerDocumentCategoriesController;
use App\Http\Controllers\Manager\PaymentRuleController as ManagerPaymentRuleController;


Route::group(['prefix' => 'manager','middleware' => ['auth','role:Project Manager|project manager|General Manager|general manager|Construction Manager|construction manager|Project Engineer|project engineer']], function() {

    Route::get('dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
    Route::get('projects_dashboard', [ManagerDashboardController::class, 'project_dashboard'])->name('manager.project.dashboard');

    Route::get('logout', [ManagerDashboardController::class, 'logout'])->name('manager.logout');
    //Route::get('profile/dashboard', [ManagerUserController::class, 'index'])->name('manager.profile.dashboard.index');

     //Manage My Detail
     Route::get('my-detail/{id}', [ManagerUserController::class, 'EditMyDetail'])->name('manager.edit.my.detail');
     Route::post('my-detail/{id}', [ManagerUserController::class, 'UpdateMyDetail'])->name('manager.update.my.detail');
     Route::get('my-contract/{id}', [ManagerUserController::class, 'EditMyContract'])->name('manager.edit.my.contract');
     Route::post('my-contract/{id}', [ManagerUserController::class, 'UpdateMyContract'])->name('manager.update.my.contract');

    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [ManagerUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('manager.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [ManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('manager.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [ManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('manager.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [ManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('manager.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [ManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('manager.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [ManagerTimesheetController::class, 'getUserTimeSheetList'])->name('manager.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [ManagerTimesheetController::class, 'UserTimeSheetCreate'])->name('manager.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [ManagerTimesheetController::class, 'UserTimeSheetEdit'])->name('manager.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [ManagerTimesheetController::class, 'UserTimeSheetUpdate'])->name('manager.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [ManagerTimesheetController::class, 'UserTimeSheetDelete'])->name('manager.user.timesheet.required.delete');
    Route::get('/admin/timesheets/export/{id?}', [ManagerTimesheetController::class, 'exportExcel'])->name('manager.timesheets.export');

     /** User Certificates or Qualifications Management */

     Route::get('my-certificates/{id}', [ManagerUserController::class, 'EditMyCertificates'])->name('manager.edit.my.certificates');

      Route::post('user/add-certificates', [ManagerUserController::class, 'InsertCertificate'])->name('manager.user.add.certificate');
      Route::post('user/edit-certificate/{id}', [ManagerUserController::class, 'EditCertificate'])->name('manager.user.edit.certificate');
      Route::post('user/update-certificate/{id}', [ManagerUserController::class, 'UpdateCertificate'])->name('manager.user.update.certificate');
      Route::post('user/view-attachment', [ManagerUserController::class, 'ViewAttachment'])->name('manager.user.view.attachment');
      Route::post('user/store-attachment', [ManagerUserController::class, 'UploadAttachment'])->name('manager.user.store.attachment');
      Route::post('user/certificate/delete/{id}', [ManagerUserController::class, 'DestroyCertificate'])->name('manager.user.certificate.delete');

      Route::post('user/add-profile-certificates/{id}', [ManagerUserController::class, 'InsertProfileCertificate'])->name('manager.user.add.profile.certificate');

    // new getUserCertificateTitleList
      Route::post('user/certificate/title/list', [ManagerUserController::class, 'getUserCertificateTitleList'])->name('manager.user.configuration.title.certificate.list');
      Route::post('user/certificate/title/create', [ManagerUserController::class, 'UserCertificateTitleCreate'])->name('manager.user.title.certificate.create');
      Route::get('user/certificate/title/{id}', [ManagerUserController::class, 'UserCertificateTitleEdit'])->name('manager.user.title.certificate.edit');
      Route::post('user/certificate/title/{id}', [ManagerUserController::class, 'UserCertificateTitleUpdate'])->name('manager.user.title.certificate.update');
      Route::get('user/certificate/delete/title/{id}', [ManagerUserController::class, 'UserCertificateTitleDelete'])->name('manager.user.title.certificate.delete');

    Route::post('user/employment/type/list', [ManagerUserController::class, 'getUserEmploymentTypeList'])->name('manager.user.employment.type.list');
    Route::post('user/employment/type/create', [ManagerUserController::class, 'UserEmploymentTypeCreate'])->name('manager.user.employment.type.create');
    Route::get('user/employment/type/{id}', [ManagerUserController::class, 'UserEmploymentTypeEdit'])->name('manager.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [ManagerUserController::class, 'UserEmploymentTypeUpdate'])->name('manager.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [ManagerUserController::class, 'UserEmploymentTypeDelete'])->name('manager.user.employment.type.delete');

    Route::get('user/list', [ManagerUserController::class, 'index'])->name('manager.user.index');
    Route::get('user/add', [ManagerUserController::class, 'create'])->name('manager.user.create');
    Route::post('user/store', [ManagerUserController::class, 'store'])->name('manager.user.store');
    Route::get('user/edit/{id}', [ManagerUserController::class, 'edit'])->name('manager.user.edit');
    Route::post('user/update/{id}', [ManagerUserController::class, 'update'])->name('manager.user.update');
    Route::get('user/delete/{id}', [ManagerUserController::class, 'destroy'])->name('manager.user.delete');
    //Manage Leave route

    // Route::get('leave/list', [ManagerLeaveController::class, 'index'])->name('manager.leave.list.index');
    // Route::get('leave/action/{id}', [ManagerLeaveController::class, 'AddleaveAction'])->name('manager.leave.user.action');
    // Route::get('leave/view/{id}', [ManagerLeaveController::class, 'show'])->name('manager.leave.user.show');
    // Route::post('leave/action/{id}', [ManagerLeaveController::class, 'InsertleaveAction'])->name('manager.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [ManagerLeaveController::class, 'LeaveCertificates'])->name('manager.leave.user.certificates');

    // Route::get('leave/list', [ManagerLeaveController::class, 'index'])->name('manager.leave.list.index');
    Route::get('leave/action/{id}', [ManagerLeaveController::class, 'AddleaveAction'])->name('manager.leave.user.action');
    // Route::get('leave/view/{id}', [ManagerLeaveController::class, 'show'])->name('manager.leave.user.show');
    Route::post('leave/action/{id}', [ManagerLeaveController::class, 'InsertleaveAction'])->name('manager.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [ManagerLeaveController::class, 'LeaveCertificates'])->name('manager.leave.user.certificates');

    Route::get('leave/list', [ManagerLeaveController::class, 'index'])->name('manager.leave.list.index');

    Route::get('leave/add', [ManagerLeaveController::class, 'create'])->name('manager.leave.user.add');

    Route::post('leave/store', [ManagerLeaveController::class, 'store'])->name('manager.leave.user.store');

    Route::get('leave/edit/{id}', [ManagerLeaveController::class, 'edit'])->name('manager.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [ManagerLeaveController::class, 'DestroyCertificate'])->name('manager.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [ManagerLeaveController::class, 'update'])->name('manager.leave.user.update');

    Route::get('leave/view/{id}', [ManagerLeaveController::class, 'show'])->name('manager.leave.user.show');

    Route::get('leave/delete/{id}', [ManagerLeaveController::class, 'delete'])->name('manager.leave.delete');

    Route::post('leave/certificates/{id}', [ManagerLeaveController::class, 'LeaveCertificates'])->name('manager.leave.user.certificates');

    Route::get('leave/export/{id?}', [ManagerLeaveController::class, 'exportExcel'])->name('manager.leave.user.export');

    // Manage timesheet route

    //Timesheet management routes
    Route::get('timesheet/list', [ManagerTimesheetController::class, 'index'])->name('manager.timesheet.list.index');
    Route::get('timesheet/add', [ManagerTimesheetController::class, 'create'])->name('manager.timesheet.user.add');
    Route::post('timesheet/store', [ManagerTimesheetController::class, 'store'])->name('manager.timesheet.user.store');
    Route::post('timesheet/datatable/list', [ManagerTimesheetController::class, 'getTimesheetDataTable'])->name('manager.timesheet.datatable.list');
    Route::get('timesheet/action/{id}', [ManagerTimesheetController::class, 'AddTimeSheetAction'])->name('manager.timesheet.user.action');
    Route::post('timesheet/action/{id}', [ManagerTimesheetController::class, 'InsertTimesheetAction'])->name('manager.timesheet.user.insert.action');

    Route::get('timesheet/edit/{id}', [ManagerTimesheetController::class, 'edit'])->name('manager.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [ManagerTimesheetController::class, 'update'])->name('manager.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [ManagerTimesheetController::class, 'delete'])->name('manager.timesheet.user.delete');

    Route::get('timesheet/show/{id}', [ManagerTimesheetController::class, 'ShowTimeSheet'])->name('manager.timesheet.user.show');
    Route::get('timesheet/office/list', [ManagerTimesheetController::class, 'OfficeTimesheet'])->name('manager.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [ManagerTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('manager.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [ManagerTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('manager.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [ManagerTimesheetController::class, 'getOfficeTimeSheetAction'])->name('manager.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [ManagerTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('manager.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [ManagerTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('manager.timesheet.office.week.commencing');

    Route::post('timesheet/office/weekend/datatable/list/{id}', [ManagerTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('manager.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [ManagerTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('manager.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [ManagerTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('manager.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [ManagerTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('manager.timesheet.office.update.data');

    /** Receipt management routes */
    // Route::get('receipt/list', [ManagerReceiptController::class, 'index'])->name('manager.receipt.user.list');
    // Route::post('receipt/datatable/list', [ManagerReceiptController::class, 'ReceiptDatatableList'])->name('manager.receipt.datatable.list');
    // Route::get('receipt/action/{id}', [ManagerReceiptController::class, 'action'])->name('manager.receipt.user.action');
    // Route::post('receipt/save/{id}', [ManagerReceiptController::class, 'ActionSave'])->name('manager.receipt.user.save');
    // Route::get('receipt/show/{id}', [ManagerReceiptController::class, 'show'])->name('manager.receipt.user.show');

    Route::get('receipt/list', [ManagerReceiptController::class, 'index'])->name('manager.receipt.user.list');
    Route::post('receipt/datatable/list', [ManagerReceiptController::class, 'ReceiptDatatableList'])->name('manager.receipt.datatable.list');
    Route::get('receipt/add', [ManagerReceiptController::class, 'create'])->name('manager.receipt.user.add');
    Route::post('receipt/save', [ManagerReceiptController::class, 'store'])->name('manager.receipt.user.save');
    Route::get('receipt/show/{id}', [ManagerReceiptController::class, 'show'])->name('manager.receipt.user.show');
    Route::get('receipt/action/{id}', [ManagerReceiptController::class, 'action'])->name('manager.receipt.user.action');
    Route::post('receipt/save/{id}', [ManagerReceiptController::class, 'ActionSave'])->name('manager.receipt.user.ActionSave');

    Route::get('/get-receipt-type-cards/{id}', [ManagerReceiptController::class, 'getReceiptTypeCards'])->name('manager.receipt.user.getReceiptTypeCards');

    Route::get('receipt/export/{id?}', [ManagerReceiptController::class, 'exportExcel'])->name('manager.receipt.user.export');

    /** Daily Diary Entry Management routes */
    Route::get('diary/list', [ManagerDiaryController::class, 'index'])->name('manager.diary.list');
    Route::post('diary/datatable/', [ManagerDiaryController::class, 'DiaryDatatable'])->name('manager.diary.datatable');

    Route::get('diary/add', [ManagerDiaryController::class, 'add'])->name('manager.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'create'])->name('manager.diary.create');
    Route::post('diary/submitted/user', [ManagerDiaryController::class, 'getSubmittedUser'])->name('manager.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [ManagerDiaryController::class, 'labourCreate'])->name('manager.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [ManagerDiaryController::class, 'labourStore'])->name('manager.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'PlantCreate'])->name('manager.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'PlantStore'])->name('manager.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'MaterialCreate'])->name('manager.diary.material.create');
    Route::post('diary/material/store/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MaterialStore'])->name('manager.diary.material.store');

    Route::post('diary/material/get-product-by-category', [ManagerDiaryController::class, 'getProductsByCategory'])->name('get-manager-products-withCategory');

    Route::get('diary/labour/list/{type}/{identifier}', [ManagerDiaryController::class, 'LabourList'])->name('manager.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [ManagerDiaryController::class, 'LabourDataTableList'])->name('manager.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [ManagerDiaryController::class, 'labourEdit'])->name('manager.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [ManagerDiaryController::class, 'labourShow'])->name('manager.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [ManagerDiaryController::class, 'labourUpdate'])->name('manager.diary.labour.update');


    Route::get('diary/plant/list/{identifier}', [ManagerDiaryController::class, 'PlantList'])->name('manager.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [ManagerDiaryController::class, 'PlantDataTableList'])->name('manager.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'plantEdit'])->name('manager.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'plantShow'])->name('manager.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'plantUpdate'])->name('manager.diary.plant.update');

    Route::get('diary/material/list/{identifier}', [ManagerDiaryController::class, 'MaterialList'])->name('manager.diary.material.list');
    Route::post('diary/material/list/{identifier}', [ManagerDiaryController::class, 'MaterialDataTableList'])->name('manager.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MaterialEdit'])->name('manager.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MaterialShow'])->name('manager.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MaterialUpdate'])->name('manager.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'DiarySave'])->name('manager.diary.save');
    Route::post('diary/action/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'DiaryAction'])->name('manager.diary.action');


    Route::get('diary/subcontractor/list/{identifier}', [ManagerDiaryController::class, 'SubcontractorList'])->name('manager.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'subcontractorCreate'])->name('manager.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'SubcontractorStore'])->name('manager.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [ManagerDiaryController::class, 'SubcontractorDataTableList'])->name('manager.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'subcontractorShow'])->name('manager.diary.subcontractor.show');
    
    Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'subcontractorEdit'])->name('manager.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'SubcontractorUpdate'])->name('manager.diary.subcontractor.update');

    Route::get('diary/form/list', [ManagerDiaryController::class, 'FormList'])->name('manager.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'formCreate'])->name('manager.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'formStore'])->name('manager.diary.form.store');
     Route::get('diary/form/show/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'formShow'])->name('manager.diary.form.show');

    // Route::get('diary/minor/plant/list', [ManagerDiaryController::class, 'minorPlantList'])->name('manager.diary.minor.plant.list');
    // Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'minorPlantCreate'])->name('manager.diary.minor.plant.create');
    // Route::post('diary/minor/plant/store/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'minorPlantStore'])->name('manager.diary.minor.plant.store');


    // Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [DiaryController::class, 'MinorPlantEdit'])->name('manager.diary.minor.plant.edit');
    // Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [DiaryController::class, 'MinorPlantShow'])->name('manager.diary.minor.plant.show');
    // Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [DiaryController::class, 'MinorPlantUpdate'])->name('manager.diary.minor.plant.update');

    
    Route::get('diary/minor/plant/list', [ManagerDiaryController::class, 'MinorPlantList'])->name('manager.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'minorPlantCreate'])->name('manager.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'minorPlantStore'])->name('manager.diary.minor.plant.store');

    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MinorPlantEdit'])->name('manager.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [ManagerDiaryController::class, 'MinorPlantShow'])->name('manager.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [ManagerDiaryController::class, 'MinorPlantUpdate'])->name('manager.diary.minor.plant.update');

    Route::post('diary/status/update/', [ManagerDiaryController::class, 'DiaryStatusUpdate'])->name('manager.diary.status.update');
     //  Dockets list
    Route::get('docket/list', [ManagerDocketController::class, 'index'])->name('manager.docket.index');
    Route::get('docket/add', [ManagerDocketController::class, 'create'])->name('docket.manager.create');
    Route::post('docket/store', [ManagerDocketController::class, 'store'])->name('docket.manager.store');
    Route::get('docket/edit/{id}', [ManagerDocketController::class, 'edit'])->name('docket.manager.edit');
    Route::get('docket/view/{id}', [ManagerDocketController::class, 'show'])->name('docket.manager.view');
    Route::post('docket/update/{id}', [ManagerDocketController::class, 'Update'])->name('docket.manager.update');
    Route::get('docket/export/{id?}', [ManagerDocketController::class, 'DownloadDocketList'])->name('docket.manager.export');

    // Payment Rule
    Route::get('payment/rule/list', [ManagerPaymentRuleController::class, 'index'])->name('manager.payment.rule.list');

    Route::post('payment/rule/datatable/list', [ManagerPaymentRuleController::class, 'PaymentRuleDataTable'])->name('manager.payment.rule.datatable.list');

    Route::get('payment/rule/create', [ManagerPaymentRuleController::class, 'create'])->name('manager.payment.rule.create');

    Route::post('payment/rule/store', [ManagerPaymentRuleController::class, 'store'])->name('manager.payment.rule.store');

    Route::get('payment/rule/edit/{id}', [ManagerPaymentRuleController::class, 'edit'])->name('manager.payment.rule.edit');

    Route::post('payment/rule/update/{id}', [ManagerPaymentRuleController::class, 'update'])->name('manager.payment.rule.update');

    Route::post('payment/rule/delete/document/{id}', [ManagerPaymentRuleController::class, 'DeleteDocument'])->name('manager.payment.rule.document');

    Route::get('payment/rule/download', [ManagerPaymentRuleController::class, 'DownloadPaymentRule'])->name('manager.payment.rule.download');

    Route::get('payment/rule/view/{id}', [ManagerPaymentRuleController::class, 'view'])->name('manager.payment.rule.view');

    Route::delete('payment/rule/delete/{id}', [ManagerPaymentRuleController::class, 'destroy'])->name('manager.payment.rule.delete');

    Route::get('payment/rule/export/{id?}', [ManagerPaymentRuleController::class, 'exportExcel'])->name('manager.payment.rule.export');

     // Sub contractor list
    Route::get('subcontractor/list', [ManagerSubContractorController::class, 'index'])->name('manager.subcontractor.index');
    Route::get('subcontractor/add', [ManagerSubContractorController::class, 'create'])->name('subcontractor.manager.create');
    Route::post('subcontractor/store', [ManagerSubContractorController::class, 'store'])->name('subcontractor.manager.store');
    Route::get('subcontractor/edit/{id}', [ManagerSubContractorController::class, 'edit'])->name('subcontractor.manager.edit');
    Route::get('subcontractor/view/{id}', [ManagerSubContractorController::class, 'show'])->name('subcontractor.manager.view');
    Route::get('subcontractor/delete/{id}', [ManagerSubContractorController::class, 'delete'])->name('subcontractor.manager.delete');
    Route::post('subcontractor/update/{id}', [ManagerSubContractorController::class, 'Update'])->name('subcontractor.manager.update');



    // Route::get('leave/add', [ManagerLeaveController::class, 'create'])->name('manager.leave.user.add');
    // Route::post('leave/store', [ManagerLeaveController::class, 'store'])->name('manager.leave.user.store');
    // Route::get('leave/edit/{id}', [ManagerLeaveController::class, 'edit'])->name('manager.leave.user.edit');
    // Route::get('leave/certificate/delete/{id}', [ManagerLeaveController::class, 'DestroyCertificate'])->name('manager.leave.user.certificate.delete');
    // Route::post('leave/update/{id}', [ManagerLeaveController::class, 'update'])->name('manager.leave.user.update');
    // Route::get('leave/delete/{id}', [ManagerLeaveController::class, 'delete'])->name('manager.leave.delete');

    // Change password
    Route::get('change/password', [ManagerUserController::class, 'ChangePasswordUser'])->name('manager.change.password.index');
    Route::post('change/password', [ManagerUserController::class, 'UpdatePassword'])->name('manager.change.password.update');


        // Manage Supplier
    Route::get('supplier/list', [ManagerSupplierController::class, 'index'])->name('manager.supplier.list');
    Route::post('supplier/datatable/list', [ManagerSupplierController::class, 'SupplierDataTable'])->name('manager.supplier.datatable.list');
    Route::get('supplier/create', [ManagerSupplierController::class, 'create'])->name('manager.supplier.create');
    Route::post('supplier/store', [ManagerSupplierController::class, 'store'])->name('manager.supplier.store');
    Route::get('supplier/edit/{id}', [ManagerSupplierController::class, 'edit'])->name('manager.supplier.edit');
    Route::post('supplier/update/{id}', [ManagerSupplierController::class, 'update'])->name('manager.supplier.update');
    Route::get('supplier/download', [ManagerSupplierController::class, 'DownloadSupplier'])->name('manager.supplier.download');

    // Manage Asset
    Route::get('asset/list', [ManagerAssetController::class, 'index'])->name('manager.asset.list');
    Route::post('asset/datatable/list', [ManagerAssetController::class, 'AssetDataTable'])->name('manager.asset.datatable.list');
    Route::get('asset/capacity', [ManagerAssetController::class, 'getCapacityList'])->name('manager.capacity.list');
    Route::get('asset/create', [ManagerAssetController::class, 'create'])->name('manager.asset.create');
    Route::post('asset/store', [ManagerAssetController::class, 'store'])->name('manager.asset.store');
    Route::get('asset/edit/{id}', [ManagerAssetController::class, 'edit'])->name('manager.asset.edit');
    Route::post('asset/update/{id}', [ManagerAssetController::class, 'update'])->name('manager.asset.update');
    Route::post('asset/delete/document/{id}', [ManagerAssetController::class, 'DeleteDocument'])->name('manager.asset.document');
    Route::get('asset/download', [ManagerAssetController::class, 'DownloadAsset'])->name('manager.asset.download');

    // Invoice Module
    Route::get('invoice/upload', [ManagerInvoiceController::class, 'NewUpload'])->name('manager.invoice.new.upload');
    Route::get('invoice/upload/list', [ManagerInvoiceController::class, 'InvoiceUploadList'])->name('manager.invoice.upload.list');
    Route::post('invoice/entering/process/datatable', [ManagerInvoiceController::class, 'EnteringProcessDataTableList'])->name('manager.invoice.entering.process.datatable.list');
    Route::get('invoice/entering/process/edit/{id}', [ManagerInvoiceController::class, 'EditEnteringProcess'])->name('manager.invoice.edit.entering.process');

    Route::get('invoice/view/{id}', [ManagerInvoiceController::class, 'InvoiceView'])->name('manager.invoice.view.entering.process');

    Route::post('submit/process/edit/{id}', [ManagerInvoiceController::class, 'updateInvoice'])->name('manager.invoice.update');
    Route::post('invoice/items', [ManagerInvoiceController::class, 'getInvoiceItemById'])->name('manager.invoice.item.by.category.id');
    Route::post('invoice/store', [ManagerInvoiceController::class, 'store'])->name('manager.invoice.store.upload');

    Route::get('invoice/get-latest-invoice-value/{invoiceId}', [ManagerInvoiceController::class, 'getLatestValue'])->name('manager.invoice.getLatestValue');

    Route::get('invoice/get-files', [ManagerInvoiceController::class, 'getAvailableFiles'])->name('manager.invoice.getAvailableFiles');

    Route::get('invoice/export/{id?}', [ManagerInvoiceController::class, 'exportExcel'])->name('manager.invoice.user.export');

     // cashflow work
    Route::get('invoice/summary/list', [ManagerCashFlowController::class, 'InvoiceList'])->name('manager.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [ManagerCashFlowController::class, 'RecipetList'])->name('manager.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [ManagerCashFlowController::class, 'DebitList'])->name('manager.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [ManagerCashFlowController::class, 'ShowSpendMoneyList'])->name('manager.show.spend.money.list');

    //  My Project Register route
    Route::get('my/project/register/{id}', [ManagerProjectController::class, 'MyProjectRegister'])->name('manager.my.project.register');
    Route::get('project/register/list', [ManagerProjectController::class, 'MyProjectRegisterList'])->name('manager.my.project.register.list');
    Route::post('project/register/datatable/list', [ManagerProjectController::class, 'MyProjectRegisterDatatableList'])->name('manager.my.project.register.datatable.list');

    Route::get('project/list', [ManagerProjectController::class, 'index'])->name('manager.project.index');
    Route::post('project/datatable/list', [ManagerProjectController::class, 'ProjectDatatable'])->name('manager.project.datatable');
    Route::match(['get','post'],'project/add', [ManagerProjectController::class, 'create'])->name('manager.project.create');
    Route::get('project/edit/{id}', [ManagerProjectController::class, 'edit'])->name('manager.project.edit');
    Route::match(['get','post'],'project/store', [ManagerProjectController::class, 'store'])->name('manager.project.store');
    Route::get('project/get/client', [ManagerProjectController::class, 'getClient'])->name('manager.project.get.client');
    Route::post('project/client/create', [ManagerProjectController::class, 'insertClient'])->name('manager.project.client.store');
    Route::get('project/get/bankguarantee/amount', [ManagerProjectController::class, 'getBankGuaranteeAmount'])->name('manager.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [ManagerProjectController::class, 'getCashRetentionsAmount'])->name('manager.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [ManagerProjectController::class, 'delete'])->name('manager.project.delete');
    Route::post('project/number/generate', [ManagerProjectController::class, 'getProjectNumberGenerate'])->name('manager.project.number.generate');
    Route::post('project/status/update/', [ManagerProjectController::class, 'ProjectStatusUpdate'])->name('manager.project.status.update');

    // Project material route
    Route::post('project/material/list', [ManagerProjectController::class, 'ProjectMaterialList'])->name('manager.project.material.list');
    Route::post('project/material/store', [ManagerProjectController::class, 'SaveMaterials'])->name('manager.project.material.store');
    Route::get('project/material/edit/{id}', [ManagerProjectController::class, 'EditMaterials'])->name('manager.project.material.edit');
    Route::post('project/material/update/{id}', [ManagerProjectController::class, 'UpdateMaterials'])->name('manager.project.material.update');
    Route::get('project/material/delete/{id}', [ManagerProjectController::class, 'DeleteMaterials'])->name('manager.project.material.delete');
    Route::get('project/material/addtodairy', [ManagerProjectController::class, 'UpdateAddToDairy'])->name('manager.project.material.addtodairy');

    // Project plant route
    Route::post('project/plantId/autocomplete', [ManagerProjectController::class, 'ProjectAutocomplete'])->name('manager.project.plant.id.autocomplete');
    Route::post('project/plant/list', [ManagerProjectController::class, 'ProjectPlantList'])->name('manager.project.plant.list');
    Route::post('project/plant/store', [ManagerProjectController::class, 'SavePlant'])->name('manager.project.plant.store');
    Route::get('project/plant/edit/{id}', [ManagerProjectController::class, 'EditPlant'])->name('manager.project.plant.edit');
    Route::post('project/plant/update/{id}', [ManagerProjectController::class, 'UpdatePlant'])->name('manager.project.plant.update');
    Route::get('project/plant/delete/{id}', [ManagerProjectController::class, 'DeletePlant'])->name('manager.project.plant.delete');
    Route::get('project/plant/addtodairy', [ManagerProjectController::class, 'UpdatePlantAddToDairy'])->name('manager.project.plant.addtodairy');

    // Project labour route
    Route::match(['get','post'],'project/labour/list', [ManagerProjectController::class, 'ProjectLabourList'])->name('manager.project.labour.list');
    Route::POST('project/labour/autocomplete', [ManagerProjectController::class, 'AutocompleteLabour'])->name('manager.project.labour.autocomplete');
    Route::post('project/labour/store', [ManagerProjectController::class, 'Savelabour'])->name('manager.project.labour.store');
    Route::match(['get','post'],'project/labour/edit/{id}', [ManagerProjectController::class, 'EditLabour'])->name('manager.project.labour.edit');
    Route::post('project/labour/update/{id}', [ManagerProjectController::class, 'UpdateLabour'])->name('manager.project.labour.update');
    Route::get('project/labour/delete/{id}', [ManagerProjectController::class, 'DeleteLabour'])->name('manager.project.labour.delete');
    Route::get('project/labour/addtodairy', [ManagerProjectController::class, 'UpdateLabourAddToDairy'])->name('manager.project.labour.addtodairy');


    Route::get('project/job/cost/control/{project_id}', [ManagerProjectController::class, 'getJobCostControl'])->name('manager.job.cost.control');
     // Invoice summary
     Route::get('project/invoice/summary/list/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('manager.project.invoice.summary');
     Route::get('project/invoice/create/summary/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('manager.project.create.invoice.summary');
     Route::post('project/invoice/summary/store/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('manager.project.store.invoice.summary');
     Route::post('project/invoice/summary/datatable/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('manager.project.invoice.summary.datatable');
     Route::get('project/invoice/edit/summary/{project_id}/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('manager.project.edit.invoice.summary');
     Route::post('project/invoice/summary/update/{project_id}/{id}', [ManagerProjectClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('manager.project.update.invoice.summary');

     // Claim progress summary
     Route::get('project/claim/progress/summary/{id}', [ManagerClaimSummaryController::class, 'getClaimSummary'])->name('manager.project.claim.summary');
     Route::get('project/download/claim/summary/{id}', [ManagerClaimSummaryController::class, 'DownloadClaimSummary'])->name('manager.project.download.claim.summary');
     Route::get('project/create/claim/payment/summary/{id}', [ManagerClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('manager.project.create.claim.summary');
     Route::post('project/store/claim/payment/summary/{id}', [ManagerClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('manager.project.store.claim.summary');
     Route::get('project/claim/payment/summary/list/{id}', [ManagerClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('manager.project.claim.payment.summary.list');
     Route::post('project/claim/payment/summary/datatable/{id}', [ManagerClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('manager.project.claim.payment.summary.datatable');

     // Claim progress schedule
     Route::get('project/create/claim/progress/schedule/{id}', [ManagerClaimProgressScheduleController::class, 'CreateClaim'])->name('manager.project.create.claim.progress.schedule');
     Route::post('project/claim/progress/schedule/store/{id}', [ManagerClaimProgressScheduleController::class, 'StoreClaim'])->name('manager.project.store.claim.progress.schedule');

     // Variations Register
     Route::get('project/variations/{id}', [ManagerVariationController::class, 'getVariationList'])->name('manager.project.variation.list');
     Route::post('project/variations/datatable/{id}', [ManagerVariationController::class, 'getVariationDatatableList'])->name('manager.project.variation.datatable.list');
     Route::get('project/variation/add/{id}', [ManagerVariationController::class, 'CreateVariation'])->name('manager.project.variation.create');
     Route::post('project/variation/save/{id}', [ManagerVariationController::class, 'SaveVariation'])->name('manager.project.variation.save');
     Route::get('project/variation/edit/{id}/{project_id}', [ManagerVariationController::class, 'EditVariation'])->name('manager.project.variation.edit');
     Route::get('project/download/variation/{id}', [ManagerVariationController::class, 'DownloadVariation'])->name('manager.project.download.variation');
     Route::post('project/variation/status/update/', [ManagerVariationController::class, 'VariationStatusUpdate'])->name('manager.project.variation.status.update');

     // ETO Register
     Route::get('project/eot/{id}', [ManagerEOTController::class, 'getEotList'])->name('manager.project.eot.list');
     Route::post('project/eot/datatable/{id}', [ManagerEOTController::class, 'getEotDatatableList'])->name('manager.project.eot.datatable.list');
     Route::get('project/eot/add/{id}', [ManagerEOTController::class, 'CreateEot'])->name('manager.project.eot.create');
     Route::post('project/eot/save/{id}', [ManagerEOTController::class, 'SaveEot'])->name('manager.project.eot.save');
     Route::get('project/eot/edit/{id}/{project_id}', [ManagerEOTController::class, 'EditEot'])->name('manager.project.eot.edit');
     Route::get('project/download/eot/{id}', [ManagerEOTController::class, 'DownloadEot'])->name('manager.project.download.eot');

     // Plant Register

     Route::get('project/plant/{id}', [ManagerPlantController::class, 'getPlantList'])->name('manager.project.plants.list');
     Route::post('project/plant/datatable/{id}', [ManagerPlantController::class, 'getPlantDatatableList'])->name('manager.project.plants.datatable.list');
     Route::get('project/plant/add/{id}', [ManagerPlantController::class, 'CreatePlant'])->name('manager.project.plants.create');
     Route::post('project/plant/store/{id}', [ManagerPlantController::class, 'StorePlant'])->name('manager.project.plants.store');
     Route::get('project/plant/edit/{id}/{project_id}', [ManagerPlantController::class, 'EditPlant'])->name('manager.project.edit.plants');
     Route::post('project/plant/delete/attachment/{id}', [ManagerPlantController::class, 'DeleteAttachment'])->name('manager.project.plants.delete.attachment');
     Route::post('project/plant/edit/{id}/{project_id}', [ManagerPlantController::class, 'UpdatePlant'])->name('manager.project.plants.update');
     Route::get('project/download/plant/{id}', [ManagerPlantController::class, 'DownloadPlant'])->name('manager.project.download.plants');
     
     
     
     // Project Document routes

    // Manage Document

    Route::get('document/list/{project_id}', [ManagerDocumentController::class, 'getdocument'])->name('manager.document.project.list');
    Route::post('document/datatable/list/{project_id}', [ManagerDocumentController::class, 'DocumentDatatableList'])->name('manager.document.project.datatable.list');
    Route::get('document/add/{project_id}', [ManagerDocumentController::class, 'addDocument'])->name('manager.document.project.add');
    Route::post('document/store/{project_id}', [ManagerDocumentController::class, 'DocumentStore'])->name('manager.document.project.store');
    Route::get('document/edit/{id}/{project_id}', [ManagerDocumentController::class, 'editDocument'])->name('manager.document.project.edit');
    Route::get('document/delete/file/{id}', [ManagerDocumentController::class, 'DeleteDocumentFile'])->name('manager.document.project.file.delete');
    Route::post('document/update/{id}/{project_id}', [ManagerDocumentController::class, 'DocumentUpdate'])->name('manager.document.project.update');

    // Document Category
    Route::get('document-categories/list', [ManagerDocumentCategoriesController::class, 'getDocumentCategory'])->name('manager.documentCategories.project.list');
    Route::post('document-categories/datatable/list', [ManagerDocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('manager.documentCategories.project.datatable.list');
    Route::get('document-categories/add', [ManagerDocumentCategoriesController::class, 'addDocumentCategory'])->name('manager.documentCategories.project.add');
    Route::post('document-categories/store', [ManagerDocumentCategoriesController::class, 'documentCategoryStore'])->name('manager.documentCategories.project.store');
    Route::get('document-categories/edit/{id}', [ManagerDocumentCategoriesController::class, 'editDocumentCategory'])->name('manager.documentCategories.project.edit');
    Route::get('document-categories/delete/{id}', [ManagerDocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('manager.documentCategories.project.file.delete');
    Route::post('document-categories/update/{id}', [ManagerDocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('manager.documentCategories.project.update');
    
    // Manage Photos

    Route::get('photo/list/{project_id}', [ManagerDocumentController::class, 'getPhoto'])->name('manager.photo.project.list');
    Route::post('photo/datatable/list/{project_id}', [ManagerDocumentController::class, 'PhotoDatatableList'])->name('manager.photo.project.datatable.list');
    Route::get('photo/add/{project_id}', [ManagerDocumentController::class, 'addPhoto'])->name('manager.photo.project.add');
    Route::post('photo/store/{project_id}', [ManagerDocumentController::class, 'PhotoStore'])->name('manager.photo.project.store');
    Route::get('photo/edit/{id}/{project_id}', [ManagerDocumentController::class, 'editPhoto'])->name('manager.photo.project.edit');
    Route::get('photo/delete/file/{id}/{project_id}', [ManagerDocumentController::class, 'DeletePhotoFile'])->name('manager.photo.project.file.delete');
    Route::post('photo/update/{id}/{project_id}', [ManagerDocumentController::class, 'PhotoUpdate'])->name('manager.photo.project.update');
    
    
    
    Route::get('asset/capacity', [ManagerAssetController::class, 'getCapacityList'])->name('manager.plant.capacity.list');


     


     //Report Routes
        //Projects
        Route::get('report/project/dashboard',[ManagerProjectReportController::class,'index'])->name('manager.project.report.dashboard');
        Route::get('report/project/claim-project-register',[ManagerProjectReportController::class,'claimProjectRegister'])->name('manager.project.claim.register.report');
        Route::get('report/project/invoice-summary',[ManagerProjectReportController::class,'invoiceSummary'])->name('manager.project.invoice.summary.report');
        Route::get('report/project/variation-register',[ManagerProjectReportController::class,'variationRegister'])->name('manager.project.variation.register.report');
        Route::get('report/project/eot-register',[ManagerProjectReportController::class,'eotRegister'])->name('manager.project.eot.register.report');
        Route::get('report/project/plant-register',[ManagerProjectReportController::class,'plantRegister'])->name('manager.project.plant.register.report');
        Route::get('report/project/field-doc-register',[ManagerProjectReportController::class,'fieldDocRegister'])->name('manager.project.field.doc.register.report');
        Route::get('report/project/labour-register',[ManagerProjectReportController::class,'labourRegister'])->name('manager.project.labour.register.report');
        Route::get('report/project/claim-progress-schedule/{id}',[ManagerProjectReportController::class,'claimProgressSchedule'])->name('manager.project.claim.progress.schedule.report');
        Route::get('report/project/job-cost-control/{id}',[ManagerProjectReportController::class,'jobCostControl'])->name('manager.project.job.cost.control.report');
        Route::get('report/project/forecasting',[ManagerProjectReportController::class,'forecastingReport'])->name('manager.project.forecasting.report');

        //Cashflow
        Route::get('report/cashflow/dashboard',[ManagerCashflowReportController::class,'index'])->name('manager.cashflow.report.dashboard');
        Route::get('report/cashflow/reciept',[ManagerCashflowReportController::class,'recieptRegister'])->name('manager.cashflow.report.reciept.register');
        Route::get('report/invoice/summary',[ManagerCashflowReportController::class,'invoiceSummary'])->name('manager.cashflow.report.invoice.summary');
        Route::get('report/cashflow/direct/debit',[ManagerCashflowReportController::class,'directDebit'])->name('manager.cashflow.report.direct.debit');
        Route::get('report/cashflow/spend-money',[ManagerCashflowReportController::class,'spendMoney'])->name('manager.cashflow.report.spend.money');
        Route::get('report/cashflow/receive-money',[ManagerCashflowReportController::class,'receiveMoney'])->name('manager.cashflow.report.receive.money');

        Route::get('report/supplier',[ManagerSupplierReportController::class,'index'])->name('manager.supplier.report.index');
        Route::post('supplier/report/datatable/list', [ManagerSupplierReportController::class, 'SupplierReportDataTable'])->name('manager.report.supplier.datatable.list');


        //Hr Report
        Route::get('report/hr/dashboard',[ManagerHrReportController::class,'index'])->name('manager.hr.report.dashboard');

        Route::get('report/employee-register',[ManagerHrReportController::class,'employeeRegister'])->name('manager.hr.report.employee.register');

        Route::get('report/office-assignment-register',[ManagerHrReportController::class,'officeAssets'])->name('manager.hr.report.office.assets');

        Route::get('report/leave-register',[ManagerHrReportController::class,'leaveRegister'])->name('manager.hr.report.leave.register');

        Route::get('report/document-register',[ManagerHrReportController::class,'documentRegister'])->name('manager.hr.report.document.register');

        Route::get('report/timesheet-register',[ManagerHrReportController::class,'timesheetRegister'])->name('manager.hr.report.timesheet.register');



        Route::get('client/list', [ManagerClientController::class, 'index'])->name('manager.client.index');
        Route::get('client/add', [ManagerClientController::class, 'create'])->name('manager.client.create');
        Route::post('client/store', [ManagerClientController::class, 'store'])->name('manager.client.store');
        Route::get('client/edit/{id}', [ManagerClientController::class, 'edit'])->name('manager.client.edit');
        Route::post('client/update/{id}', [ManagerClientController::class, 'update'])->name('manager.client.update');
        Route::post('client/status/update/{id}', [ManagerClientController::class, 'StatusUpdate'])->name('manager.client.status.update');
        Route::get('client/view/{id}', [ManagerClientController::class, 'show'])->name('manager.client.view');
        Route::get('client/delete/{id}', [ManagerClientController::class, 'delete'])->name('manager.client.delete');

        Route::get('client/export/{id?}', [ManagerClientController::class, 'DownloadClientList'])->name('manager.client.export');

        Route::get('field-form/list', [ManagerFieldFormController::class, 'getdocument'])->name('manager.field.form.user.list');
        Route::post('field-form/datatable/list', [ManagerFieldFormController::class, 'DocumentDatatableList'])->name('manager.field.form.datatable.list');
        Route::get('field-form/add', [ManagerFieldFormController::class, 'addDocument'])->name('manager.field.form.user.add');
        Route::post('field-form/store', [ManagerFieldFormController::class, 'DocumentStore'])->name('manager.field.form.user.store');
        Route::get('field-form/edit/{id}', [ManagerFieldFormController::class, 'editDocument'])->name('manager.field.form.user.edit');
        Route::post('field-form/delete/file/{id}', [ManagerFieldFormController::class, 'DestroyCertificate'])->name('manager.field.form.user.file.delete');
        Route::post('field-form/update/{id}', [ManagerFieldFormController::class, 'DocumentUpdate'])->name('manager.field.form.user.update');
        Route::get('field-form/export/{id?}', [ManagerFieldFormController::class, 'exportExcel'])->name('manager.field.form.export');
    });
