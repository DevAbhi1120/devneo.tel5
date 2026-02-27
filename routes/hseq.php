<?php

use App\Http\Controllers\Hseq\DashboardController as HseqDashboardController;

use App\Http\Controllers\Hseq\UserController as HseqUserController;

use App\Http\Controllers\Hseq\FieldFormController as HseqFieldFormController;

use App\Http\Controllers\Hseq\LeaveController as HseqLeaveController;

use App\Http\Controllers\Hseq\TimesheetController as HseqTimesheetController;

use App\Http\Controllers\Hseq\ReceiptController as HseqReceiptController;

use App\Http\Controllers\Hseq\ProjectController as HseqProjectController;

use App\Http\Controllers\Hseq\ClaimsInvoiceSummariesController as HseqClaimsInvoiceSummariesController;

use App\Http\Controllers\Hseq\ClaimSummaryController as HseqClaimSummaryController;

use App\Http\Controllers\Hseq\ClaimProgressScheduleController as HseqClaimProgressScheduleController;

use App\Http\Controllers\Hseq\VariationController as HseqVariationController;

use App\Http\Controllers\Hseq\EOTController as HseqEOTController;

use App\Http\Controllers\Hseq\DocumentController as HseqDocumentController;

use App\Http\Controllers\Hseq\DocumentCategoriesController as HseqDocumentCategoriesController;

use App\Http\Controllers\Hseq\DiaryController as HseqDiaryController;
use Illuminate\Support\Facades\Route;



// HSEQ Routes



