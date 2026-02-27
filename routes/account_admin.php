<?php
use App\Http\Controllers\AccountAdmin\DashboardController as AccountAdminDashboardController;
use App\Http\Controllers\AccountAdmin\UserController as AccountAdminUserController;
use App\Http\Controllers\AccountAdmin\DiaryController as AccountAdminDiaryController;
use App\Http\Controllers\AccountAdmin\DocketController as AccountAdminDocketController;
use App\Http\Controllers\AccountAdmin\LeaveController as AccountAdminLeaveController;
use App\Http\Controllers\AccountAdmin\TimesheetController as AccountAdminTimesheetController;
use App\Http\Controllers\AccountAdmin\InvoiceController as AccountAdminInvoiceController;
use App\Http\Controllers\AccountAdmin\ReceiptController as AccountAdminReceiptController;
use App\Http\Controllers\AccountAdmin\CashFlowController as AccountAdminCashFlowController;
use App\Http\Controllers\AccountAdmin\ExpenseClaimController as AccountAdminExpenseClaimController;
use App\Http\Controllers\AccountAdmin\PaymentRuleController as AccountAdminPaymentRuleController;
use App\Http\Controllers\AccountAdmin\SupplierController as AccountAdminSupplierController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'account-admin','middleware' => ['auth','role:account administrator|Account Administrator']], function() {
    Route::get('dashboard', [AccountAdminDashboardController::class, 'index'])->name('account.admin.dashboard');
    Route::get('logout', [AccountAdminDashboardController::class, 'logout'])->name('account.admin.logout');

    /* User Management*/

    Route::get('my-detail/{id}', [AccountAdminUserController::class, 'EditMyDetail'])->name('account.admin.edit.my.detail');
    Route::post('my-detail/{id}', [AccountAdminUserController::class, 'UpdateMyDetail'])->name('account.admin.update.my.detail');
    Route::get('my-hr/{id}', [AccountAdminUserController::class, 'EditMyContract'])->name('account.admin.edit.my.contract');
    Route::post('my-hr/{id}', [AccountAdminUserController::class, 'UpdateMyContract'])->name('account.admin.update.my.contract');

     /* User Certificates or Qualifications Management */

     Route::get('my-certificates/{id}', [AccountAdminUserController::class, 'EditMyCertificates'])->name('account.admin.edit.my.certificates');
     Route::post('user/add-certificates/{id}', [AccountAdminUserController::class, 'InsertCertificate'])->name('account.admin.user.add.certificate');
     Route::post('user/edit-certificate/{id}', [AccountAdminUserController::class, 'EditCertificate'])->name('account.admin.user.edit.certificate');
     Route::post('user/update-certificate/{id}', [AccountAdminUserController::class, 'UpdateCertificate'])->name('account.admin.user.update.certificate');
     Route::post('user/view-attachment', [AccountAdminUserController::class, 'ViewAttachment'])->name('account.admin.user.view.attachment');
     Route::post('user/store-attachment', [AccountAdminUserController::class, 'UploadAttachment'])->name('account.admin.user.store.attachment');
     Route::post('user/certificate/delete/{id}', [AccountAdminUserController::class, 'DestroyCertificate'])->name('account.admin.user.certificate.delete');

    //Manage Leave route

    // Route::get('leave/list', [AccountAdminLeaveController::class, 'index'])->name('account.admin.leave.list.index');
    // Route::get('leave/action/{id}', [AccountAdminLeaveController::class, 'AddleaveAction'])->name('account.admin.leave.user.action');
    // Route::get('leave/view/{id}', [AccountAdminLeaveController::class, 'show'])->name('account.admin.leave.user.show');
    // Route::post('leave/action/{id}', [AccountAdminLeaveController::class, 'InsertleaveAction'])->name('account.admin.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [AccountAdminLeaveController::class, 'LeaveCertificates'])->name('account.admin.leave.user.certificates');

    
    // Route::get('leave/list', [AccountAdminLeaveController::class, 'index'])->name('account.admin.leave.list.index');
    Route::get('leave/action/{id}', [AccountAdminLeaveController::class, 'AddleaveAction'])->name('account.admin.leave.user.action');
    // Route::get('leave/view/{id}', [AccountAdminLeaveController::class, 'show'])->name('account.admin.leave.user.show');
    Route::post('leave/action/{id}', [AccountAdminLeaveController::class, 'InsertleaveAction'])->name('account.admin.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [AccountAdminLeaveController::class, 'LeaveCertificates'])->name('account.admin.leave.user.certificates');

    Route::get('leave/list', [AccountAdminLeaveController::class, 'index'])->name('account.admin.leave.list.index');

    Route::get('leave/add', [AccountAdminLeaveController::class, 'create'])->name('account.admin.leave.user.add');

    Route::post('leave/store', [AccountAdminLeaveController::class, 'store'])->name('account.admin.leave.user.store');

    Route::get('leave/edit/{id}', [AccountAdminLeaveController::class, 'edit'])->name('account.admin.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [AccountAdminLeaveController::class, 'DestroyCertificate'])->name('account.admin.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [AccountAdminLeaveController::class, 'update'])->name('account.admin.leave.user.update');

    Route::get('leave/view/{id}', [AccountAdminLeaveController::class, 'show'])->name('account.admin.leave.user.show');

    Route::get('leave/delete/{id}', [AccountAdminLeaveController::class, 'delete'])->name('account.admin.leave.delete');

    Route::post('leave/certificates/{id}', [AccountAdminLeaveController::class, 'LeaveCertificates'])->name('account.admin.leave.user.certificates');

    Route::get('leave/export/{id?}', [AccountAdminLeaveController::class, 'exportExcel'])->name('account.admin.leave.user.export');


    //Timesheet management routes
    Route::get('timesheet/list', [AccountAdminTimesheetController::class, 'index'])->name('account.admin.timesheet.list.index');
    Route::post('timesheet/datatable/list', [AccountAdminTimesheetController::class, 'getTimesheetDataTable'])->name('account.admin.timesheet.datatable.list');
    Route::get('timesheet/add', [AccountAdminTimesheetController::class, 'create'])->name('account.admin.timesheet.user.add');
    Route::post('timesheet/store', [AccountAdminTimesheetController::class, 'store'])->name('account.admin.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [AccountAdminTimesheetController::class, 'edit'])->name('account.admin.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [AccountAdminTimesheetController::class, 'update'])->name('account.admin.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [AccountAdminTimesheetController::class, 'delete'])->name('account.admin.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [AccountAdminTimesheetController::class, 'ShowTimeSheet'])->name('account.admin.timesheet.user.show');

    Route::get('timesheet/office/list', [AccountAdminTimesheetController::class, 'OfficeTimesheet'])->name('account.admin.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [AccountAdminTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('account.admin.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [AccountAdminTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('account.admin.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [AccountAdminTimesheetController::class, 'getOfficeTimeSheetAction'])->name('account.admin.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [AccountAdminTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('account.admin.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [AccountAdminTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('account.admin.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [AccountAdminTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('account.admin.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [AccountAdminTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('account.admin.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [AccountAdminTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('account.admin.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [AccountAdminTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('account.admin.timesheet.office.update.data');

    Route::post('/timesheet/payment-status/update', [AccountAdminTimesheetController::class, 'updatePaymentStatus'])->name('account.admin.timesheet.payment.update');

    Route::get('timesheet/export/{id?}', [AccountAdminTimesheetController::class, 'exportExcel'])->name('account.admin.timesheet.user.export');

    /** Receipt management routes */
    // Route::get('receipt/list', [AccountAdminReceiptController::class, 'index'])->name('account.admin.receipt.user.list');
    // Route::post('receipt/datatable/list', [AccountAdminReceiptController::class, 'ReceiptDatatableList'])->name('account.admin.receipt.datatable.list');
    // Route::get('receipt/add', [AccountAdminReceiptController::class, 'create'])->name('account.admin.receipt.user.add');
    // Route::post('receipt/save', [AccountAdminReceiptController::class, 'store'])->name('supervisor,receipt.user.save');
    // Route::get('receipt/show/{id}', [AccountAdminReceiptController::class, 'show'])->name('account.admin.receipt.user.show');

    Route::get('receipt/list', [AccountAdminReceiptController::class, 'index'])->name('account.admin.receipt.user.list');
    Route::post('receipt/datatable/list', [AccountAdminReceiptController::class, 'ReceiptDatatableList'])->name('account.admin.receipt.datatable.list');
    Route::get('receipt/add', [AccountAdminReceiptController::class, 'create'])->name('account.admin.receipt.user.add');
    Route::post('direct/items', [AccountAdminReceiptController::class, 'getItemById'])->name('account.admin.direct.item.by.category.id');
    Route::post('receipt/save', [AccountAdminReceiptController::class, 'store'])->name('account.admin.receipt.user.save');
    Route::get('receipt/show/{id}', [AccountAdminReceiptController::class, 'show'])->name('account.admin.receipt.user.show');
    Route::get('receipt/action/{id}', [AccountAdminReceiptController::class, 'action'])->name('account.admin.receipt.user.action');
    Route::post('receipt/save/{id}', [AccountAdminReceiptController::class, 'ActionSave'])->name('account.admin.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [AccountAdminReceiptController::class, 'exportExcel'])->name('account.admin.receipt.user.export');
    Route::get('/get-receipt-type-cards/{id}', [AccountAdminReceiptController::class, 'getReceiptTypeCards'])->name('account.admin.receipt.user.getReceiptTypeCards');

       /** Expanse Claim Receipt management routes */

    Route::get('expense-claim/list', [AccountAdminExpenseClaimController::class, 'index'])->name('account.admin.expense.claim.list');

    Route::post('expense-claim/datatable/list', [AccountAdminExpenseClaimController::class, 'ReceiptDatatableList'])->name('account.admin.expense.claim.datatable.list');

    Route::get('expense-claim/add', [AccountAdminExpenseClaimController::class, 'create'])->name('account.admin.expense.claim.add');

    Route::post('expense-claim/save', [AccountAdminExpenseClaimController::class, 'store'])->name('account.admin.expense.claim.save');

    Route::get('expense-claim/show/{id}', [AccountAdminExpenseClaimController::class, 'show'])->name('account.admin.expense.claim.show');

    Route::get('expense-claim/get-supplier-options', [AccountAdminExpenseClaimController::class, 'getSupplierOptions'])->name('account.admin.expense.claim.getSupplierOptions');

    Route::get('expense-claim/edit/{id}', [AccountAdminExpenseClaimController::class, 'edit'])->name('account.admin.expense.claim.edit');

    Route::post('expense-claim/update/{id}', [AccountAdminExpenseClaimController::class, 'update'])->name('account.admin.expense.claim.update');

    Route::get('expense-claim/export/{id?}', [AccountAdminExpenseClaimController::class, 'exportExcel'])->name('account.admin.expense.claim.export');

    //Invoice routes
    Route::get('invoice/upload', [AccountAdminInvoiceController::class, 'NewUpload'])->name('account.admin.invoice.new.upload');
    Route::get('invoice/upload/list', [AccountAdminInvoiceController::class, 'InvoiceUploadList'])->name('account.admin.invoice.upload.list');
    Route::post('invoice/entering/process/datatable', [AccountAdminInvoiceController::class, 'EnteringProcessDataTableList'])->name('account.admin.invoice.entering.process.datatable.list');
    Route::get('invoice/entering/process/edit/{id}', [AccountAdminInvoiceController::class, 'EditEnteringProcess'])->name('account.admin.invoice.edit.entering.process');
    Route::post('submit/process/edit/{id}', [AccountAdminInvoiceController::class, 'updateInvoice'])->name('account.admin.invoice.update');
    Route::post('invoice/items', [AccountAdminInvoiceController::class, 'getInvoiceItemById'])->name('account.admin.invoice.item.by.category.id');
    Route::post('invoice/store', [AccountAdminInvoiceController::class, 'store'])->name('account.admin.invoice.store.upload');

    Route::get('invoice/view/{id}', [AccountAdminInvoiceController::class, 'InvoiceView'])->name('account.admin.invoice.view.entering.process');

    Route::get('invoice/get-latest-invoice-value/{invoiceId}', [AccountAdminInvoiceController::class, 'getLatestValue'])->name('account.admin.invoice.getLatestValue');

    Route::get('invoice/export/{id?}', [AccountAdminInvoiceController::class, 'exportExcel'])->name('account.admin.invoice.user.export');
    
    Route::get('docket/list', [AccountAdminDocketController::class, 'index'])->name('account.admin.docket.index');
    Route::get('docket/add', [AccountAdminDocketController::class, 'create'])->name('docket.account.admin.create');
    Route::post('docket/store', [AccountAdminDocketController::class, 'store'])->name('docket.account.admin.store');
    Route::get('docket/edit/{id}', [AccountAdminDocketController::class, 'edit'])->name('docket.account.admin.edit');
    Route::get('docket/view/{id}', [AccountAdminDocketController::class, 'show'])->name('docket.account.admin.view');
    Route::post('docket/update/{id}', [AccountAdminDocketController::class, 'Update'])->name('docket.account.admin.update');
    Route::get('docket/export/{id?}', [AccountAdminDocketController::class, 'exportDocketExcel'])->name('docket.account.admin.export');

    // Manage Supplier
    Route::get('supplier/list', [AccountAdminSupplierController::class, 'index'])->name('account.admin.supplier.list');
    Route::post('supplier/datatable/list', [AccountAdminSupplierController::class, 'SupplierDataTable'])->name('account.admin.supplier.datatable.list');
    Route::get('supplier/create', [AccountAdminSupplierController::class, 'create'])->name('account.admin.supplier.create');
    Route::post('supplier/store', [AccountAdminSupplierController::class, 'store'])->name('account.admin.supplier.store');
    Route::get('supplier/edit/{id}', [AccountAdminSupplierController::class, 'edit'])->name('account.admin.supplier.edit');
    Route::post('supplier/update/{id}', [AccountAdminSupplierController::class, 'update'])->name('account.admin.supplier.update');
    Route::get('supplier/download', [AccountAdminSupplierController::class, 'DownloadSupplier'])->name('account.admin.supplier.download');
    Route::post('supplier/rank/update/', [AccountAdminSupplierController::class, 'SupplierRankUpdate'])->name('account.admin.supplier.rank.update');

    // Diary

    Route::get('diary/list', [AccountAdminDiaryController::class, 'index'])->name('account.admin.diary.list');
    Route::post('diary/datatable/', [AccountAdminDiaryController::class, 'DiaryDatatable'])->name('account.admin.diary.datatable');
    Route::get('diary/add', [AccountAdminDiaryController::class, 'add'])->name('account.admin.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'create'])->name('account.admin.diary.create');
    Route::post('diary/submitted/user', [AccountAdminDiaryController::class, 'getSubmittedUser'])->name('account.admin.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [AccountAdminDiaryController::class, 'labourCreate'])->name('account.admin.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [AccountAdminDiaryController::class, 'labourStore'])->name('account.admin.diary.labour.store');
    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'PlantCreate'])->name('account.admin.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'PlantStore'])->name('account.admin.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'MaterialCreate'])->name('account.admin.diary.material.create');
    Route::post('diary/material/get-product-by-category', [AccountAdminDiaryController::class, 'getProductsByCategory'])->name('get-products-withCategory');
   Route::get('payment/rule/list', [AccountAdminPaymentRuleController::class, 'index'])->name('account.admin.payment.rule.list');
    Route::post('payment/rule/datatable/list', [AccountAdminPaymentRuleController::class, 'PaymentRuleDataTable'])->name('account.admin.payment.rule.datatable.list');
    Route::get('payment/rule/create', [AccountAdminPaymentRuleController::class, 'create'])->name('account.admin.payment.rule.create');
    Route::post('payment/rule/store', [AccountAdminPaymentRuleController::class, 'store'])->name('account.admin.payment.rule.store');
    Route::get('payment/rule/edit/{id}', [AccountAdminPaymentRuleController::class, 'edit'])->name('account.admin.payment.rule.edit');
    Route::post('payment/rule/update/{id}', [AccountAdminPaymentRuleController::class, 'update'])->name('account.admin.payment.rule.update');
    Route::post('payment/rule/delete/document/{id}', [AccountAdminPaymentRuleController::class, 'DeleteDocument'])->name('account.admin.payment.rule.document');
    Route::get('payment/rule/download', [AccountAdminPaymentRuleController::class, 'DownloadPaymentRule'])->name('account.admin.payment.rule.download');
    Route::get('payment/rule/view/{id}', [AccountAdminPaymentRuleController::class, 'view'])->name('account.admin.payment.rule.view');
    Route::delete('payment/rule/delete/{id}', [AccountAdminPaymentRuleController::class, 'destroy'])->name('account.admin.payment.rule.delete');
    Route::get('payment/rule/export/{id?}', [AccountAdminPaymentRuleController::class, 'exportExcel'])->name('account.admin.payment.rule.export');

    Route::post('diary/material/store/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MaterialStore'])->name('account.admin.diary.material.store');
    Route::get('diary/labour/list/{type}/{identifier}', [AccountAdminDiaryController::class, 'LabourList'])->name('account.admin.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [AccountAdminDiaryController::class, 'LabourDataTableList'])->name('account.admin.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [AccountAdminDiaryController::class, 'labourEdit'])->name('account.admin.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [AccountAdminDiaryController::class, 'labourShow'])->name('account.admin.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [AccountAdminDiaryController::class, 'labourUpdate'])->name('account.admin.diary.labour.update');
    Route::get('diary/plant/list/{identifier}', [AccountAdminDiaryController::class, 'PlantList'])->name('account.admin.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [AccountAdminDiaryController::class, 'PlantDataTableList'])->name('account.admin.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'plantEdit'])->name('account.admin.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'plantShow'])->name('account.admin.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'plantUpdate'])->name('account.admin.diary.plant.update');
    Route::get('diary/material/list/{identifier}', [AccountAdminDiaryController::class, 'MaterialList'])->name('account.admin.diary.material.list');
    Route::post('diary/material/list/{identifier}', [AccountAdminDiaryController::class, 'MaterialDataTableList'])->name('account.admin.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MaterialEdit'])->name('account.admin.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MaterialShow'])->name('account.admin.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MaterialUpdate'])->name('account.admin.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'DiarySave'])->name('account.admin.diary.save');

    Route::get('diary/subcontractor/list/{identifier}', [AccountAdminDiaryController::class, 'SubcontractorList'])->name('account.admin.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'subcontractorCreate'])->name('account.admin.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'SubcontractorStore'])->name('account.admin.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [AccountAdminDiaryController::class, 'SubcontractorDataTableList'])->name('account.admin.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'subcontractorShow'])->name('account.admin.diary.subcontractor.show');

    Route::get('diary/form/list', [AccountAdminDiaryController::class, 'FormList'])->name('account.admin.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'formCreate'])->name('account.admin.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'formStore'])->name('account.admin.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'formShow'])->name('account.admin.diary.form.show');

    Route::get('diary/minor/plant/list', [AccountAdminDiaryController::class, 'minorPlantList'])->name('account.admin.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'minorPlantCreate'])->name('account.admin.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'minorPlantStore'])->name('account.admin.diary.minor.plant.store');
    
    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MinorPlantEdit'])->name('account.admin.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [AccountAdminDiaryController::class, 'MinorPlantShow'])->name('account.admin.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [AccountAdminDiaryController::class, 'MinorPlantUpdate'])->name('account.admin.diary.minor.plant.update');

    Route::post('diary/status/update/', [AccountAdminDiaryController::class, 'DiaryStatusUpdate'])->name('account.admin.diary.status.update');

    Route::post('diary/status/update/', [AccountAdminDiaryController::class, 'DiaryStatusUpdate'])->name('account.admin.diary.status.update');

       // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [AccountAdminCashFlowController::class, 'InvoiceList'])->name('account.admin.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [AccountAdminCashFlowController::class, 'RecipetList'])->name('account.admin.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [AccountAdminCashFlowController::class, 'DebitList'])->name('account.admin.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [AccountAdminCashFlowController::class, 'ShowSpendMoneyList'])->name('account.admin.show.spend.money.list');


    // change  password
    Route::get('change/password', [AccountAdminUserController::class, 'ChangePasswordUser'])->name('account.admin.change.password.index');
    Route::post('change/password', [AccountAdminUserController::class, 'UpdatePassword'])->name('account.admin.change.password.update');
    
});
