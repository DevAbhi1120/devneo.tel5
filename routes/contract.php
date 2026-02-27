<?php
use App\Http\Controllers\Contract\DashboardController as ContractDashboardController;
use App\Http\Controllers\Contract\UserController as ContractUserController;
use App\Http\Controllers\Contract\LeaveController as ContractLeaveController;
use App\Http\Controllers\Contract\FieldFormController as ContractFieldFormController;
use App\Http\Controllers\Contract\TimesheetController as ContractTimesheetController;
use App\Http\Controllers\Contract\ReceiptController as ContractReceiptController;
use App\Http\Controllers\Contract\DiaryController as ContractDiaryController;
use App\Http\Controllers\Contract\DocketController as ContractDocketController;
use App\Http\Controllers\Contract\SubContractorController as ContractSubContractorController;
use App\Http\Controllers\Contract\UserPaymentFrequencyController as ContractUserPaymentFrequencyController;
use App\Http\Controllers\Contract\SupplierController as ContractSupplierController;
use App\Http\Controllers\Contract\AssetController as ContractAssetController;
use App\Http\Controllers\Contract\CashFlowController as ContractCashFlowController;
use App\Http\Controllers\Contract\ClientController as ContractClientController;

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'contract','middleware' => ['auth','role:contract administrator|Contract Administrator']], function() {
    Route::get('dashboard', [ContractDashboardController::class, 'index'])->name('contract.dashboard');
    Route::get('logout', [ContractDashboardController::class, 'logout'])->name('contract.logout');

    /* User Management*/

    Route::get('my-detail/{id}', [ContractUserController::class, 'EditMyDetail'])->name('contract.edit.my.detail');
    Route::post('my-detail/{id}', [ContractUserController::class, 'UpdateMyDetail'])->name('contract.update.my.detail');
    Route::get('my-contract/{id}', [ContractUserController::class, 'EditMyContract'])->name('contract.edit.my.contract');
    Route::post('my-contract/{id}', [ContractUserController::class, 'UpdateMyContract'])->name('contract.update.my.contract');

     /* User Certificates or Qualifications Management */


     Route::get('my-certificates/{id}', [ContractUserController::class, 'EditMyCertificates'])->name('contract.edit.my.certificates');
     Route::post('user/add-certificates', [ContractUserController::class, 'InsertCertificate'])->name('contract.user.add.certificate');
     Route::post('user/edit-certificate/{id}', [ContractUserController::class, 'EditCertificate'])->name('contract.user.edit.certificate');
     Route::post('user/update-certificate/{id}', [ContractUserController::class, 'UpdateCertificate'])->name('contract.user.update.certificate');
     Route::post('user/view-attachment', [ContractUserController::class, 'ViewAttachment'])->name('contract.user.view.attachment');
     Route::post('user/store-attachment', [ContractUserController::class, 'UploadAttachment'])->name('contract.user.store.attachment');
     Route::post('user/certificate/delete/{id}', [ContractUserController::class, 'DestroyCertificate'])->name('contract.user.certificate.delete');

     Route::post('user/add-profile-certificates/{id}', [ContractUserController::class, 'InsertProfileCertificate'])->name('contract.user.add.profile.certificate');
    // new getUserCertificateTitleList
    Route::post('user/certificate/title/list', [ContractUserController::class, 'getUserCertificateTitleList'])->name('contract.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [ContractUserController::class, 'UserCertificateTitleCreate'])->name('contract.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [ContractUserController::class, 'UserCertificateTitleEdit'])->name('contract.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [ContractUserController::class, 'UserCertificateTitleUpdate'])->name('contract.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [ContractUserController::class, 'UserCertificateTitleDelete'])->name('contract.user.title.certificate.delete');

    Route::post('user/employment/type/list', [ContractUserController::class, 'getUserEmploymentTypeList'])->name('contract.user.employment.type.list');
    Route::post('user/employment/type/create', [ContractUserController::class, 'UserEmploymentTypeCreate'])->name('contract.user.employment.type.create');
    Route::get('user/employment/type/{id}', [ContractUserController::class, 'UserEmploymentTypeEdit'])->name('contract.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [ContractUserController::class, 'UserEmploymentTypeUpdate'])->name('contract.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [ContractUserController::class, 'UserEmploymentTypeDelete'])->name('contract.user.employment.type.delete');

    Route::get('user/list', [ContractUserController::class, 'index'])->name('contract.user.index');
    Route::get('user/add', [ContractUserController::class, 'create'])->name('contract.user.create');
    Route::post('user/store', [ContractUserController::class, 'store'])->name('contract.user.store');
    Route::get('user/edit/{id}', [ContractUserController::class, 'edit'])->name('contract.user.edit');
    Route::post('user/update/{id}', [ContractUserController::class, 'update'])->name('contract.user.update');
    Route::get('user/delete/{id}', [ContractUserController::class, 'destroy'])->name('contract.user.delete');


    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [ContractUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('contract.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [ContractUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('contract.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [ContractUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('contract.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [ContractUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('contract.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [ContractUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('contract.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [ContractTimesheetController::class, 'getUserTimeSheetList'])->name('contract.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [ContractTimesheetController::class, 'UserTimeSheetCreate'])->name('contract.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [ContractTimesheetController::class, 'UserTimeSheetEdit'])->name('contract.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [ContractTimesheetController::class, 'UserTimeSheetUpdate'])->name('contract.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [ContractTimesheetController::class, 'UserTimeSheetDelete'])->name('contract.user.timesheet.required.delete');

    Route::get('/admin/timesheets/export/{id?}', [ContractTimesheetController::class, 'exportExcel'])->name('contract.timesheets.export');
    /** Manage Leave route */

    // Route::get('leave/list', [ContractLeaveController::class, 'index'])->name('contract.leave.list.index');
    Route::get('leave/action/{id}', [ContractLeaveController::class, 'AddleaveAction'])->name('contract.leave.user.action');
    // Route::get('leave/view/{id}', [ContractLeaveController::class, 'show'])->name('contract.leave.user.show');
    // Route::post('leave/action/{id}', [ContractLeaveController::class, 'InsertleaveAction'])->name('contract.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [ContractLeaveController::class, 'LeaveCertificates'])->name('contract.leave.user.certificates');

    Route::get('leave/list', [ContractLeaveController::class, 'index'])->name('contract.leave.list.index');

    Route::get('leave/add', [ContractLeaveController::class, 'create'])->name('contract.leave.user.add');

    Route::post('leave/store', [ContractLeaveController::class, 'store'])->name('contract.leave.user.store');

    Route::get('leave/edit/{id}', [ContractLeaveController::class, 'edit'])->name('contract.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [ContractLeaveController::class, 'DestroyCertificate'])->name('contract.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [ContractLeaveController::class, 'update'])->name('contract.leave.user.update');

    Route::get('leave/view/{id}', [ContractLeaveController::class, 'show'])->name('contract.leave.user.show');

    Route::get('leave/delete/{id}', [ContractLeaveController::class, 'delete'])->name('contract.leave.delete');

    Route::post('leave/certificates/{id}', [ContractLeaveController::class, 'LeaveCertificates'])->name('contract.leave.user.certificates');

    Route::get('leave/export/{id?}', [ContractLeaveController::class, 'exportExcel'])->name('contract.leave.user.export');


    //Timesheet management routes
    Route::get('timesheet/list', [ContractTimesheetController::class, 'index'])->name('contract.timesheet.list.index');
    Route::post('timesheet/datatable/list', [ContractTimesheetController::class, 'getTimesheetDataTable'])->name('contract.timesheet.datatable.list');
    Route::get('timesheet/add', [ContractTimesheetController::class, 'create'])->name('contract.timesheet.user.add');
    Route::post('timesheet/store', [ContractTimesheetController::class, 'store'])->name('contract.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [ContractTimesheetController::class, 'edit'])->name('contract.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [ContractTimesheetController::class, 'update'])->name('contract.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [ContractTimesheetController::class, 'delete'])->name('contract.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [ContractTimesheetController::class, 'ShowTimeSheet'])->name('contract.timesheet.user.show');

    Route::get('timesheet/office/list', [ContractTimesheetController::class, 'OfficeTimesheet'])->name('contract.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [ContractTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('contract.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [ContractTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('contract.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [ContractTimesheetController::class, 'getOfficeTimeSheetAction'])->name('contract.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [ContractTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('contract.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [ContractTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('contract.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [ContractTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('contract.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [ContractTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('contract.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [ContractTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('contract.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [ContractTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('contract.timesheet.office.update.data');

    /** Receipt management routes */
    Route::get('receipt/list', [ContractReceiptController::class, 'index'])->name('contract.receipt.user.list');
    Route::post('receipt/datatable/list', [ContractReceiptController::class, 'ReceiptDatatableList'])->name('contract.receipt.datatable.list');
    Route::get('receipt/add', [ContractReceiptController::class, 'create'])->name('contract.receipt.user.add');
    Route::post('receipt/save', [ContractReceiptController::class, 'store'])->name('contract.receipt.user.save');
    Route::get('receipt/show/{id}', [ContractReceiptController::class, 'show'])->name('contract.receipt.user.show');
    Route::get('receipt/action/{id}', [ContractReceiptController::class, 'action'])->name('contract.receipt.user.action');
    Route::post('receipt/save/{id}', [ContractReceiptController::class, 'ActionSave'])->name('contract.receipt.user.ActionSave');
    Route::get('/get-receipt-type-cards/{id}', [ContractReceiptController::class, 'getReceiptTypeCards'])->name('contract.receipt.user.getReceiptTypeCards');
    Route::get('receipt/export/{id?}', [ContractReceiptController::class, 'exportExcel'])->name('contract.receipt.user.export');

     /** Daily Diary Entry Management routes */

    Route::get('diary/list', [ContractDiaryController::class, 'index'])->name('contract.diary.list');
    Route::post('diary/datatable/', [ContractDiaryController::class, 'DiaryDatatable'])->name('contract.diary.datatable');

    Route::get('diary/add', [ContractDiaryController::class, 'add'])->name('contract.diary.add');
    Route::get('diary/create/{date}/{id}/{identifier}', [ContractDiaryController::class, 'create'])->name('contract.diary.create');
    Route::post('diary/submitted/user', [ContractDiaryController::class, 'getSubmittedUser'])->name('contract.diary.submitted.user');
    Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [ContractDiaryController::class, 'labourCreate'])->name('contract.diary.labour.create');
    Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [ContractDiaryController::class, 'labourStore'])->name('contract.diary.labour.store');
    Route::get('diary/labour/get-labour-neo-latest-record', [ContractDiaryController::class, 'getLabourNeoLatestRecord'])->name('contract.diary.labour.getLabourNeoLatestRecord');

    Route::get('diary/labour/get-labour-hire-latest-record', [ContractDiaryController::class, 'getLabourHireLatestRecord'])->name('contract.diary.labour.getLabourHireLatestRecord');

    Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'PlantCreate'])->name('contract.diary.plant.create');
    Route::post('diary/plant/store/{date}/{id}/{identifier}', [ContractDiaryController::class, 'PlantStore'])->name('contract.diary.plant.store');
    Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'MaterialCreate'])->name('contract.diary.material.create');

    Route::post('diary/material/get-product-by-category', [ContractDiaryController::class, 'getProductsByCategory'])->name('get-contract-products-withCategory');

    Route::post('diary/material/store/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MaterialStore'])->name('contract.diary.material.store');

    Route::get('diary/labour/get-material-latest-record', [ContractDiaryController::class, 'getMaterialLatestRecord'])->name('contract.diary.material.getMaterialLatestRecord');

    Route::get('diary/labour/get-dry-plant-latest-record', [ContractDiaryController::class, 'getDryPlantLatestRecord'])->name('contract.diary.dry.plant.getDryPlantLatestRecord');


    Route::get('diary/labour/list/{type}/{identifier}', [ContractDiaryController::class, 'LabourList'])->name('contract.diary.labour.list');
    Route::post('diary/labour/list/{type}/{identifier}', [ContractDiaryController::class, 'LabourDataTableList'])->name('contract.diary.labour.datatable.list');
    Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [ContractDiaryController::class, 'labourEdit'])->name('contract.diary.labour.edit');
    Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [ContractDiaryController::class, 'labourShow'])->name('contract.diary.labour.show');
    Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [ContractDiaryController::class, 'labourUpdate'])->name('contract.diary.labour.update');


    Route::get('diary/plant/list/{identifier}', [ContractDiaryController::class, 'PlantList'])->name('contract.diary.plant.list');
    Route::post('diary/plant/list/{identifier}', [ContractDiaryController::class, 'PlantDataTableList'])->name('contract.diary.plant.datatable.list');
    Route::get('diary/plant/edit/{date}/{id}/{identifier}', [ContractDiaryController::class, 'plantEdit'])->name('contract.diary.plant.edit');
    Route::get('diary/plant/show/{date}/{id}/{identifier}', [ContractDiaryController::class, 'plantShow'])->name('contract.diary.plant.show');
    Route::post('diary/plant/update/{date}/{id}/{identifier}', [ContractDiaryController::class, 'plantUpdate'])->name('contract.diary.plant.update');

    Route::get('diary/material/list/{identifier}', [ContractDiaryController::class, 'MaterialList'])->name('contract.diary.material.list');
    Route::post('diary/material/list/{identifier}', [ContractDiaryController::class, 'MaterialDataTableList'])->name('contract.diary.material.datatable.list');
    Route::get('diary/material/edit/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MaterialEdit'])->name('contract.diary.material.edit');
    Route::get('diary/material/show/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MaterialShow'])->name('contract.diary.material.show');
    Route::post('diary/material/update/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MaterialUpdate'])->name('contract.diary.material.update');
    Route::post('diary/submit/{date}/{id}/{identifier}', [ContractDiaryController::class, 'DiarySave'])->name('contract.diary.save');
    Route::post('diary/action/{date}/{id}/{identifier}', [ContractDiaryController::class, 'DiaryAction'])->name('contract.diary.action');


    Route::get('diary/subcontractor/list/{identifier}', [ContractDiaryController::class, 'SubcontractorList'])->name('contract.diary.subcontractor.list');
    Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'subcontractorCreate'])->name('contract.diary.subcontractor.create');
    Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [ContractDiaryController::class, 'SubcontractorStore'])->name('contract.diary.subcontractor.store');
    Route::post('diary/subcontractor/list/{identifier}', [ContractDiaryController::class, 'SubcontractorDataTableList'])->name('contract.diary.subcontractor.datatable.list');
    Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [ContractDiaryController::class, 'subcontractorShow'])->name('contract.diary.subcontractor.show');

    Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'subcontractorEdit'])->name('contract.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date}/{id}/{identifier}', [ContractDiaryController::class, 'SubcontractorUpdate'])->name('contract.diary.subcontractor.update');


    Route::get('diary/get-subcontractor-latest-record', [ContractDiaryController::class, 'getSubcontractorLatestRecord'])->name('contract.diary.subcontractor.getSubcontractorLatestRecord');

    Route::get('diary/form/list', [ContractDiaryController::class, 'FormList'])->name('contract.diary.form.list');
    Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'formCreate'])->name('contract.diary.form.create');
    Route::post('diary/form/store/{date}/{id}/{identifier}', [ContractDiaryController::class, 'formStore'])->name('contract.diary.form.store');
     Route::get('diary/form/show/{date}/{id}/{identifier}', [ContractDiaryController::class, 'formShow'])->name('contract.diary.form.show');

    Route::get('diary/minor/plant/list', [ContractDiaryController::class, 'minorPlantList'])->name('contract.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'minorPlantCreate'])->name('contract.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [ContractDiaryController::class, 'minorPlantStore'])->name('contract.diary.minor.plant.store');

    Route::get('diary/form/show/{date}/{id}/{identifier}', [ContractDiaryController::class, 'formShow'])->name('contract.diary.form.show');

    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MinorPlantEdit'])->name('contract.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [ContractDiaryController::class, 'MinorPlantShow'])->name('contract.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [ContractDiaryController::class, 'MinorPlantUpdate'])->name('contract.diary.minor.plant.update');

    Route::post('diary/status/update/', [ContractDiaryController::class, 'DiaryStatusUpdate'])->name('contract.diary.status.update');

      //  Dockets list
      Route::get('docket/list', [ContractDocketController::class, 'index'])->name('contract.docket.index');
      Route::get('docket/add', [ContractDocketController::class, 'create'])->name('docket.contract.create');
      Route::post('docket/store', [ContractDocketController::class, 'store'])->name('docket.contract.store');
      Route::get('docket/edit/{id}', [ContractDocketController::class, 'edit'])->name('docket.contract.edit');
      Route::get('docket/view/{id}', [ContractDocketController::class, 'show'])->name('docket.contract.view');
      Route::post('docket/update/{id}', [ContractDocketController::class, 'Update'])->name('docket.contract.update');
      Route::get('docket/export/{id?}', [ContractDocketController::class, 'exportDocketExcel'])->name('docket.contract.export');

      // Sub contractor list
     Route::get('subcontractor/list', [ContractSubContractorController::class, 'index'])->name('contract.subcontractor.index');
     Route::get('subcontractor/add', [ContractSubContractorController::class, 'create'])->name('subcontractor.contract.create');
     Route::post('subcontractor/store', [ContractSubContractorController::class, 'store'])->name('subcontractor.contract.store');
     Route::get('subcontractor/edit/{id}', [ContractSubContractorController::class, 'edit'])->name('subcontractor.contract.edit');
     Route::get('subcontractor/view/{id}', [ContractSubContractorController::class, 'show'])->name('subcontractor.contract.view');
     Route::get('subcontractor/delete/{id}', [ContractSubContractorController::class, 'delete'])->name('subcontractor.contract.delete');
     Route::post('subcontractor/update/{id}', [ContractSubContractorController::class, 'Update'])->name('subcontractor.contract.update');
     Route::get('subcontractor/export/{id?}', [ContractSubContractorController::class, 'DownloadSubcontractorList'])->name('subcontractor.contract.export');

     // Change  password
    Route::get('change/password', [ContractUserController::class, 'ChangePasswordUser'])->name('contract.change.password.index');
    Route::post('change/password', [ContractUserController::class, 'UpdatePassword'])->name('contract.change.password.update');

    // Manage Supplier
    Route::get('supplier/list', [ContractSupplierController::class, 'index'])->name('contract.supplier.list');
    Route::post('supplier/datatable/list', [ContractSupplierController::class, 'SupplierDataTable'])->name('contract.supplier.datatable.list');
    Route::get('supplier/create', [ContractSupplierController::class, 'create'])->name('contract.supplier.create');
    Route::post('supplier/store', [ContractSupplierController::class, 'store'])->name('contract.supplier.store');
    Route::get('supplier/edit/{id}', [ContractSupplierController::class, 'edit'])->name('contract.supplier.edit');
    Route::post('supplier/update/{id}', [ContractSupplierController::class, 'update'])->name('contract.supplier.update');
    Route::get('supplier/download', [ContractSupplierController::class, 'DownloadSupplier'])->name('contract.supplier.download');
    Route::post('supplier/rank/update/', [ContractSupplierController::class, 'SupplierRankUpdate'])->name('contract.supplier.rank.update');

    // Manage Asset
    Route::get('asset/list', [ContractAssetController::class, 'index'])->name('contract.asset.list');
    Route::post('asset/datatable/list', [ContractAssetController::class, 'AssetDataTable'])->name('contract.asset.datatable.list');
    Route::get('asset/capacity', [ContractAssetController::class, 'getCapacityList'])->name('contract.capacity.list');
    Route::get('asset/create', [ContractAssetController::class, 'create'])->name('contract.asset.create');
    Route::post('asset/store', [ContractAssetController::class, 'store'])->name('contract.asset.store');
    Route::get('asset/edit/{id}', [ContractAssetController::class, 'edit'])->name('contract.asset.edit');
    Route::post('asset/update/{id}', [ContractAssetController::class, 'update'])->name('contract.asset.update');
    Route::post('asset/delete/document/{id}', [ContractAssetController::class, 'DeleteDocument'])->name('contract.asset.document');
    Route::get('asset/download', [ContractAssetController::class, 'DownloadAsset'])->name('contract.asset.download');

     // cashflow work
    //INVOICE
    Route::get('invoice/summary/list', [ContractCashFlowController::class, 'InvoiceList'])->name('contract.invoice.summary');

    // RECIPET
    Route::get('recipet/summary/list', [ContractCashFlowController::class, 'RecipetList'])->name('contract.recipet.summary');

    //DRICT DEBIT
    Route::get('direct/debit/datatable/list', [ContractCashFlowController::class, 'DebitList'])->name('contract.debit.list');
    //Spend Money
    Route::get('spend/money/datatable/list', [ContractCashFlowController::class, 'ShowSpendMoneyList'])->name('contract.show.spend.money.list');


    Route::get('client/list', [ContractClientController::class, 'index'])->name('contract.client.index');


    Route::get('field-form/list', [ContractFieldFormController::class, 'getdocument'])->name('contract.document.user.list');
    Route::post('field-form/datatable/list', [ContractFieldFormController::class, 'DocumentDatatableList'])->name('contract.document.datatable.list');
    Route::get('field-form/add', [ContractFieldFormController::class, 'addDocument'])->name('contract.document.user.add');
    Route::post('field-form/store', [ContractFieldFormController::class, 'DocumentStore'])->name('contract.document.user.store');
    Route::get('field-form/edit/{id}', [ContractFieldFormController::class, 'editDocument'])->name('contract.document.user.edit');
    Route::post('field-form/delete/file/{id}', [ContractFieldFormController::class, 'DestroyCertificate'])->name('contract.document.user.file.delete');
    Route::post('field-form/update/{id}', [ContractFieldFormController::class, 'DocumentUpdate'])->name('contract.document.user.update');
});
