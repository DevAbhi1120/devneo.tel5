<?php
use App\Http\Controllers\Supervisor\DashboardController as SupervisorDashboardController;
use App\Http\Controllers\Supervisor\UserController as SupervisorUserController;
use App\Http\Controllers\Supervisor\LeaveController as SupervisorLeaveController;
use App\Http\Controllers\Supervisor\TimesheetController as SupervisorTimesheetController;
use App\Http\Controllers\Supervisor\ReceiptController as SupervisorReceiptController;
use App\Http\Controllers\Supervisor\DiaryController as SupervisorDiaryController;
use App\Http\Controllers\Supervisor\DocketController as SupervisorDocketController;
use App\Http\Controllers\Supervisor\SubContractorController as SupervisorSubContractorController;
use App\Http\Controllers\Supervisor\UserPaymentFrequencyController as SupervisorUserPaymentFrequencyController;
use App\Http\Controllers\Supervisor\SupplierController as SupervisorSupplierController;
use App\Http\Controllers\Supervisor\AssetController as SupervisorAssetController;
use App\Http\Controllers\Supervisor\ExpenseClaimController as SupervisorExpenseClaimController;
use Illuminate\Support\Facades\Route;

// Supervisor routes

Route::group(['prefix' => 'supervisor','middleware' => ['auth','role:supervisor|Supervisor']], function() {
    Route::get('dashboard', [SupervisorDashboardController::class, 'index'])->name('supervisor.dashboard');
    Route::get('logout', [SupervisorDashboardController::class, 'logout'])->name('supervisor.logout');

    /* User Management*/

    Route::get('my-detail/{id}', [SupervisorUserController::class, 'EditMyDetail'])->name('supervisor.edit.my.detail');
    Route::post('my-detail/{id}', [SupervisorUserController::class, 'UpdateMyDetail'])->name('supervisor.update.my.detail');
    Route::get('my-contract/{id}', [SupervisorUserController::class, 'EditMyContract'])->name('supervisor.edit.my.contract');
    Route::post('my-contract/{id}', [SupervisorUserController::class, 'UpdateMyContract'])->name('supervisor.update.my.contract');

     /* User Certificates or Qualifications Management */

    Route::get('my-certificates/{id}', [SupervisorUserController::class, 'EditMyCertificates'])->name('supervisor.edit.my.certificates');


    Route::post('user/add-certificates', [SupervisorUserController::class, 'InsertCertificate'])->name('supervisor.user.add.certificate');

    Route::post('user/edit-certificate/{id}', [SupervisorUserController::class, 'EditCertificate'])->name('supervisor.user.edit.certificate');
    Route::post('user/update-certificate/{id}', [SupervisorUserController::class, 'UpdateCertificate'])->name('supervisor.user.update.certificate');
    Route::post('user/view-attachment', [SupervisorUserController::class, 'ViewAttachment'])->name('supervisor.user.view.attachment');
    Route::post('user/store-attachment', [SupervisorUserController::class, 'UploadAttachment'])->name('supervisor.user.store.attachment');
    Route::post('user/certificate/delete/{id}', [SupervisorUserController::class, 'DestroyCertificate'])->name('supervisor.user.certificate.delete');


    Route::post('user/add-profile-certificates/{id}', [SupervisorUserController::class, 'InsertProfileCertificate'])->name('supervisor.user.add.profile.certificate');

    Route::post('user/certificate/title/list', [SupervisorUserController::class, 'getUserCertificateTitleList'])->name('supervisor.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [SupervisorUserController::class, 'UserCertificateTitleCreate'])->name('supervisor.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [SupervisorUserController::class, 'UserCertificateTitleEdit'])->name('supervisor.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [SupervisorUserController::class, 'UserCertificateTitleUpdate'])->name('supervisor.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [SupervisorUserController::class, 'UserCertificateTitleDelete'])->name('supervisor.user.title.certificate.delete');

    Route::post('user/employment/type/list', [SupervisorUserController::class, 'getUserEmploymentTypeList'])->name('supervisor.user.employment.type.list');
    Route::post('user/employment/type/create', [SupervisorUserController::class, 'UserEmploymentTypeCreate'])->name('supervisor.user.employment.type.create');
    Route::get('user/employment/type/{id}', [SupervisorUserController::class, 'UserEmploymentTypeEdit'])->name('supervisor.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [SupervisorUserController::class, 'UserEmploymentTypeUpdate'])->name('supervisor.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [SupervisorUserController::class, 'UserEmploymentTypeDelete'])->name('supervisor.user.employment.type.delete');

    Route::get('user/list', [SupervisorUserController::class, 'index'])->name('supervisor.user.index');
    Route::get('user/add', [SupervisorUserController::class, 'create'])->name('supervisor.user.create');
    Route::post('user/store', [SupervisorUserController::class, 'store'])->name('supervisor.user.store');
    Route::get('user/edit/{id}', [SupervisorUserController::class, 'edit'])->name('supervisor.user.edit');
    Route::post('user/update/{id}', [SupervisorUserController::class, 'update'])->name('supervisor.user.update');
    Route::get('user/delete/{id}', [SupervisorUserController::class, 'destroy'])->name('supervisor.user.delete');


    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [SupervisorUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('supervisor.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [SupervisorUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('supervisor.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [SupervisorUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('supervisor.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [SupervisorUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('supervisor.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [SupervisorUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('supervisor.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [SupervisorTimesheetController::class, 'getUserTimeSheetList'])->name('supervisor.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [SupervisorTimesheetController::class, 'UserTimeSheetCreate'])->name('supervisor.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [SupervisorTimesheetController::class, 'UserTimeSheetEdit'])->name('supervisor.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [SupervisorTimesheetController::class, 'UserTimeSheetUpdate'])->name('supervisor.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [SupervisorTimesheetController::class, 'UserTimeSheetDelete'])->name('supervisor.user.timesheet.required.delete');

    //Manage Leave route

    Route::get('leave/list', [SupervisorLeaveController::class, 'index'])->name('supervisor.leave.list.index');
    Route::get('leave/add', [SupervisorLeaveController::class, 'create'])->name('supervisor.user.add');
    Route::get('leave/action/{id}', [SupervisorLeaveController::class, 'AddleaveAction'])->name('supervisor.leave.user.action');
    Route::get('leave/view/{id}', [SupervisorLeaveController::class, 'show'])->name('supervisor.leave.user.show');
    Route::post('leave/action/{id}', [SupervisorLeaveController::class, 'InsertleaveAction'])->name('supervisor.leave.user.insert.action');
    Route::post('leave/certificates/{id}', [SupervisorLeaveController::class, 'LeaveCertificates'])->name('supervisor.leave.user.certificates');
    Route::get('leave/user/{id}', [SupervisorLeaveController::class, 'getContractStaff'])->name('supervisor.leave.user.staff');
    Route::post('leave/user/store', [SupervisorLeaveController::class, 'store'])->name('supervisor.leave.user.store');
    Route::post('leave/status/update/', [SupervisorLeaveController::class, 'LeaveStatusUpdate'])->name('supervisor.leave.status.update');

    Route::get('leave/export/{id?}', [SupervisorLeaveController::class, 'exportExcel'])->name('supervisor.leave.user.export');

    //Timesheet management routes
    Route::get('timesheet/list', [SupervisorTimesheetController::class, 'index'])->name('supervisor.timesheet.list.index');
    Route::post('timesheet/datatable/list', [SupervisorTimesheetController::class, 'getTimesheetDataTable'])->name('supervisor.timesheet.datatable.list');
    Route::get('timesheet/add', [SupervisorTimesheetController::class, 'create'])->name('supervisor.timesheet.user.add');
    Route::post('timesheet/store', [SupervisorTimesheetController::class, 'store'])->name('supervisor.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [SupervisorTimesheetController::class, 'edit'])->name('supervisor.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [SupervisorTimesheetController::class, 'update'])->name('supervisor.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [SupervisorTimesheetController::class, 'delete'])->name('supervisor.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [SupervisorTimesheetController::class, 'ShowTimeSheet'])->name('supervisor.timesheet.user.show');

    Route::get('timesheet/office/list', [SupervisorTimesheetController::class, 'OfficeTimesheet'])->name('supervisor.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [SupervisorTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('supervisor.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [SupervisorTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('supervisor.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [SupervisorTimesheetController::class, 'getOfficeTimeSheetAction'])->name('supervisor.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [SupervisorTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('supervisor.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [SupervisorTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('supervisor.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [SupervisorTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('supervisor.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [SupervisorTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('supervisor.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [SupervisorTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('supervisor.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [SupervisorTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('supervisor.timesheet.office.update.data');

    /** Receipt management routes */
    Route::get('receipt/list', [SupervisorReceiptController::class, 'index'])->name('supervisor.receipt.user.list');
    Route::post('receipt/datatable/list', [SupervisorReceiptController::class, 'ReceiptDatatableList'])->name('supervisor.receipt.datatable.list');
    Route::get('receipt/add', [SupervisorReceiptController::class, 'create'])->name('supervisor.receipt.user.add');
    Route::post('receipt/save', [SupervisorReceiptController::class, 'store'])->name('supervisor.receipt.user.save');
    // Route::post('receipt/save/{id?}', [SupervisorReceiptController::class, 'ActionSave'])->name('supervisor.receipt.user.save');
    Route::get('receipt/action/{id}', [SupervisorReceiptController::class, 'action'])->name('supervisor.receipt.user.action');
    Route::get('receipt/show/{id}', [SupervisorReceiptController::class, 'show'])->name('supervisor.receipt.user.show');
    Route::post('receipt/save/{id}', [SupervisorReceiptController::class, 'ActionSave'])->name('supervisor.receipt.user.ActionSave');
    Route::get('/get-receipt-type-cards/{id}', [SupervisorReceiptController::class, 'getReceiptTypeCards'])->name('supervisor.receipt.user.getReceiptTypeCards');

     /** Daily Diary Entry Management routes */
     Route::get('diary/list', [SupervisorDiaryController::class, 'index'])->name('supervisor.diary.list');
     Route::post('diary/datatable/', [SupervisorDiaryController::class, 'DiaryDatatable'])->name('supervisor.diary.datatable');

     Route::get('diary/add', [SupervisorDiaryController::class, 'add'])->name('supervisor.diary.add');
     Route::get('diary/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'create'])->name('supervisor.diary.create');
     Route::post('diary/submitted/user', [SupervisorDiaryController::class, 'getSubmittedUser'])->name('supervisor.diary.submitted.user');
     Route::get('diary/labour/create/{date}/{id}/{type}/{identifier}', [SupervisorDiaryController::class, 'labourCreate'])->name('supervisor.diary.labour.create');
     Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [SupervisorDiaryController::class, 'labourStore'])->name('supervisor.diary.labour.store');
     Route::get('diary/plant/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'PlantCreate'])->name('supervisor.diary.plant.create');
     Route::post('diary/plant/store/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'PlantStore'])->name('supervisor.diary.plant.store');
     Route::get('diary/material/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'MaterialCreate'])->name('supervisor.diary.material.create');
     Route::post('diary/material/store/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'MaterialStore'])->name('supervisor.diary.material.store');

     Route::get('diary/labour/list/{type}/{identifier}', [SupervisorDiaryController::class, 'LabourList'])->name('supervisor.diary.labour.list');
     Route::post('diary/labour/list/{type}/{identifier}', [SupervisorDiaryController::class, 'LabourDataTableList'])->name('supervisor.diary.labour.datatable.list');
     Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [SupervisorDiaryController::class, 'labourEdit'])->name('supervisor.diary.labour.edit');
     Route::get('diary/labour/show/{date}/{id}/{type}/{identifier}', [SupervisorDiaryController::class, 'labourShow'])->name('supervisor.diary.labour.show');
     Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [SupervisorDiaryController::class, 'labourUpdate'])->name('supervisor.diary.labour.update');


     Route::get('diary/plant/list/{identifier}', [SupervisorDiaryController::class, 'PlantList'])->name('supervisor.diary.plant.list');
     Route::post('diary/plant/list/{identifier}', [SupervisorDiaryController::class, 'PlantDataTableList'])->name('supervisor.diary.plant.datatable.list');
     Route::get('diary/plant/edit/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'plantEdit'])->name('supervisor.diary.plant.edit');
     Route::get('diary/plant/show/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'plantShow'])->name('supervisor.diary.plant.show');
     Route::post('diary/plant/update/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'plantUpdate'])->name('supervisor.diary.plant.update');

     Route::get('diary/material/list/{identifier}', [SupervisorDiaryController::class, 'MaterialList'])->name('supervisor.diary.material.list');
     Route::post('diary/material/list/{identifier}', [SupervisorDiaryController::class, 'MaterialDataTableList'])->name('supervisor.diary.material.datatable.list');
     Route::get('diary/material/edit/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'MaterialEdit'])->name('supervisor.diary.material.edit');
     Route::get('diary/material/show/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'MaterialShow'])->name('supervisor.diary.material.show');
     Route::post('diary/material/update/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'MaterialUpdate'])->name('supervisor.diary.material.update');
     Route::post('diary/submit/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'DiarySave'])->name('supervisor.diary.save');

    Route::get('diary/subcontractor/list/{identifier}', [SupervisorDiaryController::class, 'SubcontractorList'])->name('supervisor.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'subcontractorCreate'])->name('supervisor.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'SubcontractorStore'])->name('supervisor.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [SupervisorDiaryController::class, 'SubcontractorDataTableList'])->name('supervisor.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'subcontractorShow'])->name('supervisor.diary.subcontractor.show');

    Route::get('diary/form/list', [SupervisorDiaryController::class, 'FormList'])->name('supervisor.diary.form.list');
    Route::get('diary/form/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'formCreate'])->name('supervisor.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'formStore'])->name('supervisor.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'formShow'])->name('supervisor.diary.form.show');

    Route::get('diary/minor/plant/list', [SupervisorDiaryController::class, 'minorPlantList'])->name('supervisor.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'minorPlantCreate'])->name('supervisor.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [SupervisorDiaryController::class, 'minorPlantStore'])->name('supervisor.diary.minor.plant.store');

    /** Expanse Claim Receipt management routes */

    Route::get('expense-claim/list', [SupervisorExpenseClaimController::class, 'index'])->name('supervisor.expense.claim.list');

    Route::post('expense-claim/datatable/list', [SupervisorExpenseClaimController::class, 'ReceiptDatatableList'])->name('supervisor.expense.claim.datatable.list');

    Route::get('expense-claim/add', [SupervisorExpenseClaimController::class, 'create'])->name('supervisor.expense.claim.add');

    Route::post('expense-claim/save', [SupervisorExpenseClaimController::class, 'store'])->name('supervisor.expense.claim.save');

    Route::get('expense-claim/show/{id}', [SupervisorExpenseClaimController::class, 'show'])->name('supervisor.expense.claim.show');

    Route::get('expense-claim/get-supplier-options', [SupervisorExpenseClaimController::class, 'getSupplierOptions'])->name('supervisor.expense.claim.getSupplierOptions');

    Route::get('expense-claim/edit/{id}', [SupervisorExpenseClaimController::class, 'edit'])->name('supervisor.expense.claim.edit');

    Route::post('expense-claim/update/{id}', [SupervisorExpenseClaimController::class, 'update'])->name('supervisor.expense.claim.update');

    Route::get('expense-claim/export/{id?}', [SupervisorExpenseClaimController::class, 'exportExcel'])->name('supervisor.expense.claim.export');

     //  Dockets list
     Route::get('docket/list', [SupervisorDocketController::class, 'index'])->name('supervisor.docket.index');
     Route::get('docket/add', [SupervisorDocketController::class, 'create'])->name('docket.supervisor.create');
     Route::post('docket/store', [SupervisorDocketController::class, 'store'])->name('docket.supervisor.store');
     Route::get('docket/edit/{id}', [SupervisorDocketController::class, 'edit'])->name('docket.supervisor.edit');
     Route::get('docket/view/{id}', [SupervisorDocketController::class, 'show'])->name('docket.supervisor.view');
     Route::post('docket/update/{id}', [SupervisorDocketController::class, 'Update'])->name('docket.supervisor.update');
     Route::get('docket/export/{id?}', [SupervisorDocketController::class, 'exportExcel'])->name('supervisor.docket.export');

     // Sub contractor list
    Route::get('subcontractor/list', [SupervisorSubContractorController::class, 'index'])->name('supervisor.subcontractor.index');
    Route::get('subcontractor/add', [SupervisorSubContractorController::class, 'create'])->name('subcontractor.supervisor.create');
    Route::post('subcontractor/store', [SupervisorSubContractorController::class, 'store'])->name('subcontractor.supervisor.store');
    Route::get('subcontractor/edit/{id}', [SupervisorSubContractorController::class, 'edit'])->name('subcontractor.supervisor.edit');
    Route::get('subcontractor/view/{id}', [SupervisorSubContractorController::class, 'show'])->name('subcontractor.supervisor.view');
    Route::get('subcontractor/delete/{id}', [SupervisorSubContractorController::class, 'delete'])->name('subcontractor.supervisor.delete');
    Route::post('subcontractor/update/{id}', [SupervisorSubContractorController::class, 'Update'])->name('subcontractor.supervisor.update');
    // Change password
    Route::get('change/password', [SupervisorUserController::class, 'ChangePasswordUser'])->name('supervisor.change.password.index');
    Route::post('change/password', [SupervisorUserController::class, 'UpdatePassword'])->name('supervisor.change.password.update');

    	// Manage Supplier
	Route::get('supplier/list', [SupervisorSupplierController::class, 'index'])->name('supervisor.supplier.list');
	Route::post('supplier/datatable/list', [SupervisorSupplierController::class, 'SupplierDataTable'])->name('supervisor.supplier.datatable.list');
	Route::get('supplier/create', [SupervisorSupplierController::class, 'create'])->name('supervisor.supplier.create');
	Route::post('supplier/store', [SupervisorSupplierController::class, 'store'])->name('supervisor.supplier.store');
	Route::get('supplier/edit/{id}', [SupervisorSupplierController::class, 'edit'])->name('supervisor.supplier.edit');
	Route::post('supplier/update/{id}', [SupervisorSupplierController::class, 'update'])->name('supervisor.supplier.update');
	Route::get('supplier/download', [SupervisorSupplierController::class, 'DownloadSupplier'])->name('supervisor.supplier.download');

	// Manage Asset
	Route::get('asset/list', [SupervisorAssetController::class, 'index'])->name('supervisor.asset.list');
	Route::post('asset/datatable/list', [SupervisorAssetController::class, 'AssetDataTable'])->name('supervisor.asset.datatable.list');
	Route::get('asset/capacity', [SupervisorAssetController::class, 'getCapacityList'])->name('supervisor.capacity.list');
	Route::get('asset/create', [SupervisorAssetController::class, 'create'])->name('supervisor.asset.create');
	Route::post('asset/store', [SupervisorAssetController::class, 'store'])->name('supervisor.asset.store');
	Route::get('asset/edit/{id}', [SupervisorAssetController::class, 'edit'])->name('supervisor.asset.edit');
	Route::post('asset/update/{id}', [SupervisorAssetController::class, 'update'])->name('supervisor.asset.update');
	Route::post('asset/delete/document/{id}', [SupervisorAssetController::class, 'DeleteDocument'])->name('supervisor.asset.document');
	Route::get('asset/download', [SupervisorAssetController::class, 'DownloadAsset'])->name('supervisor.asset.download');


    // Manage Document

    // Route::get('document/list', [SupervisorUserController::class, 'getdocument'])->name('supervisor.document.user.list');

    // Route::post('document/datatable/list', [SupervisorUserController::class, 'DocumentDatatableList'])->name('supervisor.document.datatable.list');

    // Route::get('document/add', [SupervisorUserController::class, 'addDocument'])->name('supervisor.document.user.add');

    // Route::post('document/store', [SupervisorUserController::class, 'DocumentStore'])->name('supervisor.document.user.store');

    // Route::get('document/edit/{id}', [SupervisorUserController::class, 'editDocument'])->name('supervisor.document.user.edit');

    // Route::get('document/delete/file/{id}', [SupervisorUserController::class, 'DeleteDocumentFile'])->name('supervisor.document.user.file.delete');

    // Route::post('document/update/{id}', [SupervisorUserController::class, 'DocumentUpdate'])->name('supervisor.document.user.update');

    Route::get('field-form/list', [SupervisorUserController::class, 'getdocument'])->name('supervisor.document.user.list');
    Route::post('field-form/datatable/list', [SupervisorUserController::class, 'DocumentDatatableList'])->name('supervisor.document.datatable.list');
    Route::get('field-form/add', [SupervisorUserController::class, 'addDocument'])->name('supervisor.document.user.add');
    Route::post('field-form/store', [SupervisorUserController::class, 'DocumentStore'])->name('supervisor.document.user.store');
    Route::get('field-form/edit/{id}', [SupervisorUserController::class, 'editDocument'])->name('supervisor.document.user.edit');
    Route::post('field-form/delete/file/{id}', [SupervisorUserController::class, 'DestroyCertificate'])->name('supervisor.document.user.file.delete');
    Route::post('field-form/update/{id}', [SupervisorUserController::class, 'DocumentUpdate'])->name('supervisor.document.user.update');

    Route::get('field-form/export/{id?}', [SupervisorUserController::class, 'exportExcel'])->name('supervisor.field.form.export');


});
