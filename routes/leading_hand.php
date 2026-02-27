<?php
use App\Http\Controllers\Leading\DashboardController as LeadingDashboardController;
use App\Http\Controllers\Leading\UserController as LeadingUserController;
use App\Http\Controllers\Leading\FieldFormController as LeadingFieldFormController;
use App\Http\Controllers\Leading\LeaveController as LeadingLeaveController;
use App\Http\Controllers\Leading\TimesheetController as LeadingTimesheetController;
use App\Http\Controllers\Leading\ReceiptController as LeadingReceiptController;
use App\Http\Controllers\Leading\DiaryController as LeadingDiaryController;
use App\Http\Controllers\Leading\DocketController as LeadingDocketController;
use App\Http\Controllers\Leading\SubContractorController as LeadingSubContractorController;
use App\Http\Controllers\Leading\UserPaymentFrequencyController as LeadingUserPaymentFrequencyController;
use App\Http\Controllers\Leading\SupplierController as LeadingSupplierController;
use App\Http\Controllers\Leading\AssetController as LeadingAssetController;
use Illuminate\Support\Facades\Route;

// Leading routes

Route::group(['prefix' => 'leading-hand','middleware' => ['auth','role:leading hand|Leading Hand']], function() {
    Route::get('dashboard', [LeadingDashboardController::class, 'index'])->name('leading.dashboard');
    Route::get('logout', [LeadingDashboardController::class, 'logout'])->name('leading.logout');

    /* User Management*/

    Route::get('my-detail/{id}', [LeadingUserController::class, 'EditMyDetail'])->name('leading.edit.my.detail');
    Route::post('my-detail/{id}', [LeadingUserController::class, 'UpdateMyDetail'])->name('leading.update.my.detail');
    Route::get('my-contract/{id}', [LeadingUserController::class, 'EditMyContract'])->name('leading.edit.my.contract');
    Route::post('my-contract/{id}', [LeadingUserController::class, 'UpdateMyContract'])->name('leading.update.my.contract');

     /* User Certificates or Qualifications Management */

     Route::get('my-certificates/{id}', [LeadingUserController::class, 'EditMyCertificates'])->name('leading.edit.my.certificates');
     Route::post('user/add-certificates', [LeadingUserController::class, 'InsertCertificate'])->name('leading.user.add.certificate');
     Route::post('user/edit-certificate/{id}', [LeadingUserController::class, 'EditCertificate'])->name('leading.user.edit.certificate');
     Route::post('user/update-certificate/{id}', [LeadingUserController::class, 'UpdateCertificate'])->name('leading.user.update.certificate');
     Route::post('user/view-attachment', [LeadingUserController::class, 'ViewAttachment'])->name('leading.user.view.attachment');
     Route::post('user/store-attachment', [LeadingUserController::class, 'UploadAttachment'])->name('leading.user.store.attachment');
     Route::post('user/certificate/delete/{id}', [LeadingUserController::class, 'DestroyCertificate'])->name('leading.user.certificate.delete');

     Route::post('user/add-profile-certificates/{id}', [LeadingUserController::class, 'InsertProfileCertificate'])->name('leading.user.add.profile.certificate');
     // new getUserCertificateTitleList
    Route::post('user/certificate/title/list', [LeadingUserController::class, 'getUserCertificateTitleList'])->name('leading.user.configuration.title.certificate.list');
    Route::post('user/certificate/title/create', [LeadingUserController::class, 'UserCertificateTitleCreate'])->name('leading.user.title.certificate.create');
    Route::get('user/certificate/title/{id}', [LeadingUserController::class, 'UserCertificateTitleEdit'])->name('leading.user.title.certificate.edit');
    Route::post('user/certificate/title/{id}', [LeadingUserController::class, 'UserCertificateTitleUpdate'])->name('leading.user.title.certificate.update');
    Route::get('user/certificate/delete/title/{id}', [LeadingUserController::class, 'UserCertificateTitleDelete'])->name('leading.user.title.certificate.delete');

    Route::post('user/employment/type/list', [LeadingUserController::class, 'getUserEmploymentTypeList'])->name('leading.user.employment.type.list');
    Route::post('user/employment/type/create', [LeadingUserController::class, 'UserEmploymentTypeCreate'])->name('leading.user.employment.type.create');
    Route::get('user/employment/type/{id}', [LeadingUserController::class, 'UserEmploymentTypeEdit'])->name('leading.user.employment.type.edit');
    Route::post('user/employment/type/{id}', [LeadingUserController::class, 'UserEmploymentTypeUpdate'])->name('leading.user.employment.type.update');
    Route::get('user/employment/delete/type/{id}', [LeadingUserController::class, 'UserEmploymentTypeDelete'])->name('leading.user.employment.type.delete');

    Route::get('user/list', [LeadingUserController::class, 'index'])->name('leading.user.index');
    Route::get('user/add', [LeadingUserController::class, 'create'])->name('leading.user.create');
    Route::post('user/store', [LeadingUserController::class, 'store'])->name('leading.user.store');
    Route::get('user/edit/{id}', [LeadingUserController::class, 'edit'])->name('leading.user.edit');
    Route::post('user/update/{id}', [LeadingUserController::class, 'update'])->name('leading.user.update');
    Route::get('user/delete/{id}', [LeadingUserController::class, 'destroy'])->name('leading.user.delete');



    //new add payment and time sheet employment type
    Route::post('user/payment/frequency/list', [LeadingUserPaymentFrequencyController::class, 'getUserPaymentFrequencyList'])->name('leading.user.payment.frequency.list');
    Route::post('user/payment/frequency/create', [LeadingUserPaymentFrequencyController::class, 'UserPaymentFrequencyCreate'])->name('leading.user.payment.frequency.create');
    Route::get('user/payment/frequency/{id}', [LeadingUserPaymentFrequencyController::class, 'UserPaymentFrequencyEdit'])->name('leading.user.payment.frequency.edit');
    Route::post('user/payment/frequency/{id}', [LeadingUserPaymentFrequencyController::class, 'UserPaymentFrequencyUpdate'])->name('leading.user.payment.frequency.update');
    Route::get('user/payment/frequency/delete/{id}', [LeadingUserPaymentFrequencyController::class, 'UserPaymentFrequencyDelete'])->name('leading.user.payment.frequency.delete');

    Route::post('user/timesheet/required/list', [LeadingTimesheetController::class, 'getUserTimeSheetList'])->name('leading.user.timesheet.required.list');
    Route::post('user/timesheet/required/create', [LeadingTimesheetController::class, 'UserTimeSheetCreate'])->name('leading.user.timesheet.required.create');
    Route::get('user/timesheet/required/{id}', [LeadingTimesheetController::class, 'UserTimeSheetEdit'])->name('leading.user.timesheet.required.edit');
    Route::post('user/timesheet/required/{id}', [LeadingTimesheetController::class, 'UserTimeSheetUpdate'])->name('leading.user.timesheet.required.update');
    Route::get('user/timesheet/required/delete/{id}', [LeadingTimesheetController::class, 'UserTimeSheetDelete'])->name('leading.user.timesheet.required.delete');
    Route::get('/admin/timesheets/export/{id?}', [LeadingTimesheetController::class, 'exportExcel'])->name('leading.timesheets.export');

    //Manage Leave route

    // Route::get('leave/list', [LeadingLeaveController::class, 'index'])->name('leading.leave.list.index');
    Route::get('leave/action/{id}', [LeadingLeaveController::class, 'AddleaveAction'])->name('leading.leave.user.action');
    // Route::get('leave/view/{id}', [LeadingLeaveController::class, 'show'])->name('leading.leave.user.show');
    Route::post('leave/action/{id}', [LeadingLeaveController::class, 'InsertleaveAction'])->name('leading.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [LeadingLeaveController::class, 'LeaveCertificates'])->name('leading.leave.user.certificates');

    Route::get('leave/list', [LeadingLeaveController::class, 'index'])->name('leading.leave.list.index');

    Route::get('leave/add', [LeadingLeaveController::class, 'create'])->name('leading.leave.user.add');

    Route::post('leave/store', [LeadingLeaveController::class, 'store'])->name('leading.leave.user.store');

    Route::get('leave/edit/{id}', [LeadingLeaveController::class, 'edit'])->name('leading.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [LeadingLeaveController::class, 'DestroyCertificate'])->name('leading.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [LeadingLeaveController::class, 'update'])->name('leading.leave.user.update');

    Route::get('leave/view/{id}', [LeadingLeaveController::class, 'show'])->name('leading.leave.user.show');

    Route::get('leave/delete/{id}', [LeadingLeaveController::class, 'delete'])->name('leading.leave.delete');

    Route::post('leave/certificates/{id}', [LeadingLeaveController::class, 'LeaveCertificates'])->name('leading.leave.user.certificates');



    //Timesheet management routes
    Route::get('timesheet/list', [LeadingTimesheetController::class, 'index'])->name('leading.timesheet.list.index');
    Route::post('timesheet/datatable/list', [LeadingTimesheetController::class, 'getTimesheetDataTable'])->name('leading.timesheet.datatable.list');
    Route::get('timesheet/add', [LeadingTimesheetController::class, 'create'])->name('leading.timesheet.user.add');
    Route::post('timesheet/store', [LeadingTimesheetController::class, 'store'])->name('leading.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [LeadingTimesheetController::class, 'edit'])->name('leading.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [LeadingTimesheetController::class, 'update'])->name('leading.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [LeadingTimesheetController::class, 'delete'])->name('leading.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [LeadingTimesheetController::class, 'ShowTimeSheet'])->name('leading.timesheet.user.show');

    Route::get('timesheet/office/list', [LeadingTimesheetController::class, 'OfficeTimesheet'])->name('leading.timesheet.list.office.index');
    Route::post('timesheet/office/datatable/list', [LeadingTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('leading.timesheet.office.datatable.list');
    Route::get('timesheet/office/action/{id}', [LeadingTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('leading.timesheet.office.action');
    Route::post('timesheet/office/action/{id}', [LeadingTimesheetController::class, 'getOfficeTimeSheetAction'])->name('leading.timesheet.office.action.data');
    Route::post('timesheet/office/save/{id}', [LeadingTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('leading.timesheet.office.save.data');

    Route::get('timesheet/office/week/commencing/{id}', [LeadingTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('leading.timesheet.office.week.commencing');
    Route::post('timesheet/office/weekend/datatable/list/{id}', [LeadingTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('leading.timesheet.office.weekend.datatable.list');
    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [LeadingTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('leading.timesheet.office.weekend.view');
    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [LeadingTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('leading.timesheet.office.weekend.edit');
    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [LeadingTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('leading.timesheet.office.update.data');

    /** Receipt management routes */
    Route::get('receipt/list', [LeadingReceiptController::class, 'index'])->name('leading.receipt.user.list');
    Route::post('receipt/datatable/list', [LeadingReceiptController::class, 'ReceiptDatatableList'])->name('leading.receipt.datatable.list');
    Route::get('receipt/add', [LeadingReceiptController::class, 'create'])->name('leading.receipt.user.add');
    Route::post('receipt/save', [LeadingReceiptController::class, 'store'])->name('leading.receipt.user.save');
    Route::get('receipt/show/{id}', [LeadingReceiptController::class, 'show'])->name('leading.receipt.user.show');
    Route::get('receipt/action/{id}', [LeadingReceiptController::class, 'action'])->name('leading.receipt.user.action');
    Route::post('receipt/save/{id}', [LeadingReceiptController::class, 'ActionSave'])->name('leading.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [LeadingReceiptController::class, 'exportExcel'])->name('leading.receipt.user.export');

     /** Daily Diary Entry Management routes */
     Route::get('diary/list', [LeadingDiaryController::class, 'index'])->name('leading.diary.list');
     Route::post('diary/datatable/', [LeadingDiaryController::class, 'DiaryDatatable'])->name('leading.diary.datatable');

    Route::post('diary/get/asset/data', [LeadingDiaryController::class, 'getAssetsData'])->name('get.asset.diary.data');

     Route::get('diary/add', [LeadingDiaryController::class, 'add'])->name('leading.diary.add');
     Route::get('diary/create/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'create'])->name('leading.diary.create');
     Route::post('diary/submitted/user', [LeadingDiaryController::class, 'getSubmittedUser'])->name('leading.diary.submitted.user');
     Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [LeadingDiaryController::class, 'labourCreate'])->name('leading.diary.labour.create');
     Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [LeadingDiaryController::class, 'labourStore'])->name('leading.diary.labour.store');
     Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'PlantCreate'])->name('leading.diary.plant.create');
     Route::post('diary/plant/store/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'PlantStore'])->name('leading.diary.plant.store');
     Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'MaterialCreate'])->name('leading.diary.material.create');
     Route::post('diary/material/store/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MaterialStore'])->name('leading.diary.material.store');

     Route::get('diary/labour/list/{type}/{identifier}', [LeadingDiaryController::class, 'LabourList'])->name('leading.diary.labour.list');
     Route::post('diary/labour/list/{type}/{identifier}', [LeadingDiaryController::class, 'LabourDataTableList'])->name('leading.diary.labour.datatable.list');
     Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [LeadingDiaryController::class, 'labourEdit'])->name('leading.diary.labour.edit');
     Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [LeadingDiaryController::class, 'labourShow'])->name('leading.diary.labour.show');
     Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [LeadingDiaryController::class, 'labourUpdate'])->name('leading.diary.labour.update');


     Route::get('diary/plant/list/{identifier}', [LeadingDiaryController::class, 'PlantList'])->name('leading.diary.plant.list');
     Route::post('diary/plant/list/{identifier}', [LeadingDiaryController::class, 'PlantDataTableList'])->name('leading.diary.plant.datatable.list');
     Route::get('diary/plant/edit/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'plantEdit'])->name('leading.diary.plant.edit');
     Route::get('diary/plant/show/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'plantShow'])->name('leading.diary.plant.show');
     Route::post('diary/plant/update/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'plantUpdate'])->name('leading.diary.plant.update');

     Route::get('diary/material/list/{identifier}', [LeadingDiaryController::class, 'MaterialList'])->name('leading.diary.material.list');
     Route::post('diary/material/list/{identifier}', [LeadingDiaryController::class, 'MaterialDataTableList'])->name('leading.diary.material.datatable.list');
     Route::get('diary/material/edit/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MaterialEdit'])->name('leading.diary.material.edit');
     Route::get('diary/material/show/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MaterialShow'])->name('leading.diary.material.show');
     Route::post('diary/material/update/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MaterialUpdate'])->name('leading.diary.material.update');
     Route::post('diary/submit/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'DiarySave'])->name('leading.diary.save');

     Route::get('diary/subcontractor/list/{identifier}', [LeadingDiaryController::class, 'SubcontractorList'])->name('leading.diary.subcontractor.list');
     Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'subcontractorCreate'])->name('leading.diary.subcontractor.create');
     Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'SubcontractorStore'])->name('leading.diary.subcontractor.store');
     Route::post('diary/subcontractor/list/{identifier}', [LeadingDiaryController::class, 'SubcontractorDataTableList'])->name('leading.diary.subcontractor.datatable.list');
     Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'subcontractorShow'])->name('leading.diary.subcontractor.show');

      Route::get('diary/form/list', [LeadingDiaryController::class, 'FormList'])->name('leading.diary.form.list');
      Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'formCreate'])->name('leading.diary.form.create');
      Route::post('diary/form/store/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'formStore'])->name('leading.diary.form.store');

      Route::get('diary/minor/plant/list', [LeadingDiaryController::class, 'minorPlantList'])->name('leading.diary.minor.plant.list');
      Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'minorPlantCreate'])->name('leading.diary.minor.plant.create');
      Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'minorPlantStore'])->name('leading.diary.minor.plant.store');

    Route::get('diary/form/show/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'formShow'])->name('leading.diary.form.show');

    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MinorPlantEdit'])->name('leading.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [LeadingDiaryController::class, 'MinorPlantShow'])->name('leading.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [LeadingDiaryController::class, 'MinorPlantUpdate'])->name('leading.diary.minor.plant.update');

    Route::post('diary/status/update/', [DiaryController::class, 'DiaryStatusUpdate'])->name('admin.diary.status.update');
      
      //  Dockets list
      Route::get('docket/list', [LeadingDocketController::class, 'index'])->name('leading.docket.index');
      Route::get('docket/add', [LeadingDocketController::class, 'create'])->name('docket.leading.create');
      Route::post('docket/store', [LeadingDocketController::class, 'store'])->name('docket.leading.store');
      Route::get('docket/edit/{id}', [LeadingDocketController::class, 'edit'])->name('docket.leading.edit');
      Route::get('docket/view/{id}', [LeadingDocketController::class, 'show'])->name('docket.leading.view');
      Route::post('docket/update/{id}', [LeadingDocketController::class, 'Update'])->name('docket.leading.update');
      Route::get('docket/export/{id?}', [LeadingDocketController::class, 'exportDocketExcel'])->name('docket.leading.export');

      // Sub contractor list
     Route::get('subcontractor/list', [LeadingSubContractorController::class, 'index'])->name('leading.subcontractor.index');
     Route::get('subcontractor/add', [LeadingSubContractorController::class, 'create'])->name('subcontractor.leading.create');
     Route::post('subcontractor/store', [LeadingSubContractorController::class, 'store'])->name('subcontractor.leading.store');
     Route::get('subcontractor/edit/{id}', [LeadingSubContractorController::class, 'edit'])->name('subcontractor.leading.edit');
     Route::get('subcontractor/view/{id}', [LeadingSubContractorController::class, 'show'])->name('subcontractor.leading.view');
     Route::get('subcontractor/delete/{id}', [LeadingSubContractorController::class, 'delete'])->name('subcontractor.leading.delete');
     Route::post('subcontractor/update/{id}', [LeadingSubContractorController::class, 'Update'])->name('subcontractor.leading.update');
     Route::get('subcontractor/export/{id?}', [LeadingSubContractorController::class, 'DownloadSubcontractorList'])->name('subcontractor.leading.export');

     // Change password
    Route::get('change/password', [LeadingUserController::class, 'ChangePasswordUser'])->name('leading.change.password.index');
    Route::post('change/password', [LeadingUserController::class, 'UpdatePassword'])->name('leading.change.password.update');
        // Manage Supplier
    Route::get('supplier/list', [LeadingSupplierController::class, 'index'])->name('leading.supplier.list');
    Route::post('supplier/datatable/list', [LeadingSupplierController::class, 'SupplierDataTable'])->name('leading.supplier.datatable.list');
    Route::get('supplier/create', [LeadingSupplierController::class, 'create'])->name('leading.supplier.create');
    Route::post('supplier/store', [LeadingSupplierController::class, 'store'])->name('leading.supplier.store');
    Route::get('supplier/edit/{id}', [LeadingSupplierController::class, 'edit'])->name('leading.supplier.edit');
    Route::post('supplier/update/{id}', [LeadingSupplierController::class, 'update'])->name('leading.supplier.update');
    Route::get('supplier/download', [LeadingSupplierController::class, 'DownloadSupplier'])->name('leading.supplier.download');

    Route::post('supplier/rank/update/', [LeadingSupplierController::class, 'SupplierRankUpdate'])->name('leading.supplier.rank.update');

    Route::get('field-form/list', [LeadingFieldFormController::class, 'getdocument'])->name('leading.document.user.list');
    Route::post('field-form/datatable/list', [LeadingFieldFormController::class, 'DocumentDatatableList'])->name('leading.document.datatable.list');
    Route::get('field-form/add', [LeadingFieldFormController::class, 'addDocument'])->name('leading.document.user.add');
    Route::post('field-form/store', [LeadingFieldFormController::class, 'DocumentStore'])->name('leading.document.user.store');
    Route::get('field-form/edit/{id}', [LeadingFieldFormController::class, 'editDocument'])->name('leading.document.user.edit');
    Route::post('field-form/delete/file/{id}', [LeadingFieldFormController::class, 'DestroyCertificate'])->name('leading.document.user.file.delete');
    Route::post('field-form/update/{id}', [LeadingFieldFormController::class, 'DocumentUpdate'])->name('leading.document.user.update');

    Route::get('field-form/export/{id?}', [LeadingFieldFormController::class, 'exportExcel'])->name('leading.field.form.export');

    // Manage Asset
    Route::get('asset/list', [LeadingAssetController::class, 'index'])->name('leading.asset.list');
    Route::post('asset/datatable/list', [LeadingAssetController::class, 'AssetDataTable'])->name('leading.asset.datatable.list');
    Route::get('asset/capacity', [LeadingAssetController::class, 'getCapacityList'])->name('leading.capacity.list');
    Route::get('asset/create', [LeadingAssetController::class, 'create'])->name('leading.asset.create');
    Route::post('asset/store', [LeadingAssetController::class, 'store'])->name('leading.asset.store');
    Route::get('asset/edit/{id}', [LeadingAssetController::class, 'edit'])->name('leading.asset.edit');
    Route::post('asset/update/{id}', [LeadingAssetController::class, 'update'])->name('leading.asset.update');
    Route::post('asset/delete/document/{id}', [LeadingAssetController::class, 'DeleteDocument'])->name('leading.asset.document');
    Route::get('asset/download', [LeadingAssetController::class, 'DownloadAsset'])->name('leading.asset.download');

    Route::get('asset/capacity', [LeadingAssetController::class, 'getCapacityList'])->name('leading.plant.capacity.list');


});