Route::group(['prefix' => 'hseq','middleware' => ['auth','role:hseq officer|HSEQ Officer']], function() {

    Route::get('dashboard', [HseqDashboardController::class, 'index'])->name('hseq.dashboard');

    Route::get('logout', [HseqDashboardController::class, 'logout'])->name('hseq.logout');



    /* User Management*/



    Route::get('my-detail/{id}', [HseqUserController::class, 'EditMyDetail'])->name('hseq.edit.my.detail');

    Route::post('my-detail/{id}', [HseqUserController::class, 'UpdateMyDetail'])->name('hseq.update.my.detail');

    Route::get('my-contract/{id}', [HseqUserController::class, 'EditMyContract'])->name('hseq.edit.my.contract');

    Route::post('my-hseq/{id}', [HseqUserController::class, 'UpdateMyContract'])->name('hseq.update.my.contract');



     /* User Certificates or Qualifications Management */



     Route::get('my-certificates/{id}', [HseqUserController::class, 'EditMyCertificates'])->name('hseq.edit.my.certificates');

     Route::post('user/add-certificates/{id}', [HseqUserController::class, 'InsertCertificate'])->name('hseq.user.add.certificate');

     Route::post('user/edit-certificate/{id}', [HseqUserController::class, 'EditCertificate'])->name('hseq.user.edit.certificate');

     Route::post('user/update-certificate/{id}', [HseqUserController::class, 'UpdateCertificate'])->name('hseq.user.update.certificate');

     Route::post('user/view-attachment', [HseqUserController::class, 'ViewAttachment'])->name('hseq.user.view.attachment');

     Route::post('user/store-attachment', [HseqUserController::class, 'UploadAttachment'])->name('hseq.user.store.attachment');

     Route::post('user/certificate/delete/{id}', [HseqUserController::class, 'DestroyCertificate'])->name('hseq.user.certificate.delete');

     Route::get('asset/capacity', [HseqAssetController::class, 'getCapacityList'])->name('hseq.plant.capacity.list');

    //Manage Leave route

    // Route::get('leave/list', [HseqLeaveController::class, 'index'])->name('hseq.leave.list.index');

    // Route::get('leave/action/{id}', [HseqLeaveController::class, 'AddleaveAction'])->name('hseq.leave.user.action');

    // Route::get('leave/view/{id}', [HseqLeaveController::class, 'show'])->name('hseq.leave.user.show');

    // Route::post('leave/action/{id}', [HseqLeaveController::class, 'InsertleaveAction'])->name('hseq.leave.user.insert.action');

    // Route::post('leave/certificates/{id}', [HseqLeaveController::class, 'LeaveCertificates'])->name('hseq.leave.user.certificates');

    // Route::get('leave/list', [HseqLeaveController::class, 'index'])->name('hseq.leave.list.index');
    Route::get('leave/action/{id}', [HseqLeaveController::class, 'AddleaveAction'])->name('hseq.leave.user.action');
    // Route::get('leave/view/{id}', [HseqLeaveController::class, 'show'])->name('hseq.leave.user.show');
    Route::post('leave/action/{id}', [HseqLeaveController::class, 'InsertleaveAction'])->name('hseq.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [HseqLeaveController::class, 'LeaveCertificates'])->name('hseq.leave.user.certificates');
    // Route::get('leave-requests-download', [HseqLeaveController::class, 'DownloadLeaveRequest'])->name('hseq.leave.request.download');
    Route::get('leave/list', [HseqLeaveController::class, 'index'])->name('hseq.leave.list.index');

    Route::get('leave/add', [HseqLeaveController::class, 'create'])->name('hseq.leave.user.add');

    Route::post('leave/store', [HseqLeaveController::class, 'store'])->name('hseq.leave.user.store');

    Route::get('leave/edit/{id}', [HseqLeaveController::class, 'edit'])->name('hseq.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [HseqLeaveController::class, 'DestroyCertificate'])->name('hseq.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [HseqLeaveController::class, 'update'])->name('hseq.leave.user.update');

    Route::get('leave/view/{id}', [HseqLeaveController::class, 'show'])->name('hseq.leave.user.show');

    Route::get('leave/delete/{id}', [HseqLeaveController::class, 'delete'])->name('hseq.leave.delete');

    Route::post('leave/certificates/{id}', [HseqLeaveController::class, 'LeaveCertificates'])->name('hseq.leave.user.certificates');

    Route::get('leave/export/{id?}', [HseqLeaveController::class, 'exportExcel'])->name('hseq.leave.user.export');

    //Timesheet management routes

    Route::get('timesheet/list', [HseqTimesheetController::class, 'index'])->name('hseq.timesheet.list.index');

    Route::post('timesheet/datatable/list', [HseqTimesheetController::class, 'getTimesheetDataTable'])->name('hseq.timesheet.datatable.list');

    Route::get('timesheet/add', [HseqTimesheetController::class, 'create'])->name('hseq.timesheet.user.add');

    Route::post('timesheet/store', [HseqTimesheetController::class, 'store'])->name('hseq.timesheet.user.store');

    Route::get('timesheet/edit/{id}', [HseqTimesheetController::class, 'edit'])->name('hseq.timesheet.user.edit');

    Route::post('timesheet/update/{id}', [HseqTimesheetController::class, 'update'])->name('hseq.timesheet.user.update');

    Route::get('timesheet/delete/{id}', [HseqTimesheetController::class, 'delete'])->name('hseq.timesheet.user.delete');

    Route::get('timesheet/show/{id}', [HseqTimesheetController::class, 'ShowTimeSheet'])->name('hseq.timesheet.user.show');


    Route::get('timesheet/office/list', [HseqTimesheetController::class, 'OfficeTimesheet'])->name('hseq.timesheet.list.office.index');

    Route::post('timesheet/office/datatable/list', [HseqTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('hseq.timesheet.office.datatable.list');

    Route::get('timesheet/office/action/{id}', [HseqTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('hseq.timesheet.office.action');

    Route::post('timesheet/office/action/{id}', [HseqTimesheetController::class, 'getOfficeTimeSheetAction'])->name('hseq.timesheet.office.action.data');

    Route::post('timesheet/office/save/{id}', [HseqTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('hseq.timesheet.office.save.data');



    Route::get('timesheet/office/week/commencing/{id}', [HseqTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('hseq.timesheet.office.week.commencing');

    Route::post('timesheet/office/weekend/datatable/list/{id}', [HseqTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('hseq.timesheet.office.weekend.datatable.list');

    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [HseqTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('hseq.timesheet.office.weekend.view');

    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [HseqTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('hseq.timesheet.office.weekend.edit');

    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [HseqTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('hseq.timesheet.office.update.data');

    Route::get('/admin/timesheets/export/{id?}', [HseqTimesheetController::class, 'exportExcel'])->name('hseq.timesheets.export');


    Route::get('field-form/list', [HseqFieldFormController::class, 'getdocument'])->name('hseq.document.user.list');
    Route::post('field-form/datatable/list', [HseqFieldFormController::class, 'DocumentDatatableList'])->name('hseq.document.datatable.list');
    Route::get('field-form/add', [HseqFieldFormController::class, 'addDocument'])->name('hseq.document.user.add');
    Route::post('field-form/store', [HseqFieldFormController::class, 'DocumentStore'])->name('hseq.document.user.store');
    Route::get('field-form/edit/{id}', [HseqFieldFormController::class, 'editDocument'])->name('hseq.document.user.edit');
    Route::post('field-form/delete/file/{id}', [HseqFieldFormController::class, 'DestroyCertificate'])->name('hseq.document.user.file.delete');
    Route::post('field-form/update/{id}', [HseqFieldFormController::class, 'DocumentUpdate'])->name('hseq.document.user.update');

    Route::get('field-form/export/{id?}', [HseqFieldFormController::class, 'exportFieldFormExcel'])->name('hseq.form.export');

    /** Receipt management routes */

    // Route::get('receipt/list', [HseqReceiptController::class, 'index'])->name('hseq.receipt.user.list');

    // Route::post('receipt/datatable/list', [HseqReceiptController::class, 'ReceiptDatatableList'])->name('hseq.receipt.datatable.list');

    // Route::get('receipt/add', [HseqReceiptController::class, 'create'])->name('hseq.receipt.user.add');

    // Route::post('receipt/save', [HseqReceiptController::class, 'store'])->name('supervisor,receipt.user.save');

    // Route::get('receipt/show/{id}', [HseqReceiptController::class, 'show'])->name('hseq.receipt.user.show');

    Route::get('receipt/list', [HseqReceiptController::class, 'index'])->name('hseq.receipt.user.list');
    Route::post('receipt/datatable/list', [HseqReceiptController::class, 'ReceiptDatatableList'])->name('hseq.receipt.datatable.list');
    Route::get('receipt/add', [HseqReceiptController::class, 'create'])->name('hseq.receipt.user.add');
    Route::post('receipt/save', [HseqReceiptController::class, 'store'])->name('hseq.receipt.user.save');
    Route::get('receipt/show/{id}', [HseqReceiptController::class, 'show'])->name('hseq.receipt.user.show');
    Route::get('receipt/action/{id}', [HseqReceiptController::class, 'action'])->name('hseq.receipt.user.action');
    Route::post('receipt/save/{id}', [HseqReceiptController::class, 'ActionSave'])->name('hseq.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [HseqReceiptController::class, 'exportExcel'])->name('hseq.receipt.user.export');
    Route::get('/get-receipt-type-cards/{id}', [HseqReceiptController::class, 'getReceiptTypeCards'])->name('hseq.receipt.user.getReceiptTypeCards');



    // Change password

    Route::get('change/password', [HseqUserController::class, 'ChangePasswordUser'])->name('hseq.change.password.index');

    Route::post('change/password', [HseqUserController::class, 'UpdatePassword'])->name('hseq.change.password.update');



    // project register

    Route::get('project/register/list', [HseqProjectController::class, 'MyProjectRegisterList'])->name('hseq.my.project.register.list');

    Route::post('project/register/datatable/list', [HseqProjectController::class, 'MyProjectRegisterDatatableList'])->name('hseq.my.project.register.datatable.list');

    Route::get('my/project/register/{id}', [HseqProjectController::class, 'MyProjectRegister'])->name('hseq.my.project.register');

    Route::get('project/job/cost/control/{project_id}', [HseqProjectController::class, 'getJobCostControl'])->name('hseq.job.cost.control');

    Route::get('project/list', [HseqProjectController::class, 'index'])->name('hseq.project.index');
    Route::post('project/datatable/list', [HseqProjectController::class, 'ProjectDatatable'])->name('hseq.project.datatable');
    Route::match(['get','post'],'project/add', [HseqProjectController::class, 'create'])->name('hseq.project.create');
    Route::get('project/edit/{id}', [HseqProjectController::class, 'edit'])->name('hseq.project.edit');
    Route::match(['get','post'],'project/store', [HseqProjectController::class, 'store'])->name('hseq.project.store');
    Route::get('project/get/client', [HseqProjectController::class, 'getClient'])->name('hseq.project.get.client');
    Route::post('project/client/create', [HseqProjectController::class, 'insertClient'])->name('hseq.project.client.store');
    Route::get('project/get/bankguarantee/amount', [HseqProjectController::class, 'getBankGuaranteeAmount'])->name('hseq.project.get.bankguarantee.amt');
    Route::get('project/get/cash/retentions/amount', [HseqProjectController::class, 'getCashRetentionsAmount'])->name('hseq.project.get.cash.retentions.amt');
    Route::get('project/delete/{id}', [HseqProjectController::class, 'delete'])->name('hseq.project.delete');
    Route::post('project/number/generate', [HseqProjectController::class, 'getProjectNumberGenerate'])->name('hseq.project.number.generate');


      //  Daily Diary Entry Management routes /
      Route::post('project/plantId/autocomplete', [HseqDiaryController::class, 'ProjectAutocomplete'])->name('hseq.project.plant.id.autocomplete');
      Route::post('project/plant/list', [HseqDiaryController::class, 'ProjectPlantList'])->name('hseq.project.plant.list');
      Route::post('project/plant/store', [HseqDiaryController::class, 'SavePlant'])->name('hseq.project.plant.store');
      Route::get('project/plant/edit/{id}', [HseqDiaryController::class, 'EditPlant'])->name('hseq.project.plant.edit');
      Route::post('project/plant/update/{id}', [HseqDiaryController::class, 'UpdatePlant'])->name('hseq.project.plant.update');
      Route::get('project/plant/delete/{id}', [HseqDiaryController::class, 'DeletePlant'])->name('hseq.project.plant.delete');
      Route::get('project/plant/addtodairy', [HseqDiaryController::class, 'UpdatePlantAddToDairy'])->name('hseq.project.plant.addtodairy');

      Route::get('diary/list', [HseqDiaryController::class, 'index'])->name('hseq.diary.list');
      Route::post('diary/datatable/', [HseqDiaryController::class, 'DiaryDatatable'])->name('hseq.diary.datatable');
      Route::get('diary/add', [HseqDiaryController::class, 'add'])->name('hseq.diary.add');
      Route::get('diary/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'create'])->name('hseq.diary.create');
      Route::post('diary/submitted/user', [HseqDiaryController::class, 'getSubmittedUser'])->name('hseq.diary.submitted.user');
      Route::get('diary/labour/create/{date}/{id}/{type}/{identifier}', [HseqDiaryController::class, 'labourCreate'])->name('hseq.diary.labour.create');
      Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [HseqDiaryController::class, 'labourStore'])->name('hseq.diary.labour.store');
      Route::get('diary/plant/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'PlantCreate'])->name('hseq.diary.plant.create');
      Route::post('diary/plant/store/{date}/{id}/{identifier}', [HseqDiaryController::class, 'PlantStore'])->name('hseq.diary.plant.store');
      Route::get('diary/material/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'MaterialCreate'])->name('hseq.diary.material.create');
      Route::post('diary/material/get-product-by-category', [HseqDiaryController::class, 'getProductsByCategory'])->name('get-hseq-products-withCategory');
  
  
      Route::post('diary/material/store/{date}/{id}/{identifier}', [HseqDiaryController::class, 'MaterialStore'])->name('hseq.diary.material.store');
      Route::get('diary/labour/list/{type}/{identifier}', [HseqDiaryController::class, 'LabourList'])->name('hseq.diary.labour.list');
      Route::post('diary/labour/list/{type}/{identifier}', [HseqDiaryController::class, 'LabourDataTableList'])->name('hseq.diary.labour.datatable.list');
      Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [HseqDiaryController::class, 'labourEdit'])->name('hseq.diary.labour.edit');
      Route::get('diary/labour/show/{date}/{id}/{type}/{identifier}', [HseqDiaryController::class, 'labourShow'])->name('hseq.diary.labour.show');
      Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [HseqDiaryController::class, 'labourUpdate'])->name('hseq.diary.labour.update');
      Route::get('diary/plant/list/{identifier}', [HseqDiaryController::class, 'PlantList'])->name('hseq.diary.plant.list');
      Route::post('diary/plant/list/{identifier}', [HseqDiaryController::class, 'PlantDataTableList'])->name('hseq.diary.plant.datatable.list');
      Route::get('diary/plant/edit/{date}/{id}/{identifier}', [HseqDiaryController::class, 'plantEdit'])->name('hseq.diary.plant.edit');
      Route::get('diary/plant/show/{date}/{id}/{identifier}', [HseqDiaryController::class, 'plantShow'])->name('hseq.diary.plant.show');
      Route::post('diary/plant/update/{date}/{id}/{identifier}', [HseqDiaryController::class, 'plantUpdate'])->name('hseq.diary.plant.update');
      Route::get('diary/material/list/{identifier}', [HseqDiaryController::class, 'MaterialList'])->name('hseq.diary.material.list');
      Route::post('diary/material/list/{identifier}', [HseqDiaryController::class, 'MaterialDataTableList'])->name('hseq.diary.material.datatable.list');
      Route::get('diary/material/edit/{date}/{id}/{identifier}', [HseqDiaryController::class, 'MaterialEdit'])->name('hseq.diary.material.edit');
      Route::get('diary/material/show/{date}/{id}/{identifier}', [HseqDiaryController::class, 'MaterialShow'])->name('hseq.diary.material.show');
      Route::post('diary/material/update/{date}/{id}/{identifier}', [HseqDiaryController::class, 'MaterialUpdate'])->name('hseq.diary.material.update');
      Route::post('diary/submit/{date}/{id}/{identifier}', [HseqDiaryController::class, 'DiarySave'])->name('hseq.diary.save');
  
      Route::get('diary/subcontractor/list/{identifier}', [HseqDiaryController::class, 'SubcontractorList'])->name('hseq.diary.subcontractor.list');
      Route::get('diary/subcontractor/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'subcontractorCreate'])->name('hseq.diary.subcontractor.create');
      Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [HseqDiaryController::class, 'SubcontractorStore'])->name('hseq.diary.subcontractor.store');
      Route::post('diary/subcontractor/list/{identifier}', [HseqDiaryController::class, 'SubcontractorDataTableList'])->name('hseq.diary.subcontractor.datatable.list');
      Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [HseqDiaryController::class, 'subcontractorShow'])->name('hseq.diary.subcontractor.show');
  
      Route::get('diary/form/list', [HseqDiaryController::class, 'FormList'])->name('hseq.diary.form.list');
      Route::get('diary/form/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'formCreate'])->name('hseq.diary.form.create');
      Route::post('diary/form/store/{date}/{id}/{identifier}', [HseqDiaryController::class, 'formStore'])->name('hseq.diary.form.store');
      Route::get('diary/form/show/{date}/{id}/{identifier}', [HseqDiaryController::class, 'formShow'])->name('hseq.diary.form.show');
  
      Route::get('diary/minor/plant/list', [HseqDiaryController::class, 'minorPlantList'])->name('hseq.diary.minor.plant.list');
      Route::get('diary/minor/plant/create/{date}/{id}/{identifier}', [HseqDiaryController::class, 'minorPlantCreate'])->name('hseq.diary.minor.plant.create');
      Route::post('diary/minor/plant/store/{date}/{id}/{identifier}', [HseqDiaryController::class, 'minorPlantStore'])->name('hseq.diary.minor.plant.store');
  
      Route::post('diary/status/update/', [HseqDiaryController::class, 'DiaryStatusUpdate'])->name('hseq.diary.status.update');

    // Invoice summary
    Route::get('project/plant/{id}', [PlantController::class, 'getPlantList'])->name('hseq.project.plants.list');
    Route::get('project/invoice/summary/list/{id}', [HseqClaimsInvoiceSummariesController::class, 'getInvoiceSummary'])->name('hseq.project.invoice.summary');

    Route::get('project/invoice/create/summary/{id}', [HseqClaimsInvoiceSummariesController::class, 'CreateInvoiceSummary'])->name('hseq.project.create.invoice.summary');

    Route::post('project/invoice/summary/store/{id}', [HseqClaimsInvoiceSummariesController::class, 'StoreInvoiceSummary'])->name('hseq.project.store.invoice.summary');

    Route::post('project/invoice/summary/datatable/{id}', [HseqClaimsInvoiceSummariesController::class, 'InvoiceSummaryDatatable'])->name('hseq.project.invoice.summary.datatable');

    Route::get('project/invoice/edit/summary/{project_id}/{id}', [HseqClaimsInvoiceSummariesController::class, 'EditInvoiceSummary'])->name('hseq.project.edit.invoice.summary');

    Route::post('project/invoice/summary/update/{project_id}/{id}', [HseqClaimsInvoiceSummariesController::class, 'UpdateInvoiceSummary'])->name('hseq.project.update.invoice.summary');



    // Claim progress summary

    Route::get('project/claim/progress/summary/{id}', [HseqClaimSummaryController::class, 'getClaimSummary'])->name('hseq.project.claim.summary');

    Route::get('project/download/claim/summary/{id}', [HseqClaimSummaryController::class, 'DownloadClaimSummary'])->name('hseq.project.download.claim.summary');

    Route::get('project/create/claim/payment/summary/{id}', [HseqClaimSummaryController::class, 'CreatePaymentClaimSummary'])->name('hseq.project.create.claim.summary');

    Route::post('project/store/claim/payment/summary/{id}', [HseqClaimSummaryController::class, 'StorePaymentClaimSummary'])->name('hseq.project.store.claim.summary');

    Route::get('project/claim/payment/summary/list/{id}', [HseqClaimSummaryController::class, 'PaymentClaimSummaryList'])->name('hseq.project.claim.payment.summary.list');

    Route::post('project/claim/payment/summary/datatable/{id}', [HseqClaimSummaryController::class, 'PaymentClaimSummaryDatatable'])->name('hseq.project.claim.payment.summary.datatable');

    Route::post('project/claim/amount/update', [HseqClaimSummaryController::class, 'updateClaimValue'])
     ->name('hseq.project.claim.schedule.update');

     // Claim progress schedule

   Route::get('project/create/claim/progress/schedule/{id}', [HseqClaimProgressScheduleController::class, 'CreateClaim'])->name('hseq.project.create.claim.progress.schedule');

   Route::post('project/claim/progress/schedule/store/{id}', [HseqClaimProgressScheduleController::class, 'StoreClaim'])->name('hseq.project.store.claim.progress.schedule');



    // Variations Register

    Route::get('project/variations/{id}', [HseqVariationController::class, 'getVariationList'])->name('hseq.project.variation.list');

    Route::post('project/variations/datatable/{id}', [HseqVariationController::class, 'getVariationDatatableList'])->name('hseq.project.variation.datatable.list');

    Route::get('project/variation/add/{id}', [HseqVariationController::class, 'CreateVariation'])->name('hseq.project.variation.create');

    Route::post('project/variation/save/{id}', [HseqVariationController::class, 'SaveVariation'])->name('hseq.project.variation.save');

    Route::get('project/variation/edit/{id}/{project_id}', [HseqVariationController::class, 'EditVariation'])->name('hseq.project.variation.edit');

    Route::get('project/download/variation/{id}', [HseqVariationController::class, 'DownloadVariation'])->name('hseq.project.download.variation');

  // Sub contractor list
  Route::get('subcontractor/list', [SubContractorController::class, 'index'])->name('hseq.subcontractor.index');
  Route::get('subcontractor/add', [SubContractorController::class, 'create'])->name('subcontractor.hseq.create');
  Route::post('subcontractor/store', [SubContractorController::class, 'store'])->name('subcontractor.hseq.store');
  Route::get('subcontractor/edit/{id}', [SubContractorController::class, 'edit'])->name('subcontractor.hseq.edit');
  Route::get('subcontractor/view/{id}', [SubContractorController::class, 'show'])->name('subcontractor.hseq.view');
  Route::get('subcontractor/delete/{id}', [SubContractorController::class, 'delete'])->name('subcontractor.hseq.delete');
  Route::post('subcontractor/update/{id}', [SubContractorController::class, 'Update'])->name('subcontractor.hseq.update');

  // Manage Supplier
  Route::get('supplier/list', [SupplierController::class, 'index'])->name('hseq.supplier.list');
  Route::post('supplier/datatable/list', [SupplierController::class, 'SupplierDataTable'])->name('hseq.supplier.datatable.list');
  Route::get('supplier/create', [SupplierController::class, 'create'])->name('hseq.supplier.create');
  Route::post('supplier/store', [SupplierController::class, 'store'])->name('hseq.supplier.store');
  Route::get('supplier/edit/{id}', [SupplierController::class, 'edit'])->name('hseq.supplier.edit');
  Route::post('supplier/update/{id}', [SupplierController::class, 'update'])->name('hseq.supplier.update');
  Route::get('supplier/download', [SupplierController::class, 'DownloadSupplier'])->name('hseq.supplier.download');

  // EOT Register
  Route::get('project/eot/{id}', [HseqEOTController::class, 'getEotList'])->name('hseq.project.eot.list');

  Route::post('project/eot/datatable/{id}', [HseqEOTController::class, 'getEotDatatableList'])->name('hseq.project.eot.datatable.list');

  Route::get('project/eot/add/{id}', [HseqEOTController::class, 'CreateEot'])->name('hseq.project.eot.create');

  Route::post('project/eot/save/{id}', [HseqEOTController::class, 'SaveEot'])->name('hseq.project.eot.save');

  Route::get('project/eot/edit/{id}/{project_id}', [HseqEOTController::class, 'EditEot'])->name('hseq.project.eot.edit');

  Route::get('project/download/eot/{id}', [HseqEOTController::class, 'DownloadEot'])->name('hseq.project.download.eot');

  // Project material route
  Route::post('project/material/list', [ProjectController::class, 'ProjectMaterialList'])->name('hseq.project.material.list');
  Route::post('project/material/store', [ProjectController::class, 'SaveMaterials'])->name('hseq.project.material.store');
  Route::get('project/material/edit/{id}', [ProjectController::class, 'EditMaterials'])->name('hseq.project.material.edit');
  Route::post('project/material/update/{id}', [ProjectController::class, 'UpdateMaterials'])->name('hseq.project.material.update');
  Route::get('project/material/delete/{id}', [ProjectController::class, 'DeleteMaterials'])->name('hseq.project.material.delete');
  Route::get('project/material/addtodairy', [ProjectController::class, 'UpdateAddToDairy'])->name('hseq.project.material.addtodairy');
  
  Route::get('project/material/listing', [ProjectController::class, 'materialListing'])->name('hseq.project.material.listing');
  Route::get('project/material/create/{pid}', [ProjectController::class, 'createMaterial'])->name('hseq.project.material.create');

  Route::get('project/material/edit-material/{id}/{pid}', [ProjectController::class, 'editMaterialData'])->name('hseq.project.material.editMaterial');

  // Plant Register

  Route::get('project/plant/{id}', [PlantController::class, 'getPlantList'])->name('hseq.project.plants.list');
  Route::post('project/plant/datatable/{id}', [PlantController::class, 'getPlantDatatableList'])->name('hseq.project.plants.datatable.list');
  Route::get('project/plant/add/{id}', [PlantController::class, 'CreatePlant'])->name('hseq.project.plants.create');
  Route::post('project/plant/store/{id}', [PlantController::class, 'StorePlant'])->name('hseq.project.plants.store');
  Route::get('project/plant/edit/{id}/{project_id}', [PlantController::class, 'EditPlant'])->name('hseq.project.edit.plants');
  Route::post('project/plant/delete/attachment/{id}', [PlantController::class, 'DeleteAttachment'])->name('hseq.project.plants.delete.attachment');
  Route::post('project/plant/edit/{id}/{project_id}', [PlantController::class, 'UpdatePlant'])->name('hseq.project.plants.update');
  Route::get('project/download/plant/{id}', [PlantController::class, 'DownloadPlant'])->name('hseq.project.download.plants');

  // Project labour route
  Route::get('project/labour/create/{pid}', [ProjectController::class, 'AddLabour'])->name('hseq.project.labour.create');
  Route::get('project/labour/listing', [ProjectController::class, 'labourListing'])->name('hseq.project.labour.listing');
  Route::get('project/labour/edit-labour/{id}/{pid}', [ProjectController::class, 'editLabourData'])->name('hseq.project.labour.editLabour');

  Route::match(['get','post'],'project/labour/list', [ProjectController::class, 'ProjectLabourList'])->name('hseq.project.labour.list');
  Route::match(['get','post'],'project/labour/autocomplete', [ProjectController::class, 'AutocompleteLabour'])->name('hseq.project.labour.autocomplete');
  Route::post('project/labour/store', [ProjectController::class, 'Savelabour'])->name('hseq.project.labour.store');
  Route::get('project/labour/edit/{id}', [ProjectController::class, 'EditLabour'])->name('hseq.project.labour.edit');
  Route::post('project/labour/update/{id}', [ProjectController::class, 'UpdateLabour'])->name('hseq.project.labour.update');
  Route::get('project/labour/delete/{id}', [ProjectController::class, 'DeleteLabour'])->name('hseq.project.labour.delete');
  Route::get('project/labour/addtodairy', [ProjectController::class, 'UpdateLabourAddToDairy'])->name('hseq.project.labour.addtodairy');


  Route::get('photo/list/{project_id}', [HseqDocumentController::class, 'getPhoto'])->name('hseq.photo.project.list');

  Route::post('photo/datatable/list/{project_id}', [HseqDocumentController::class, 'PhotoDatatableList'])->name('hseq.photo.project.datatable.list');

  Route::get('photo/add/{project_id}', [HseqDocumentController::class, 'addPhoto'])->name('hseq.photo.project.add');

  Route::post('photo/store/{project_id}', [HseqDocumentController::class, 'PhotoStore'])->name('hseq.photo.project.store');

  Route::get('photo/edit/{id}/{project_id}', [HseqDocumentController::class, 'editPhoto'])->name('hseq.photo.project.edit');

  Route::get('photo/delete/file/{id}/{project_id}', [HseqDocumentController::class, 'DeletePhotoFile'])->name('hseq.photo.project.file.delete');

  Route::post('photo/update/{id}/{project_id}', [HseqDocumentController::class, 'PhotoUpdate'])->name('hseq.photo.project.update');


  Route::get('document-categories/list', [HseqDocumentCategoriesController::class, 'getDocumentCategory'])->name('hseq.documentCategories.project.list');
  Route::post('document-categories/datatable/list', [HseqDocumentCategoriesController::class, 'documentCategoryDatatableList'])->name('hseq.documentCategories.project.datatable.list');
  Route::get('document-categories/add', [HseqDocumentCategoriesController::class, 'addDocumentCategory'])->name('hseq.documentCategories.project.add');
  Route::post('document-categories/store', [HseqDocumentCategoriesController::class, 'documentCategoryStore'])->name('hseq.documentCategories.project.store');
  Route::get('document-categories/edit/{id}', [HseqDocumentCategoriesController::class, 'editDocumentCategory'])->name('hseq.documentCategories.project.edit');
  Route::get('document-categories/delete/{id}', [HseqDocumentCategoriesController::class, 'DeleteDocumentCategoryFile'])->name('hseq.documentCategories.project.file.delete');
  Route::post('document-categories/update/{id}', [HseqDocumentCategoriesController::class, 'DocumentCategorytUpdate'])->name('hseq.documentCategories.project.update');

    // Manage Document

    Route::get('document/list/{project_id}', [HseqDocumentController::class, 'getdocument'])->name('hseq.document.project.list');

    Route::post('document/datatable/list/{project_id}', [HseqDocumentController::class, 'DocumentDatatableList'])->name('hseq.document.project.datatable.list');

    Route::get('document/add/{project_id}', [HseqDocumentController::class, 'addDocument'])->name('hseq.document.project.add');

    Route::post('document/store/{project_id}', [HseqDocumentController::class, 'DocumentStore'])->name('hseq.document.project.store');

    Route::get('document/edit/{id}/{project_id}', [HseqDocumentController::class, 'editDocument'])->name('hseq.document.project.edit');

    Route::get('document/delete/file/{id}', [HseqDocumentController::class, 'DeleteDocumentFile'])->name('hseq.document.project.file.delete');

    Route::post('document/update/{id}/{project_id}', [HseqDocumentController::class, 'DocumentUpdate'])->name('hseq.document.project.update');

});

