<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectManager\DashboardController as ProjectManagerDashboardController;
use App\Http\Controllers\ProjectManager\UserController as ProjectManagerUserController;
use App\Http\Controllers\ProjectManager\LeaveController as ProjectManagerLeaveController;
use App\Http\Controllers\ProjectManager\FieldFormController as ProjectManagerFieldFormController;
use App\Http\Controllers\ProjectManager\TimesheetController as ProjectManagerTimesheetController;
use App\Http\Controllers\ProjectManager\ReceiptController as ProjectManagerReceiptController;
use App\Http\Controllers\ProjectManager\ExpenseClaimController as ProjectManagerExpenseClaimController;
use App\Http\Controllers\ProjectManager\DiaryController as ProjectManagerDiaryController;
use App\Http\Controllers\ProjectManager\DocketController as ProjectManagerDocketController;
use App\Http\Controllers\ProjectManager\SubContractorController as ProjectManagerSubContractorController;
use App\Http\Controllers\ProjectManager\UserPaymentFrequencyController as ProjectManagerUserPaymentFrequencyController;
use App\Http\Controllers\ProjectManager\SupplierController as ProjectManagerSupplierController;
use App\Http\Controllers\ProjectManager\AssetController as ProjectManagerAssetController;
use App\Http\Controllers\ProjectManager\CashFlowController as ProjectManagerCashFlowController;
use App\Http\Controllers\ProjectManager\ProjectController as ProjectManagerProjectController;
use App\Http\Controllers\ProjectManager\ClaimSummaryController as ProjectManagerClaimSummaryController;
use App\Http\Controllers\ProjectManager\ClaimProgressScheduleController as ProjectManagerClaimProgressScheduleController;
use App\Http\Controllers\ProjectManager\ProjectClaimsInvoiceSummariesController as ProjectManagerProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\ProjectManager\VariationController as ProjectManagerVariationController;
use App\Http\Controllers\ProjectManager\EOTController as ProjectManagerEOTController;
use App\Http\Controllers\ProjectManager\PlantController as ProjectManagerPlantController;

use App\Http\Controllers\ProjectManager\InvoiceController as ProjectManagerInvoiceController;
use App\Http\Controllers\ProjectManager\ProjectReportController as ProjectManagerProjectReportController;
use App\Http\Controllers\ProjectManager\CashflowReportController as ProjectManagerCashflowReportController;
use App\Http\Controllers\ProjectManager\SupplierReportController as ProjectManagerSupplierReportController;
use App\Http\Controllers\ProjectManager\HrReportController as ProjectManagerHrReportController;
use App\Http\Controllers\ProjectManager\ClientController as ProjectManagerClientController;

use App\Http\Controllers\ProjectManager\DocumentController as ProjectManagerDocumentController;
use App\Http\Controllers\ProjectManager\DocumentCategoriesController as ProjectManagerDocumentCategoriesController;

