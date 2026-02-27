<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Account\DashboardController as AccountDashboardController;
use App\Http\Controllers\Account\DocketController as AccountDocketController;
use App\Http\Controllers\Account\DiaryController as AccountDiaryController;
use App\Http\Controllers\Account\InvoiceController as AccountInvoiceController;
use App\Http\Controllers\Account\UserController as AccountUserController;
use App\Http\Controllers\Account\LeaveController as AccountLeaveController;
use App\Http\Controllers\Account\TimesheetController as AccountTimesheetController;
use App\Http\Controllers\Account\ReceiptController as AccountReceiptController;
use App\Http\Controllers\Account\PaymentRuleController as AccountPaymentRuleController;


Route::group(['prefix' => 'account','middleware' => ['auth','role:Account|account']], function() {
    Route::get('dashboard', [AccountDashboardController::class, 'index'])->name('account.dashboard');
    // // Manage Supplier

    // Route::get('supplier/list', [AccountSupplierController::class, 'index'])->name('account.supplier.list');

    // Route::post('supplier/datatable/list', [AccountSupplierController::class, 'SupplierDataTable'])->name('account.supplier.datatable.list');

    // Route::get('supplier/create', [AccountSupplierController::class, 'create'])->name('account.supplier.create');

    // Route::post('supplier/store', [AccountSupplierController::class, 'store'])->name('account.supplier.store');

    // Route::get('supplier/edit/{id}', [AccountSupplierController::class, 'edit'])->name('account.supplier.edit');

    // Route::post('supplier/update/{id}', [AccountSupplierController::class, 'update'])->name('account.supplier.update');

    // Route::get('supplier/download', [AccountSupplierController::class, 'DownloadSupplier'])->name('account.supplier.download');

    // // Manage Asset

    // Route::get('asset/list', [AccountAssetController::class, 'index'])->name('account.asset.list');

    // Route::post('asset/datatable/list', [AccountAssetController::class, 'AssetDataTable'])->name('account.asset.datatable.list');

    // Route::get('asset/capacity', [AccountAssetController::class, 'getCapacityList'])->name('account.capacity.list');

    // Route::get('asset/create', [AccountAssetController::class, 'create'])->name('account.asset.create');

    // Route::post('asset/store', [AccountAssetController::class, 'store'])->name('account.asset.store');

    // Route::get('asset/edit/{id}', [AccountAssetController::class, 'edit'])->name('account.asset.edit');

    // Route::post('asset/update/{id}', [AccountAssetController::class, 'update'])->name('account.asset.update');

    // Route::post('asset/delete/document/{id}', [AccountAssetController::class, 'DeleteDocument'])->name('account.asset.document');

    // Route::get('asset/download', [AccountAssetController::class, 'DownloadAsset'])->name('account.asset.download');

    //  // Manage Payment Rule

    Route::get('payment/rule/list', [AccountPaymentRuleController::class, 'index'])->name('account.payment.rule.list');

    Route::post('payment/rule/datatable/list', [AccountPaymentRuleController::class, 'PaymentRuleDataTable'])->name('account.payment.rule.datatable.list');

    Route::get('payment/rule/create', [AccountPaymentRuleController::class, 'create'])->name('account.payment.rule.create');

    Route::post('payment/rule/store', [AccountPaymentRuleController::class, 'store'])->name('account.payment.rule.store');

    Route::get('payment/rule/edit/{id}', [AccountPaymentRuleController::class, 'edit'])->name('account.payment.rule.edit');

    Route::post('payment/rule/update/{id}', [AccountPaymentRuleController::class, 'update'])->name('account.payment.rule.update');

    Route::post('payment/rule/delete/document/{id}', [AccountPaymentRuleController::class, 'DeleteDocument'])->name('account.payment.rule.document');

    Route::get('payment/rule/download', [AccountPaymentRuleController::class, 'DownloadPaymentRule'])->name('account.payment.rule.download');

    Route::get('payment/rule/view/{id}', [AccountPaymentRuleController::class, 'view'])->name('account.payment.rule.view');

    Route::delete('payment/rule/delete/{id}', [AccountPaymentRuleController::class, 'destroy'])->name('account.payment.rule.delete');

    Route::post('/payment/rule/status/update', [AccountPaymentRuleController::class, 'updatePaymentRuleStatus'])->name('account.payment.rule.status.update');
    
    Route::get('payment/rule/export/{id?}', [AccountPaymentRuleController::class, 'exportExcel'])->name('account.payment.rule.export');

    Route::get('diary/list', [AccountDiaryController::class, 'index'])->name('account.diary.list');
    Route::post('diary/datatable/', [AccountDiaryController::class, 'DiaryDatatable'])->name('account.diary.datatable');
    Route::get('diary/add', [AccountDiaryController::class, 'add'])->name('account.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [AccountDiaryController::class, 'create'])->name('account.diary.create');
    Route::post('diary/submitted/user', [AccountDiaryController::class, 'getSubmittedUser'])->name('account.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [AccountDiaryController::class, 'labourCreate'])->name('account.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [AccountDiaryController::class, 'labourStore'])->name('account.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [AccountDiaryController::class, 'PlantCreate'])->name('account.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [AccountDiaryController::class, 'PlantStore'])->name('account.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [AccountDiaryController::class, 'MaterialCreate'])->name('account.diary.material.create');
    Route::post('diary/material/get-product-by-category', [AccountDiaryController::class, 'getProductsByCategory'])->name('get-products-withCategory');

    // Docket
    Route::get('docket/list', [AccountDocketController::class, 'index'])->name('account.docket.index');
    Route::get('docket/add', [AccountDocketController::class, 'create'])->name('docket.account.create');
    Route::post('docket/store', [AccountDocketController::class, 'store'])->name('docket.account.store');
    Route::get('docket/edit/{id}', [AccountDocketController::class, 'edit'])->name('docket.account.edit');
    Route::get('docket/view/{id}', [AccountDocketController::class, 'show'])->name('docket.account.view');
    Route::post('docket/update/{id}', [AccountDocketController::class, 'Update'])->name('docket.account.update');
    Route::get('docket/export/{id?}', [AccountDocketController::class, 'DownloadDocketList'])->name('docket.account.export');

    // Diary
    Route::post('diary/material/store/{date}/{id}/{identifier}', [AccountDiaryController::class, 'MaterialStore'])->name('account.diary.material.store');
    Route::get('diary/labour/list/{type}/{identifier}', [AccountDiaryController::class, 'LabourList'])->name('account.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [AccountDiaryController::class, 'LabourDataTableList'])->name('account.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [AccountDiaryController::class, 'labourEdit'])->name('account.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [AccountDiaryController::class, 'labourShow'])->name('account.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [AccountDiaryController::class, 'labourUpdate'])->name('account.diary.labour.update');
    Route::get('diary/plant/list/{identifier}', [AccountDiaryController::class, 'PlantList'])->name('account.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [AccountDiaryController::class, 'PlantDataTableList'])->name('account.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [AccountDiaryController::class, 'plantEdit'])->name('account.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [AccountDiaryController::class, 'plantShow'])->name('account.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [AccountDiaryController::class, 'plantUpdate'])->name('account.diary.plant.update');
    Route::get('diary/material/list/{identifier}', [AccountDiaryController::class, 'MaterialList'])->name('account.diary.material.list');
    Route::post('diary/material/list/{identifier}', [AccountDiaryController::class, 'MaterialDataTableList'])->name('account.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [AccountDiaryController::class, 'MaterialEdit'])->name('account.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [AccountDiaryController::class, 'MaterialShow'])->name('account.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [AccountDiaryController::class, 'MaterialUpdate'])->name('account.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [AccountDiaryController::class, 'DiarySave'])->name('account.diary.save');

    Route::get('diary/subcontractor/list/{identifier}', [AccountDiaryController::class, 'SubcontractorList'])->name('account.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [AccountDiaryController::class, 'subcontractorCreate'])->name('account.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [AccountDiaryController::class, 'SubcontractorStore'])->name('account.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [AccountDiaryController::class, 'SubcontractorDataTableList'])->name('account.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [AccountDiaryController::class, 'subcontractorShow'])->name('account.diary.subcontractor.show');

    Route::get('diary/form/list', [AccountDiaryController::class, 'FormList'])->name('account.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [AccountDiaryController::class, 'formCreate'])->name('account.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [AccountDiaryController::class, 'formStore'])->name('account.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [AccountDiaryController::class, 'formShow'])->name('account.diary.form.show');

    Route::get('diary/minor/plant/list', [AccountDiaryController::class, 'minorPlantList'])->name('account.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date}/{id}/{identifier}', [AccountDiaryController::class, 'minorPlantCreate'])->name('account.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [AccountDiaryController::class, 'minorPlantStore'])->name('account.diary.minor.plant.store');

    Route::post('diary/status/update/', [AccountDiaryController::class, 'DiaryStatusUpdate'])->name('account.diary.status.update');

    // //Invoice routes

    Route::get('invoice/upload', [AccountInvoiceController::class, 'NewUpload'])->name('account.invoice.new.upload');

    Route::get('invoice/upload/list', [AccountInvoiceController::class, 'InvoiceUploadList'])->name('account.invoice.upload.list');

    Route::post('invoice/entering/process/datatable', [AccountInvoiceController::class, 'EnteringProcessDataTableList'])->name('account.invoice.entering.process.datatable.list');

    Route::get('invoice/entering/process/edit/{id}', [AccountInvoiceController::class, 'EditEnteringProcess'])->name('account.invoice.edit.entering.process');

    Route::post('invoice/items', [AccountInvoiceController::class, 'getInvoiceItemById'])->name('account.invoice.item.by.category.id');

    Route::post('invoice/store', [AccountInvoiceController::class, 'store'])->name('account.invoice.store.upload');

    //  //Manage My Detail

    //  Route::get('my-detail/{id}', [AccountUserController::class, 'EditMyDetail'])->name('account.edit.my.detail');

    //  Route::post('my-detail/{id}', [AccountUserController::class, 'UpdateMyDetail'])->name('account.update.my.detail');

    //  Route::get('my-contract/{id}', [AccountUserController::class, 'EditMyContract'])->name('account.edit.my.contract');

    //  Route::post('my-contract/{id}', [AccountUserController::class, 'UpdateMyContract'])->name('account.update.my.contract');

    //   /* User Certificates or Qualifications Management */

    //  Route::get('my-certificates/{id}', [AccountUserController::class, 'EditMyCertificates'])->name('account.edit.my.certificates');

    //   Route::post('user/add-certificates/{id}', [AccountUserController::class, 'InsertCertificate'])->name('account.user.add.certificate');

    //   Route::post('user/edit-certificate/{id}', [AccountUserController::class, 'EditCertificate'])->name('account.user.edit.certificate');

    //   Route::post('user/update-certificate/{id}', [AccountUserController::class, 'UpdateCertificate'])->name('account.user.update.certificate');

    //   Route::post('user/view-attachment', [AccountUserController::class, 'ViewAttachment'])->name('account.user.view.attachment');

    //   Route::post('user/store-attachment', [AccountUserController::class, 'UploadAttachment'])->name('account.user.store.attachment');

    //   Route::post('user/certificate/delete/{id}', [AccountUserController::class, 'DestroyCertificate'])->name('account.user.certificate.delete');

    //   // change  password

    //   Route::get('change/password', [AccountUserController::class, 'ChangePasswordUser'])->name('account.change.password.index');

    //   Route::post('change/password', [AccountUserController::class, 'UpdatePassword'])->name('account.change.password.update');

    //Manage My Detail
    Route::get('my-detail/{id}', [AccountUserController::class, 'EditMyDetail'])->name('account.edit.my.detail');
    Route::post('my-detail/{id}', [AccountUserController::class, 'UpdateMyDetail'])->name('account.update.my.detail');
    Route::get('my-contract/{id}', [AccountUserController::class, 'EditMyContract'])->name('account.edit.my.contract');
    Route::post('my-contract/{id}', [AccountUserController::class, 'UpdateMyContract'])->name('account.update.my.contract');

    // User Certificates or Qualifications Management /
    Route::get('my-certificates/{id}', [AccountUserController::class, 'EditMyCertificates'])->name('account.edit.my.certificates');
    Route::post('user/add-certificates/{id}', [AccountUserController::class, 'InsertCertificate'])->name('account.user.add.certificate');
    Route::post('user/edit-certificate/{id}', [AccountUserController::class, 'EditCertificate'])->name('account.user.edit.certificate');
    Route::post('user/update-certificate/{id}', [AccountUserController::class, 'UpdateCertificate'])->name('account.user.update.certificate');
    Route::post('user/view-attachment', [AccountUserController::class, 'ViewAttachment'])->name('account.user.view.attachment');
    Route::post('user/store-attachment', [AccountUserController::class, 'UploadAttachment'])->name('account.user.store.attachment');
    Route::post('user/certificate/delete/{id}', [AccountUserController::class, 'DestroyCertificate'])->name('account.user.certificate.delete');

     // change  password
     Route::get('change/password', [AccountUserController::class, 'ChangePasswordUser'])->name('account.change.password.index');
     Route::post('change/password', [AccountUserController::class, 'UpdatePassword'])->name('account.change.password.update');

    //Manage Leave route
    // Route::get('leave/list', [AccountLeaveController::class, 'index'])->name('account.leave.list.index');
    Route::get('leave/action/{id}', [AccountLeaveController::class, 'AddleaveAction'])->name('account.leave.user.action');
    // Route::get('leave/view/{id}', [AccountLeaveController::class, 'show'])->name('account.leave.user.show');
    // Route::post('leave/action/{id}', [AccountLeaveController::class, 'InsertleaveAction'])->name('account.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [AccountLeaveController::class, 'LeaveCertificates'])->name('account.leave.user.certificates');

    Route::get('leave/list', [AccountLeaveController::class, 'index'])->name('account.leave.list.index');
    Route::get('leave/add', [AccountLeaveController::class, 'create'])->name('account.leave.user.add');
    Route::post('leave/store', [AccountLeaveController::class, 'store'])->name('account.leave.user.store');
    Route::get('leave/edit/{id}', [AccountLeaveController::class, 'edit'])->name('account.leave.user.edit');
    Route::get('leave/certificate/delete/{id}', [AccountLeaveController::class, 'DestroyCertificate'])->name('account.leave.user.certificate.delete');
    Route::post('leave/update/{id}', [AccountLeaveController::class, 'update'])->name('account.leave.user.update');
    Route::get('leave/view/{id}', [AccountLeaveController::class, 'show'])->name('account.leave.user.show');
    Route::get('leave/delete/{id}', [AccountLeaveController::class, 'delete'])->name('account.leave.delete');
    Route::post('leave/certificates/{id}', [AccountLeaveController::class, 'LeaveCertificates'])->name('account.leave.user.certificates');

    Route::get('leave/export/{id?}', [AccountLeaveController::class, 'exportLeaveExcel'])->name('account.leave.user.export');

    // Route::get('leave/list', [AccountLeaveController::class, 'index'])->name('account.leave.list.index');

    // Route::get('leave/action/{id}', [AccountLeaveController::class, 'AddleaveAction'])->name('account.leave.user.action');

    // Route::get('leave/view/{id}', [AccountLeaveController::class, 'show'])->name('account.leave.user.show');

    Route::post('leave/action/{id}', [AccountLeaveController::class, 'InsertleaveAction'])->name('account.leave.user.insert.action');

    // Route::post('leave/certificates/{id}', [AccountLeaveController::class, 'LeaveCertificates'])->name('account.leave.user.certificates');

    //Timesheet management routes

    Route::get('timesheet/list', [AccountTimesheetController::class, 'index'])->name('account.timesheet.list.index');
    Route::post('timesheet/datatable/list', [AccountTimesheetController::class, 'getTimesheetDataTable'])->name('account.timesheet.datatable.list');
    Route::get('timesheet/add', [AccountTimesheetController::class, 'create'])->name('account.timesheet.user.add');
    Route::post('timesheet/store', [AccountTimesheetController::class, 'store'])->name('account.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [AccountTimesheetController::class, 'edit'])->name('account.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [AccountTimesheetController::class, 'update'])->name('account.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [AccountTimesheetController::class, 'delete'])->name('account.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [AccountTimesheetController::class, 'ShowTimeSheet'])->name('account.timesheet.user.show');
    Route::get('timesheet/office/list', [AccountTimesheetController::class, 'OfficeTimesheet'])->name('account.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [AccountTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('account.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [AccountTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('account.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [AccountTimesheetController::class, 'getOfficeTimeSheetAction'])->name('account.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [AccountTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('account.timesheet.office.save.data');
    Route::get('timesheet/office/week/commencing/{id}', [AccountTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('account.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [AccountTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('account.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [AccountTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('account.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [AccountTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('account.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [AccountTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('account.timesheet.office.update.data');

    Route::get('timesheet/export/{id?}', [AccountTimesheetController::class, 'exportTimesheetExcel'])->name('account.timesheet.user.export');

    // Receipt management routes /
    // Route::get('receipt/list', [AccountReceiptController::class, 'index'])->name('account.receipt.user.list');
    // Route::post('receipt/datatable/list', [AccountReceiptController::class, 'ReceiptDatatableList'])->name('account.receipt.datatable.list');
    // Route::get('receipt/add', [AccountReceiptController::class, 'create'])->name('account.receipt.user.add');
    // Route::post('receipt/save', [AccountReceiptController::class, 'store'])->name('account.receipt.user.save');
    // Route::get('receipt/action/{id}', [AccountReceiptController::class, 'action'])->name('account.receipt.user.action');
    // Route::post('receipt/save/{id}', [AccountReceiptController::class, 'ActionSave'])->name('account.receipt.user.save');
    // Route::get('receipt/show/{id}', [AccountReceiptController::class, 'show'])->name('account.receipt.user.show');

    Route::get('receipt/list', [AccountReceiptController::class, 'index'])->name('account.receipt.user.list');
    Route::post('receipt/datatable/list', [AccountReceiptController::class, 'ReceiptDatatableList'])->name('account.receipt.datatable.list');
    Route::get('receipt/add', [AccountReceiptController::class, 'create'])->name('account.receipt.user.add');
    Route::post('receipt/save', [AccountReceiptController::class, 'store'])->name('account.receipt.user.save');
    Route::get('receipt/show/{id}', [AccountReceiptController::class, 'show'])->name('account.receipt.user.show');
    Route::get('receipt/action/{id}', [AccountReceiptController::class, 'action'])->name('account.receipt.user.action');
    Route::post('receipt/save/{id}', [AccountReceiptController::class, 'ActionSave'])->name('account.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [AccountReceiptController::class, 'exportReceiptExcel'])->name('account.receipt.export');

    Route::get('my-detail/{id}', [AccountUserController::class, 'EditMyDetail'])->name('account.edit.my.detail');
    Route::post('my-detail/{id}', [AccountUserController::class, 'UpdateMyDetail'])->name('account.update.my.detail');
    Route::get('my-hr/{id}', [AccountUserController::class, 'EditMyContract'])->name('account.edit.my.contract');
    Route::post('my-hr/{id}', [AccountUserController::class, 'UpdateMyContract'])->name('account.update.my.contract');
});