Route::group(['prefix' => 'project-manager','middleware' => ['auth','role:Project Manager|project manager']], function() {

    Route::get('dashboard', [ProjectManagerDashboardController::class, 'index'])->name('project.manager.dashboard');
    Route::get('projects_dashboard', [ProjectManagerDashboardController::class, 'project_dashboard'])->name('project.manager.project.dashboard');
    Route::get('logout', [ProjectManagerDashboardController::class, 'logout'])->name('project.manager.logout');

    //Manage My Detail
    Route::get('my-detail/{id}', [ProjectManagerUserController::class, 'EditMyDetail'])->name('project.manager.edit.my.detail');
    Route::post('my-detail/{id}', [ProjectManagerUserController::class, 'UpdateMyDetail'])->name('project.manager.update.my.detail');
    Route::get('my-contract/{id}', [ProjectManagerUserController::class, 'EditMyContract'])->name('project.manager.edit.my.contract');
    Route::post('my-contract/{id}', [ProjectManagerUserController::class, 'UpdateMyContract'])->name('project.manager.update.my.contract');

    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [ProjectManagerUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('project.manager.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [ProjectManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('project.manager.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [ProjectManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('project.manager.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [ProjectManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('project.manager.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [ProjectManagerUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('project.manager.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [ProjectManagerTimesheetController::class, 'getUserTimeSheetList'])->name('project.manager.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [ProjectManagerTimesheetController::class, 'UserTimeSheetCreate'])->name('project.manager.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [ProjectManagerTimesheetController::class, 'UserTimeSheetEdit'])->name('project.manager.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [ProjectManagerTimesheetController::class, 'UserTimeSheetUpdate'])->name('project.manager.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [ProjectManagerTimesheetController::class, 'UserTimeSheetDelete'])->name('project.manager.user.timesheet.required.delete');
    Route::get('/admin/timesheets/export/{id?}', [ProjectManagerTimesheetController::class, 'exportExcel'])->name('project.manager.timesheets.export');

     /** User Certificates or Qualifications Management */
    Route::get('my-certificates/{id}', [ProjectManagerUserController::class, 'EditMyCertificates'])->name('project.manager.edit.my.certificates');
    Route::post('user/add-certificates', [ProjectManagerUserController::class, 'InsertCertificate'])->name('project.manager.user.add.certificate');
    Route::post('user/edit-certificate/{id}', [ProjectManagerUserController::class, 'EditCertificate'])->name('project.manager.user.edit.certificate');
    Route::post('user/update-certificate/{id}', [ProjectManagerUserController::class, 'UpdateCertificate'])->name('project.manager.user.update.certificate');
    Route::post('user/view-attachment', [ProjectManagerUserController::class, 'ViewAttachment'])->name('project.manager.user.view.attachment');
    Route::post('user/store-attachment', [ProjectManagerUserController::class, 'UploadAttachment'])->name('project.manager.user.store.attachment');
    Route::post('user/certificate/delete/{id}', [ProjectManagerUserController::class, 'DestroyCertificate'])->name('project.manager.user.certificate.delete');
    Route::post('user/add-profile-certificates/{id}', [ProjectManagerUserController::class, 'InsertProfileCertificate'])->name('project.manager.user.add.profile.certificate');

    // new getUserCertificateTitleList
    Route::post('user/certificate/title/list', [ProjectManagerUserController::class, 'getUserCertificateTitleList'])->name('project.manager.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [ProjectManagerUserController::class, 'UserCertificateTitleCreate'])->name('project.manager.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [ProjectManagerUserController::class, 'UserCertificateTitleEdit'])->name('project.manager.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [ProjectManagerUserController::class, 'UserCertificateTitleUpdate'])->name('project.manager.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [ProjectManagerUserController::class, 'UserCertificateTitleDelete'])->name('project.manager.user.title.certificate.delete');

    Route::post('user/employment/type/list', [ProjectManagerUserController::class, 'getUserEmploymentTypeList'])->name('project.manager.user.employment.type.list');
    Route::post('user/employment/type/create', [ProjectManagerUserController::class, 'UserEmploymentTypeCreate'])->name('project.manager.user.employment.type.create');
    Route::get('user/employment/type/{id}', [ProjectManagerUserController::class, 'UserEmploymentTypeEdit'])->name('project.manager.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [ProjectManagerUserController::class, 'UserEmploymentTypeUpdate'])->name('project.manager.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [ProjectManagerUserController::class, 'UserEmploymentTypeDelete'])->name('project.manager.user.employment.type.delete');

    Route::get('user/list', [ProjectManagerUserController::class, 'index'])->name('project.manager.user.index');
    Route::get('user/add', [ProjectManagerUserController::class, 'create'])->name('project.manager.user.create');
    Route::post('user/store', [ProjectManagerUserController::class, 'store'])->name('project.manager.user.store');
    Route::get('user/edit/{id}', [ProjectManagerUserController::class, 'edit'])->name('project.manager.user.edit');
    Route::post('user/update/{id}', [ProjectManagerUserController::class, 'update'])->name('project.manager.user.update');
    Route::get('user/delete/{id}', [ProjectManagerUserController::class, 'destroy'])->name('project.manager.user.delete');

    //Manage Leave route
    Route::get('leave/action/{id}', [ProjectManagerLeaveController::class, 'AddleaveAction'])->name('project.manager.leave.user.action');
    Route::post('leave/action/{id}', [ProjectManagerLeaveController::class, 'InsertleaveAction'])->name('project.manager.leave.user.insert.action');
    Route::get('leave/list', [ProjectManagerLeaveController::class, 'index'])->name('project.manager.leave.list.index');
    Route::get('leave/add', [ProjectManagerLeaveController::class, 'create'])->name('project.manager.leave.user.add');
    Route::post('leave/store', [ProjectManagerLeaveController::class, 'store'])->name('project.manager.leave.user.store');
    Route::get('leave/edit/{id}', [ProjectManagerLeaveController::class, 'edit'])->name('project.manager.leave.user.edit');
    Route::get('leave/certificate/delete/{id}', [ProjectManagerLeaveController::class, 'DestroyCertificate'])->name('project.manager.leave.user.certificate.delete');
    Route::post('leave/update/{id}', [ProjectManagerLeaveController::class, 'update'])->name('project.manager.leave.user.update');
    Route::get('leave/view/{id}', [ProjectManagerLeaveController::class, 'show'])->name('project.manager.leave.user.show');
    Route::get('leave/delete/{id}', [ProjectManagerLeaveController::class, 'delete'])->name('project.manager.leave.delete');
    Route::post('leave/certificates/{id}', [ProjectManagerLeaveController::class, 'LeaveCertificates'])->name('project.manager.leave.user.certificates');
    Route::get('leave/export/{id?}', [ProjectManagerLeaveController::class, 'exportExcel'])->name('project.manager.leave.user.export');

    // Manage timesheet route
    Route::get('timesheet/list', [ProjectManagerTimesheetController::class, 'index'])->name('project.manager.timesheet.list.index');
    Route::get('timesheet/add', [ProjectManagerTimesheetController::class, 'create'])->name('project.manager.timesheet.user.add');
    Route::post('timesheet/store', [ProjectManagerTimesheetController::class, 'store'])->name('project.manager.timesheet.user.store');
    Route::post('timesheet/datatable/list', [ProjectManagerTimesheetController::class, 'getTimesheetDataTable'])->name('project.manager.timesheet.datatable.list');
    Route::get('timesheet/action/{id}', [ProjectManagerTimesheetController::class, 'AddTimeSheetAction'])->name('project.manager.timesheet.user.action');
    Route::post('timesheet/action/{id}', [ProjectManagerTimesheetController::class, 'InsertTimesheetAction'])->name('project.manager.timesheet.user.insert.action');

    Route::get('timesheet/edit/{id}', [ProjectManagerTimesheetController::class, 'edit'])->name('project.manager.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [ProjectManagerTimesheetController::class, 'update'])->name('project.manager.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [ProjectManagerTimesheetController::class, 'delete'])->name('project.manager.timesheet.user.delete');

    Route::get('timesheet/show/{id}', [ProjectManagerTimesheetController::class, 'ShowTimeSheet'])->name('project.manager.timesheet.user.show');
    Route::get('timesheet/office/list', [ProjectManagerTimesheetController::class, 'OfficeTimesheet'])->name('project.manager.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [ProjectManagerTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('project.manager.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [ProjectManagerTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('project.manager.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [ProjectManagerTimesheetController::class, 'getOfficeTimeSheetAction'])->name('project.manager.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [ProjectManagerTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('project.manager.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [ProjectManagerTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('project.manager.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [ProjectManagerTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('project.manager.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [ProjectManagerTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('project.manager.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [ProjectManagerTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('project.manager.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [ProjectManagerTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('project.manager.timesheet.office.update.data');

    Route::get('receipt/list/{id?}', [ProjectManagerReceiptController::class, 'index'])->name('project.manager.receipt.user.list');
    Route::post('receipt/datatable/list', [ProjectManagerReceiptController::class, 'ReceiptDatatableList'])->name('project.manager.receipt.datatable.list');
    Route::get('receipt/add', [ProjectManagerReceiptController::class, 'create'])->name('project.manager.receipt.user.add');
    Route::post('receipt/save', [ProjectManagerReceiptController::class, 'store'])->name('project.manager.receipt.user.save');
    Route::get('receipt/show/{id}', [ProjectManagerReceiptController::class, 'show'])->name('project.manager.receipt.user.show');
    Route::get('receipt/action/{id}', [ProjectManagerReceiptController::class, 'action'])->name('project.manager.receipt.user.action');
    Route::post('receipt/save/{id}', [ProjectManagerReceiptController::class, 'ActionSave'])->name('project.manager.receipt.user.ActionSave');
    Route::get('/get-receipt-type-cards/{id}', [ProjectManagerReceiptController::class, 'getReceiptTypeCards'])->name('project.manager.receipt.user.getReceiptTypeCards');
    Route::get('receipt/export/{id?}', [ProjectManagerReceiptController::class, 'exportExcel'])->name('project.manager.receipt.export');

    /** Expanse Claim Receipt management routes */
    Route::get('expense-claim/list', [ProjectManagerExpenseClaimController::class, 'index'])->name('project.manager.expense.claim.list');
    Route::post('expense-claim/datatable/list', [ProjectManagerExpenseClaimController::class, 'ReceiptDatatableList'])->name('project.manager.expense.claim.datatable.list');
    Route::get('expense-claim/add', [ProjectManagerExpenseClaimController::class, 'create'])->name('project.manager.expense.claim.add');
    Route::post('expense-claim/save', [ProjectManagerExpenseClaimController::class, 'store'])->name('project.manager.expense.claim.save');
    Route::get('expense-claim/show/{id}', [ProjectManagerExpenseClaimController::class, 'show'])->name('project.manager.expense.claim.show');
    Route::get('expense-claim/get-supplier-options', [ProjectManagerExpenseClaimController::class, 'getSupplierOptions'])->name('project.manager.expense.claim.getSupplierOptions');
    Route::get('expense-claim/edit/{id}', [ProjectManagerExpenseClaimController::class, 'edit'])->name('project.manager.expense.claim.edit');
    Route::post('expense-claim/update/{id}', [ProjectManagerExpenseClaimController::class, 'update'])->name('project.manager.expense.claim.update');
    Route::get('expense-claim/export/{id?}', [ProjectManagerExpenseClaimController::class, 'exportExcel'])->name('project.manager.expense.claim.export');
    
    /** Daily Diary Entry Management routes */
    Route::get('diary/list', [ProjectManagerDiaryController::class, 'index'])->name('project.manager.diary.list');
    Route::post('diary/datatable/', [ProjectManagerDiaryController::class, 'DiaryDatatable'])->name('project.manager.diary.datatable');
    Route::get('diary/add', [ProjectManagerDiaryController::class, 'add'])->name('project.manager.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'create'])->name('project.manager.diary.create');
    Route::post('diary/submitted/user', [ProjectManagerDiaryController::class, 'getSubmittedUser'])->name('project.manager.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [ProjectManagerDiaryController::class, 'labourCreate'])->name('project.manager.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [ProjectManagerDiaryController::class, 'labourStore'])->name('project.manager.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'PlantCreate'])->name('project.manager.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'PlantStore'])->name('project.manager.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'MaterialCreate'])->name('project.manager.diary.material.create');
    Route::post('diary/material/store/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MaterialStore'])->name('project.manager.diary.material.store');
    Route::post('diary/material/get-product-by-category', [ProjectManagerDiaryController::class, 'getProductsByCategory'])->name('get-project-manager-products-withCategory');
    Route::get('diary/labour/list/{type}/{identifier}', [ProjectManagerDiaryController::class, 'LabourList'])->name('project.manager.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [ProjectManagerDiaryController::class, 'LabourDataTableList'])->name('project.manager.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [ProjectManagerDiaryController::class, 'labourEdit'])->name('project.manager.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [ProjectManagerDiaryController::class, 'labourShow'])->name('project.manager.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [ProjectManagerDiaryController::class, 'labourUpdate'])->name('project.manager.diary.labour.update');


    Route::get('diary/plant/list/{identifier}', [ProjectManagerDiaryController::class, 'PlantList'])->name('project.manager.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [ProjectManagerDiaryController::class, 'PlantDataTableList'])->name('project.manager.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'plantEdit'])->name('project.manager.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'plantShow'])->name('project.manager.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'plantUpdate'])->name('project.manager.diary.plant.update');

    Route::get('diary/material/list/{identifier}', [ProjectManagerDiaryController::class, 'MaterialList'])->name('project.manager.diary.material.list');
    Route::post('diary/material/list/{identifier}', [ProjectManagerDiaryController::class, 'MaterialDataTableList'])->name('project.manager.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MaterialEdit'])->name('project.manager.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MaterialShow'])->name('project.manager.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MaterialUpdate'])->name('project.manager.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'DiarySave'])->name('project.manager.diary.save');
    Route::post('diary/action/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'DiaryAction'])->name('project.manager.diary.action');

    Route::get('diary/subcontractor/list/{identifier}', [ProjectManagerDiaryController::class, 'SubcontractorList'])->name('project.manager.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'subcontractorCreate'])->name('project.manager.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'SubcontractorStore'])->name('project.manager.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [ProjectManagerDiaryController::class, 'SubcontractorDataTableList'])->name('project.manager.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'subcontractorShow'])->name('project.manager.diary.subcontractor.show');

    Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'subcontractorEdit'])->name('project.manager.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'SubcontractorUpdate'])->name('project.manager.diary.subcontractor.update');

    Route::get('diary/form/list', [ProjectManagerDiaryController::class, 'FormList'])->name('project.manager.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'formCreate'])->name('project.manager.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'formStore'])->name('project.manager.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'formShow'])->name('project.manager.diary.form.show');

    Route::get('diary/minor/plant/list', [ProjectManagerDiaryController::class, 'minorPlantList'])->name('project.manager.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'minorPlantCreate'])->name('project.manager.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'minorPlantStore'])->name('project.manager.diary.minor.plant.store');
    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MinorPlantEdit'])->name('project.manager.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [ProjectManagerDiaryController::class, 'MinorPlantShow'])->name('project.manager.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [ProjectManagerDiaryController::class, 'MinorPlantUpdate'])->name('project.manager.diary.minor.plant.update');

    Route::post('diary/status/update/', [ProjectManagerDiaryController::class, 'DiaryStatusUpdate'])->name('project.manager.diary.status.update');
    //  Dockets list
    Route::get('docket/list', [ProjectManagerDocketController::class, 'index'])->name('project.manager.docket.index');
    Route::get('docket/add', [ProjectManagerDocketController::class, 'create'])->name('docket.project.manager.create');
    Route::post('docket/store', [ProjectManagerDocketController::class, 'store'])->name('docket.project.manager.store');
    Route::get('docket/edit/{id}', [ProjectManagerDocketController::class, 'edit'])->name('docket.project.manager.edit');
    Route::get('docket/view/{id}', [ProjectManagerDocketController::class, 'show'])->name('docket.project.manager.view');
    Route::post('docket/update/{id}', [ProjectManagerDocketController::class, 'Update'])->name('docket.project.manager.update');
    Route::get('docket/export/{id?}', [ProjectManagerDocketController::class, 'exportExcel'])->name('project.manager.docket.export');

    // Sub contractor list
    Route::get('subcontractor/list', [ProjectManagerSubContractorController::class, 'index'])->name('project.manager.subcontractor.index');
    Route::get('subcontractor/add', [ProjectManagerSubContractorController::class, 'create'])->name('subcontractor.project.manager.create');
    Route::post('subcontractor/store', [ProjectManagerSubContractorController::class, 'store'])->name('subcontractor.project.manager.store');
    Route::get('subcontractor/edit/{id}', [ProjectManagerSubContractorController::class, 'edit'])->name('subcontractor.project.manager.edit');
    Route::get('subcontractor/view/{id}', [ProjectManagerSubContractorController::class, 'show'])->name('subcontractor.project.manager.view');
    Route::get('subcontractor/delete/{id}', [ProjectManagerSubContractorController::class, 'delete'])->name('subcontractor.project.manager.delete');
    Route::post('subcontractor/update/{id}', [ProjectManagerSubContractorController::class, 'Update'])->name('subcontractor.project.manager.update');
    Route::get('subcontractor/export/{id?}', [ProjectManagerSubContractorController::class, 'DownloadSubcontractorList'])->name('subcontractor.project.manager.export');

    // Change password
    Route::get('change/password', [ProjectManagerUserController::class, 'ChangePasswordUser'])->name('project.manager.change.password.index');
    Route::post('change/password', [ProjectManagerUserController::class, 'UpdatePassword'])->name('project.manager.change.password.update');

    // Manage Supplier
    Route::get('supplier/list', [ProjectManagerSupplierController::class, 'index'])->name('project.manager.supplier.list');
    Route::post('supplier/datatable/list', [ProjectManagerSupplierController::class, 'SupplierDataTable'])->name('project.manager.supplier.datatable.list');
    Route::get('supplier/create', [ProjectManagerSupplierController::class, 'create'])->name('project.manager.supplier.create');
    Route::post('supplier/store', [ProjectManagerSupplierController::class, 'store'])->name('project.manager.supplier.store');
    Route::get('supplier/edit/{id}', [ProjectManagerSupplierController::class, 'edit'])->name('project.manager.supplier.edit');
    Route::post('supplier/update/{id}', [ProjectManagerSupplierController::class, 'update'])->name('project.manager.supplier.update');
    Route::get('supplier/download', [ProjectManagerSupplierController::class, 'DownloadSupplier'])->name('project.manager.supplier.download');
    Route::post('supplier/rank/update/', [ProjectManagerSupplierController::class, 'SupplierRankUpdate'])->name('project.manager.supplier.rank.update');

    // Manage Asset
    Route::get('asset/list', [ProjectManagerAssetController::class, 'index'])->name('project.manager.asset.list');
    Route::post('asset/datatable/list', [ProjectManagerAssetController::class, 'AssetDataTable'])->name('project.manager.asset.datatable.list');
    Route::get('asset/capacity', [ProjectManagerAssetController::class, 'getCapacityList'])->name('project.manager.capacity.list');
    Route::get('asset/create', [ProjectManagerAssetController::class, 'create'])->name('project.manager.asset.create');
    Route::post('asset/store', [ProjectManagerAssetController::class, 'store'])->name('project.manager.asset.store');
    Route::get('asset/edit/{id}', [ProjectManagerAssetController::class, 'edit'])->name('project.manager.asset.edit');
    Route::post('asset/update/{id}', [ProjectManagerAssetController::class, 'update'])->name('project.manager.asset.update');
    Route::post('asset/delete/document/{id}', [ProjectManagerAssetController::class, 'DeleteDocument'])->name('project.manager.asset.document');
    Route::get('asset/download', [ProjectManagerAssetController::class, 'DownloadAsset'])->name('project.manager.asset.download');

    // Invoice Module
    Route::get('invoice/upload', [ProjectManagerInvoiceController::class, 'NewUpload'])->name('project.manager.invoice.new.upload');
    Route::get('invoice/upload/list', [ProjectManagerInvoiceController::class, 'InvoiceUploadList'])->name('project.manager.invoice.upload.list');
    Route::post('invoice/entering/process/datatable', [ProjectManagerInvoiceController::class, 'EnteringProcessDataTableList'])->name('project.manager.invoice.entering.process.datatable.list');
    Route::get('invoice/entering/process/edit/{id}', [ProjectManagerInvoiceController::class, 'EditEnteringProcess'])->name('project.manager.invoice.edit.entering.process');
    Route::post('submit/process/edit/{id}', [ProjectManagerInvoiceController::class, 'updateInvoice'])->name('project.manager.invoice.update');
    Route::post('invoice/items', [ProjectManagerInvoiceController::class, 'getInvoiceItemById'])->name('project.manager.invoice.item.by.category.id');
    Route::post('invoice/store', [ProjectManagerInvoiceController::class, 'store'])->name('project.manager.invoice.store.upload');
    Route::get('invoice/view/{id}', [ProjectManagerInvoiceController::class, 'InvoiceView'])->name('project.manager.invoice.view.entering.process');
    Route::get('invoice/get-latest-invoice-value/{invoiceId}', [ProjectManagerInvoiceController::class, 'getLatestValue'])->name('project.manager.invoice.getLatestValue');
    Route::get('invoice/get-files', [ProjectManagerInvoiceController::class, 'getAvailableFiles'])->name('project.manager.invoice.getAvailableFiles');
    Route::get('invoice/export/{id?}', [ProjectManagerInvoiceController::class, 'exportExcel'])->name('project.manager.invoice.user.export');
    
    // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [ProjectManagerCashFlowController::class, 'InvoiceList'])->name('project.manager.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [ProjectManagerCashFlowController::class, 'RecipetList'])->name('project.manager.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [ProjectManagerCashFlowController::class, 'DebitList'])->name('project.manager.debit.list');
    
    //Spend Money
    Route::get('spend/money/datatable/list', [ProjectManagerCashFlowController::class, 'ShowSpendMoneyList'])->name('project.manager.show.spend.money.list');

    //  My Project Register route
    Route::get('my/project/register/{id}', [ProjectManagerProjectController::class, 'MyProjectRegister'])->name('project.manager.my.project.register');
    Route::get('project/register/list', [ProjectManagerProjectController::class, 'MyProjectRegisterList'])->name('project.manager.my.project.register.list');
    Route::post('project/register/datatable/list', [ProjectManagerProjectController::class, 'MyProjectRegisterDatatableList'])->name('project.manager.my.project.register.datatable.list');
    Route::get('project/list', [ProjectManagerProjectController::class, 'index'])->name('project.manager.project.index');
    Route::post('project/datatable/list', [ProjectManagerProjectController::class, 'ProjectDatatable'])->name('project.manager.project.datatable');
    Route::match(['get','post'],'project/add', [ProjectManagerProjectController::class, 'create'])->name('project.manager.project.create');
    Route::get('project/edit/{id}', [ProjectManagerProjectController::class, 'edit'])->name('project.manager.project.edit');
    Route::match(['get','post'],'project/store', [ProjectManagerProjectController::class, 'store'])->name('project.manager.project.store');
    Route::get('project/get/client', [ProjectManagerProjectController::class, 'getClient'])->name('project.manager.project.get.client');
    Route::post('project/client/create', [ProjectManagerProjectController::class, 'insertClient'])->name('project.manager.project.client.store');
    Route::get('project/get/bankguarantee/amount', [ProjectManagerProjectController::class, 'getBankGuaranteeAmount'])->name('project.manager.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [ProjectManagerProjectController::class, 'getCashRetentionsAmount'])->name('project.manager.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [ProjectManagerProjectController::class, 'delete'])->name('project.manager.project.delete');
    Route::post('project/number/generate', [ProjectManagerProjectController::class, 'getProjectNumberGenerate'])->name('project.manager.project.number.generate');
    Route::post('project/status/update/', [ProjectManagerProjectController::class, 'ProjectStatusUpdate'])->name('project.manager.project.status.update');

    // Project material route
    Route::post('project/material/list', [ProjectManagerProjectController::class, 'ProjectMaterialList'])->name('project.manager.project.material.list');
    Route::post('project/material/store', [ProjectManagerProjectController::class, 'SaveMaterials'])->name('project.manager.project.material.store');
    Route::get('project/material/edit/{id}', [ProjectManagerProjectController::class, 'EditMaterials'])->name('project.manager.project.material.edit');
    Route::post('project/material/update/{id}', [ProjectManagerProjectController::class, 'UpdateMaterials'])->name('project.manager.project.material.update');
    Route::get('project/material/delete/{id}', [ProjectManagerProjectController::class, 'DeleteMaterials'])->name('project.manager.project.material.delete');
    Route::get('project/material/addtodairy', [ProjectManagerProjectController::class, 'UpdateAddToDairy'])->name('project.manager.project.material.addtodairy');

    // Project plant route
    Route::post('project/plantId/autocomplete', [ProjectManagerProjectController::class, 'ProjectAutocomplete'])->name('project.manager.project.plant.id.autocomplete');
    Route::post('project/plant/list', [ProjectManagerProjectController::class, 'ProjectPlantList'])->name('project.manager.project.plant.list');
    Route::post('project/plant/store', [ProjectManagerProjectController::class, 'SavePlant'])->name('project.manager.project.plant.store');
    Route::get('project/plant/edit/{id}', [ProjectManagerProjectController::class, 'EditPlant'])->name('project.manager.project.plant.edit');
    Route::post('project/plant/update/{id}', [ProjectManagerProjectController::class, 'UpdatePlant'])->name('project.manager.project.plant.update');
    Route::get('project/plant/delete/{id}', [ProjectManagerProjectController::class, 'DeletePlant'])->name('project.manager.project.plant.delete');
    Route::get('project/plant/addtodairy', [ProjectManagerProjectController::class, 'UpdatePlantAddToDairy'])->name('project.manager.project.plant.addtodairy');

    // Project labour route
    Route::match(['get','post'],'project/labour/list', [ProjectManagerProjectController::class, 'ProjectLabourList'])->name('project.manager.project.labour.list');
    Route::POST('project/labour/autocomplete', [ProjectManagerProjectController::class, 'AutocompleteLabour'])->name('project.manager.project.labour.autocomplete');
    Route::post('project/labour/store', [ProjectManagerProjectController::class, 'Savelabour'])->name('project.manager.project.labour.store');
    Route::match(['get','post'],'project/labour/edit/{id}', [ProjectManagerProjectController::class, 'EditLabour'])->name('project.manager.project.labour.edit');
    Route::post('project/labour/update/{id}', [ProjectManagerProjectController::class, 'UpdateLabour'])->name('project.manager.project.labour.update');
    Route::get('project/labour/delete/{id}', [ProjectManagerProjectController::class, 'DeleteLabour'])->name('project.manager.project.labour.delete');
    Route::get('project/labour/addtodairy', [ProjectManagerProjectController::class, 'UpdateLabourAddToDairy'])->name('project.manager.project.labour.addtodairy');

    Route::get('project/job/cost/control/{project_id}', [ProjectManagerProjectController::class, 'getJobCostControl'])->name('project.manager.job.cost.control');
    // Invoice summary
    Route::get('project/invoice/summary/list/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('project.manager.project.invoice.summary');
    Route::get('project/invoice/create/summary/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('project.manager.project.create.invoice.summary');
    Route::post('project/invoice/summary/store/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('project.manager.project.store.invoice.summary');
    Route::post('project/invoice/summary/datatable/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('project.manager.project.invoice.summary.datatable');
    Route::get('project/invoice/edit/summary/{project_id}/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('project.manager.project.edit.invoice.summary');
    Route::post('project/invoice/summary/update/{project_id}/{id}', [ProjectManagerProjectClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('project.manager.project.update.invoice.summary');

    // Claim progress summary
    Route::get('project/claim/progress/summary/{id}', [ProjectManagerClaimSummaryController::class, 'getClaimSummary'])->name('project.manager.project.claim.summary');
    Route::get('project/download/claim/summary/{id}', [ProjectManagerClaimSummaryController::class, 'DownloadClaimSummary'])->name('project.manager.project.download.claim.summary');
    Route::get('project/create/claim/payment/summary/{id}', [ProjectManagerClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('project.manager.project.create.claim.summary');
    Route::post('project/store/claim/payment/summary/{id}', [ProjectManagerClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('project.manager.project.store.claim.summary');
    Route::get('project/claim/payment/summary/list/{id}', [ProjectManagerClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('project.manager.project.claim.payment.summary.list');
    Route::post('project/claim/payment/summary/datatable/{id}', [ProjectManagerClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('project.manager.project.claim.payment.summary.datatable');

    // Claim progress schedule
    Route::get('project/create/claim/progress/schedule/{id}', [ProjectManagerClaimProgressScheduleController::class, 'CreateClaim'])->name('project.manager.project.create.claim.progress.schedule');
    Route::post('project/claim/progress/schedule/store/{id}', [ProjectManagerClaimProgressScheduleController::class, 'StoreClaim'])->name('project.manager.project.store.claim.progress.schedule');

    // Variations Register
    Route::get('project/variations/{id}', [ProjectManagerVariationController::class, 'getVariationList'])->name('project.manager.project.variation.list');
    Route::post('project/variations/datatable/{id}', [ProjectManagerVariationController::class, 'getVariationDatatableList'])->name('project.manager.project.variation.datatable.list');
    Route::get('project/variation/add/{id}', [ProjectManagerVariationController::class, 'CreateVariation'])->name('project.manager.project.variation.create');
    Route::post('project/variation/save/{id}', [ProjectManagerVariationController::class, 'SaveVariation'])->name('project.manager.project.variation.save');
    Route::get('project/variation/edit/{id}/{project_id}', [ProjectManagerVariationController::class, 'EditVariation'])->name('project.manager.project.variation.edit');
    Route::get('project/download/variation/{id}', [ProjectManagerVariationController::class, 'DownloadVariation'])->name('project.manager.project.download.variation');
    Route::post('project/variation/status/update/', [ProjectManagerVariationController::class, 'VariationStatusUpdate'])->name('project.manager.project.variation.status.update');

    // ETO Register
    Route::get('project/eot/{id}', [ProjectManagerEOTController::class, 'getEotList'])->name('project.manager.project.eot.list');
    Route::post('project/eot/datatable/{id}', [ProjectManagerEOTController::class, 'getEotDatatableList'])->name('project.manager.project.eot.datatable.list');
    Route::get('project/eot/add/{id}', [ProjectManagerEOTController::class, 'CreateEot'])->name('project.manager.project.eot.create');
    Route::post('project/eot/save/{id}', [ProjectManagerEOTController::class, 'SaveEot'])->name('project.manager.project.eot.save');
    Route::get('project/eot/edit/{id}/{project_id}', [ProjectManagerEOTController::class, 'EditEot'])->name('project.manager.project.eot.edit');
    Route::get('project/download/eot/{id}', [ProjectManagerEOTController::class, 'DownloadEot'])->name('project.manager.project.download.eot');

    // Plant Register
    Route::get('project/plant/{id}', [ProjectManagerPlantController::class, 'getPlantList'])->name('project.manager.project.plants.list');
    Route::post('project/plant/datatable/{id}', [ProjectManagerPlantController::class, 'getPlantDatatableList'])->name('project.manager.project.plants.datatable.list');
    Route::get('project/plant/add/{id}', [ProjectManagerPlantController::class, 'CreatePlant'])->name('project.manager.project.plants.create');
    Route::post('project/plant/store/{id}', [ProjectManagerPlantController::class, 'StorePlant'])->name('project.manager.project.plants.store');
    Route::get('project/plant/edit/{id}/{project_id}', [ProjectManagerPlantController::class, 'EditPlant'])->name('project.manager.project.edit.plants');
    Route::post('project/plant/delete/attachment/{id}', [ProjectManagerPlantController::class, 'DeleteAttachment'])->name('project.manager.project.plants.delete.attachment');
    Route::post('project/plant/edit/{id}/{project_id}', [ProjectManagerPlantController::class, 'UpdatePlant'])->name('project.manager.project.plants.update');
    Route::get('project/download/plant/{id}', [ProjectManagerPlantController::class, 'DownloadPlant'])->name('project.manager.project.download.plants');
    
    // Manage Document
    Route::get('document/list/{project_id}', [ProjectManagerDocumentController::class, 'getdocument'])->name('project.manager.document.project.list');
    Route::post('document/datatable/list/{project_id}', [ProjectManagerDocumentController::class, 'DocumentDatatableList'])->name('project.manager.document.project.datatable.list');
    Route::get('document/add/{project_id}', [ProjectManagerDocumentController::class, 'addDocument'])->name('project.manager.document.project.add');
    Route::post('document/store/{project_id}', [ProjectManagerDocumentController::class, 'DocumentStore'])->name('project.manager.document.project.store');
    Route::get('document/edit/{id}/{project_id}', [ProjectManagerDocumentController::class, 'editDocument'])->name('project.manager.document.project.edit');
    Route::get('document/delete/file/{id}', [ProjectManagerDocumentController::class, 'DeleteDocumentFile'])->name('project.manager.document.project.file.delete');
    Route::post('document/update/{id}/{project_id}', [ProjectManagerDocumentController::class, 'DocumentUpdate'])->name('project.manager.document.project.update');
    Route::get('document/view/{id}', [ProjectManagerDocumentController::class, 'DocumentView'])->name('project.manager.document.project.view');

    // Document Category
    Route::get('document-categories/list', [ProjectManagerDocumentCategoriesController::class, 'getDocumentCategory'])->name('project.manager.documentCategories.project.list');
    Route::post('document-categories/datatable/list', [ProjectManagerDocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('project.manager.documentCategories.project.datatable.list');
    Route::get('document-categories/add', [ProjectManagerDocumentCategoriesController::class, 'addDocumentCategory'])->name('project.manager.documentCategories.project.add');
    Route::post('document-categories/store', [ProjectManagerDocumentCategoriesController::class, 'documentCategoryStore'])->name('project.manager.documentCategories.project.store');
    Route::get('document-categories/edit/{id}', [ProjectManagerDocumentCategoriesController::class, 'editDocumentCategory'])->name('project.manager.documentCategories.project.edit');
    Route::get('document-categories/delete/{id}', [ProjectManagerDocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('project.manager.documentCategories.project.file.delete');
    Route::post('document-categories/update/{id}', [ProjectManagerDocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('project.manager.documentCategories.project.update');
    
    // Manage Photos
    Route::get('photo/list/{project_id}', [ProjectManagerDocumentController::class, 'getPhoto'])->name('project.manager.photo.project.list');
    Route::post('photo/datatable/list/{project_id}', [ProjectManagerDocumentController::class, 'PhotoDatatableList'])->name('project.manager.photo.project.datatable.list');
    Route::get('photo/add/{project_id}', [ProjectManagerDocumentController::class, 'addPhoto'])->name('project.manager.photo.project.add');
    Route::post('photo/store/{project_id}', [ProjectManagerDocumentController::class, 'PhotoStore'])->name('project.manager.photo.project.store');
    Route::get('photo/edit/{id}/{project_id}', [ProjectManagerDocumentController::class, 'editPhoto'])->name('project.manager.photo.project.edit');
    Route::get('photo/delete/file/{id}/{project_id}', [ProjectManagerDocumentController::class, 'DeletePhotoFile'])->name('project.manager.photo.project.file.delete');
    Route::post('photo/update/{id}/{project_id}', [ProjectManagerDocumentController::class, 'PhotoUpdate'])->name('project.manager.photo.project.update');
    
    Route::get('asset/capacity', [ProjectManagerAssetController::class, 'getCapacityList'])->name('project.manager.plant.capacity.list');

     //Report Routes
    //Projects
    Route::get('report/project/dashboard',[ProjectManagerProjectReportController::class,'index'])->name('project.manager.project.report.dashboard');
    Route::get('report/project/claim-project-register',[ProjectManagerProjectReportController::class,'claimProjectRegister'])->name('project.manager.project.claim.register.report');
    Route::get('report/project/invoice-summary',[ProjectManagerProjectReportController::class,'invoiceSummary'])->name('project.manager.project.invoice.summary.report');
    Route::get('report/project/variation-register',[ProjectManagerProjectReportController::class,'variationRegister'])->name('project.manager.project.variation.register.report');
    Route::get('report/project/eot-register',[ProjectManagerProjectReportController::class,'eotRegister'])->name('project.manager.project.eot.register.report');
    Route::get('report/project/plant-register',[ProjectManagerProjectReportController::class,'plantRegister'])->name('project.manager.project.plant.register.report');
    Route::get('report/project/field-doc-register',[ProjectManagerProjectReportController::class,'fieldDocRegister'])->name('project.manager.project.field.doc.register.report');
    Route::get('report/project/labour-register',[ProjectManagerProjectReportController::class,'labourRegister'])->name('project.manager.project.labour.register.report');
    Route::get('report/project/claim-progress-schedule/{id}',[ProjectManagerProjectReportController::class,'claimProgressSchedule'])->name('project.manager.project.claim.progress.schedule.report');
    Route::get('report/project/job-cost-control/{id}',[ProjectManagerProjectReportController::class,'jobCostControl'])->name('project.manager.project.job.cost.control.report');
    Route::get('report/project/forecasting',[ProjectManagerProjectReportController::class,'forecastingReport'])->name('project.manager.project.forecasting.report');

    //Cashflow
    Route::get('report/cashflow/dashboard',[ProjectManagerCashflowReportController::class,'index'])->name('project.manager.cashflow.report.dashboard');
    Route::get('report/cashflow/reciept',[ProjectManagerCashflowReportController::class,'recieptRegister'])->name('project.manager.cashflow.report.reciept.register');
    Route::get('report/invoice/summary',[ProjectManagerCashflowReportController::class,'invoiceSummary'])->name('project.manager.cashflow.report.invoice.summary');
    Route::get('report/cashflow/direct/debit',[ProjectManagerCashflowReportController::class,'directDebit'])->name('project.manager.cashflow.report.direct.debit');
    Route::get('report/cashflow/spend-money',[ProjectManagerCashflowReportController::class,'spendMoney'])->name('project.manager.cashflow.report.spend.money');
    Route::get('report/cashflow/receive-money',[ProjectManagerCashflowReportController::class,'receiveMoney'])->name('project.manager.cashflow.report.receive.money');

    Route::get('report/supplier',[ProjectManagerSupplierReportController::class,'index'])->name('project.manager.supplier.report.index');
    Route::post('supplier/report/datatable/list', [ProjectManagerSupplierReportController::class, 'SupplierReportDataTable'])->name('project.manager.report.supplier.datatable.list');
    
    //Hr Report
    Route::get('report/hr/dashboard',[ProjectManagerHrReportController::class,'index'])->name('project.manager.hr.report.dashboard');
    Route::get('report/employee-register',[ProjectManagerHrReportController::class,'employeeRegister'])->name('project.manager.hr.report.employee.register');
    Route::get('report/office-assignment-register',[ProjectManagerHrReportController::class,'officeAssets'])->name('project.manager.hr.report.office.assets');
    Route::get('report/leave-register',[ProjectManagerHrReportController::class,'leaveRegister'])->name('project.manager.hr.report.leave.register');
    Route::get('report/document-register',[ProjectManagerHrReportController::class,'documentRegister'])->name('project.manager.hr.report.document.register');
    Route::get('report/timesheet-register',[ProjectManagerHrReportController::class,'timesheetRegister'])->name('project.manager.hr.report.timesheet.register');

    Route::get('client/list', [ProjectManagerClientController::class, 'index'])->name('project.manager.client.index');
    Route::get('client/add', [ProjectManagerClientController::class, 'create'])->name('project.manager.client.create');
    Route::post('client/store', [ProjectManagerClientController::class, 'store'])->name('project.manager.client.store');
    Route::get('client/edit/{id}', [ProjectManagerClientController::class, 'edit'])->name('project.manager.client.edit');
    Route::post('client/update/{id}', [ProjectManagerClientController::class, 'update'])->name('project.manager.client.update');
    Route::post('client/status/update/{id}', [ProjectManagerClientController::class, 'StatusUpdate'])->name('project.manager.client.status.update');
    Route::get('client/view/{id}', [ProjectManagerClientController::class, 'show'])->name('project.manager.client.view');
    Route::get('client/delete/{id}', [ProjectManagerClientController::class, 'delete'])->name('project.manager.client.delete');

    Route::get('field-form/list', [ProjectManagerFieldFormController::class, 'getdocument'])->name('project.manager.field.form.user.list');
    Route::post('field-form/datatable/list', [ProjectManagerFieldFormController::class, 'DocumentDatatableList'])->name('project.manager.field.form.datatable.list');
    Route::get('field-form/add', [ProjectManagerFieldFormController::class, 'addDocument'])->name('project.manager.field.form.user.add');
    Route::post('field-form/store', [ProjectManagerFieldFormController::class, 'DocumentStore'])->name('project.manager.field.form.user.store');
    Route::get('field-form/edit/{id}', [ProjectManagerFieldFormController::class, 'editDocument'])->name('project.manager.field.form.user.edit');
    Route::match(['get','post'],'field-form/delete/file/{id}', [ProjectManagerFieldFormController::class, 'DestroyCertificate'])->name('project.manager.field.form.user.file.delete');
    Route::post('field-form/update/{id}', [ProjectManagerFieldFormController::class, 'DocumentUpdate'])->name('project.manager.field.form.user.update');
    Route::get('field-form/export/{id?}', [ProjectManagerFieldFormController::class, 'exportExcel'])->name('project.manager.field.form.export');
});
