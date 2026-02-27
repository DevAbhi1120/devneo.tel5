<?php

use App\Http\Controllers\Hr\DashboardController as HrDashboardController;
use App\Http\Controllers\Hr\UserController as HrUserController;
use App\Http\Controllers\Hr\LeaveController as HrLeaveController;
use App\Http\Controllers\Hr\DiaryController as HrDiaryController;
use App\Http\Controllers\Hr\TimesheetController as HrTimesheetController;
use App\Http\Controllers\Hr\ReceiptController as HrReceiptController;
use App\Http\Controllers\Hr\NewFormController as HrNewFormController;
use App\Http\Controllers\Hr\OfficeRegisterAssetController as HrOfficeRegisterAssetController;
use App\Http\Controllers\Hr\OfficeAssignmentAssetController as HrOfficeAssignmentAssetController;
use App\Http\Controllers\Hr\TrainingDocumentController as HrTrainingDocumentController;
use App\Http\Controllers\Hr\OrgStructureController as HrOrgStructureController;
use App\Http\Controllers\Hr\ReportController as HrReportController;
use App\Http\Controllers\Hr\OfficeAssetController as HrOfficeAssetController;

use Illuminate\Support\Facades\Route;
    Route::group(['prefix' => 'hr','middleware' => ['auth','role:human resource manager|Human Resource Manager']], function() {

    Route::get('dashboard', [HrDashboardController::class, 'index'])->name('hr.dashboard');

    Route::get('new-form-dashboard',[HrDashboardController::class,'newFormDashboard'])->name('hr.new.form.dashboard');

    Route::get('logout', [HrDashboardController::class, 'logout'])->name('hr.logout');


    //User Management
        Route::get('user-list', [HrUserController::class, 'index'])->name('hr.user.index');
        Route::get('user/add', [HrUserController::class, 'create'])->name('hr.user.create');
        Route::post('user/store', [HrUserController::class, 'store'])->name('hr.user.store');
        Route::get('user/edit/{id}', [HrUserController::class, 'edit'])->name('hr.user.edit');
        Route::post('user/update/{id}', [HrUserController::class, 'update'])->name('hr.user.update');
        Route::get('user/delete/{id}', [HrUserController::class, 'destroy'])->name('hr.user.delete');

        Route::post('user-create-notes',[HrUserController::class,'createNotes'])->name('hr.user.createNotes');

        Route::post('store-user-contract-adjustment', [HrUserController::class, 'storeContractAdjustment'])->name('hr.store.user.contract.adjustment');
        Route::post('store-user-company-induction', [HrUserController::class, 'storeCompanyInduction'])->name('hr.store.user.company.induction');
        Route::post('store-user-disciplinary-action', [HrUserController::class, 'storeDisciplinaryAction'])->name('hr.store.user.disciplinary.action');

       /* User Document Upload*/
        Route::post('add-new-document/{id}',[HrUserController::class,'addNewDocument'])->name('hr.add.new.document');


    // new form Routes
        // Contract Adjustment
        Route::get('contract-adjustment-list',[HrNewFormController::class,'index'])->name('hr.contract.adjustment.list');
        Route::get('create-contract-adjustment',[HrNewFormController::class,'createNewContract'])->name('create.new.contract');
        Route::post('store-contract-adjustment', [HrNewFormController::class, 'storeContractAdjustment'])->name('hr.store.contract.adjustment');
        Route::post('all-emplyee-list', [HrNewFormController::class, 'getAllEmployees'])->name('hr.get.all.employees');

        Route::get('contract-edit/{id}', [HrNewFormController::class, 'editContract'])->name('hr.edit.contract');
        Route::post('update-contract-adjustment/{id}', [HrNewFormController::class, 'updateContractAdjustment'])->name('hr.update.contract.adjustment');

        Route::get('deletecontract/{id}', [HrNewFormController::class, 'deleteContract'])->name('hr.contract.delete');

        Route::get('view-contract/{id}',[HrNewFormController::class,'viewContract'])->name('hr.contract.view');
    //Disciplinary Notice
        Route::get('disciplinary-notice-list',[HrNewFormController::class,'disciplinaryList'])->name('hr.disciplinary.notice.list');
        Route::get('create-disciplinary-notice',[HrNewFormController::class,'createNewNotice'])->name('create.new.notice');
        Route::post('store-disciplinary-notice',[HrNewFormController::class,'storeNotice'])->name('hr.store.new.notice');

        Route::get('notice-edit/{id}', [HrNewFormController::class, 'editNotice'])->name('hr.edit.notice');
        Route::post('update-disciplinary-notice/{id}', [HrNewFormController::class, 'updateDisciplinaryNotice'])->name('hr.update.disciplinary.notice');

        Route::get('delete-notice/{id}', [HrNewFormController::class, 'deleteNotice'])->name('hr.notice.delete');
        Route::get('view-notice/{id}',[HrNewFormController::class,'viewNotice'])->name('hr.notice.view');

    //Company Induction
        Route::get('company-induction-list',[HrNewFormController::class,'companyInductionList'])->name('hr.company.induction.list');
        Route::get('create-company-induction',[HrNewFormController::class,'createNewInduction'])->name('create.new.induction');
        Route::post('store-company-induction',[HrNewFormController::class,'storeInduction'])->name('hr.store.new.induction');

        Route::get('induction-edit/{id}', [HrNewFormController::class, 'editInduction'])->name('hr.edit.induction');
        Route::post('update-company-induction/{id}', [HrNewFormController::class, 'updateCompanyInduction'])->name('hr.update.company.induction');
        Route::get('view-induction/{id}',[HrNewFormController::class,'viewInduction'])->name('hr.induction.view');
        Route::get('delete-induction/{id}', [HrNewFormController::class, 'deleteInduction'])->name('hr.induction.delete');

    //Document and register
        Route::get('document-and-forms', [HrNewFormController::class, 'documentAndForms'])->name('hr.document.forms.listing');
        Route::get('documentForm/download', [HrNewFormController::class, 'DownloadDocument'])->name('admin.document.download');

/* Office Asset Register*/
        Route::get('office-assets-list',[HrOfficeRegisterAssetController::class,'index'])->name('hr.office.asset.register.list');
        Route::get('add-office-asset',[HrOfficeRegisterAssetController::class,'addAsset'])->name('hr.office.asset.register.add');
        Route::post('store-office-asset',[HrOfficeRegisterAssetController::class,'storeAsset'])->name('hr.store.office.asset');

        Route::post('get-asset-datatable',[HrOfficeRegisterAssetController::class,'getAssetDatatable'])->name('hr.office.assets.datatable.list');

        Route::get('office-asset-edit/{id}', [HrOfficeRegisterAssetController::class, 'editOfficeAsset'])->name('hr.edit.office.asset');

        Route::post('office-asset-update/{id}', [HrOfficeRegisterAssetController::class, 'updateOfficeAsset'])->name('hr.update.office.asset');


        Route::get('officeAssets/download', [HrOfficeRegisterAssetController::class, 'DownloadOfficeAssets'])->name('admin.office.assets.download');
/* Office Asset Assignment */
        Route::get('office-asset-assignments',[HrOfficeAssignmentAssetController::class,'index'])->name('hr.office.asset.assignments');
        Route::get('add-asset-assignment',[HrOfficeAssignmentAssetController::class,'addNewAssignment'])->name('hr.asset.assignment.add');
        Route::post('store-asset-assignment',[HrOfficeAssignmentAssetController::class,'storeAssetAssignment'])->name('hr.store.asset.assignment');

        Route::post('get-asset-datatable',[HrOfficeAssignmentAssetController::class,'getAssetDatatable'])->name('hr.office.assets.datatable.list');

        Route::get('office-asset-edit/{id}', [HrOfficeAssignmentAssetController::class, 'editOfficeAsset'])->name('hr.edit.office.asset');

        Route::post('office-asset-update/{id}', [HrOfficeAssignmentAssetController::class, 'updateOfficeAsset'])->name('hr.update.office.asset');

        Route::post('check-asset-assign', [HrOfficeAssignmentAssetController::class, 'checkAssetAssign'])->name('hr.check.asset.assignment');

/* training & Document Register */
        Route::get('training-document-register',[HrTrainingDocumentController::class,'index'])->name('hr.training.document.registers');
        Route::get('create-training-document-register',[HrTrainingDocumentController::class,'create'])->name('hr.create.training.document.register');
        Route::post('store-training-register',[HrTrainingDocumentController::class,'storeTrainingRegister'])->name('hr.store.training.register');
        Route::get('training-register-edit/{id}', [HrTrainingDocumentController::class, 'editTrainingRegister'])->name('hr.edit.training.register');
        Route::post('update-training-register/{id}',[HrTrainingDocumentController::class,'updateTrainingRegister'])->name('hr.update.training.register');

        Route::post('delete-training-register',[HrTrainingDocumentController::class,'deleteTrainingRegister'])->name('hr.delete.training.register');

        Route::get('training-document-download', [HrTrainingDocumentController::class, 'DownloadTrainingDocument'])->name('admin.training.document.download');


        Route::get('office-asset-register/index',[HrOfficeAssetController::class,'index'])->name('hr.office.asset.register.index');
        Route::get('office-asset-register/add', [HrOfficeAssetController::class, 'create'])->name('hr.office.asset.register.create');
        Route::post('office-asset-register/store', [HrOfficeAssetController::class, 'store'])->name('hr.office.asset.register.store');
        Route::get('office-asset-register/edit/{id}', [HrOfficeAssetController::class, 'edit'])->name('hr.office.asset.register.edit');
        Route::post('office-asset-register/update/{id}', [HrOfficeAssetController::class, 'update'])->name('hr.office.asset.register.update');
        Route::get('office-asset-register/view/{id}', [HrOfficeAssetController::class, 'show'])->name('hr.office.asset.register.view');
        Route::get('office-asset-register/delete/{id}', [HrOfficeAssetController::class, 'destroy'])->name('hr.office.asset.register.delete');

    /* Org Structure */

         Route::post('orgchart/store', [OrgchartController::class, 'store'])->name('store.org.structure');
         Route::delete('orgchart/{id}', [OrgchartController::class, 'destroy']);
         Route::get('org-structure',[HrOrgStructureController::class,'orgTest'])->name('hr.org-structure');

        Route::post('addNode', [HrOrgStructureController::class, 'addNewNode'])->name('hr.addnodes');
        Route::post('editNode', [HrOrgStructureController::class, 'editNode'])->name('hr.editNodes');

        Route::post('deleteNode', [HrOrgStructureController::class, 'deleteNode'])->name('hr.deleteNode');
    /* User Management*/
    Route::get('my-detail/{id}', [HrUserController::class, 'EditMyDetail'])->name('hr.edit.my.detail');

    Route::post('my-detail/{id}', [HrUserController::class, 'UpdateMyDetail'])->name('hr.update.my.detail');

    Route::get('my-hr/{id}', [HrUserController::class, 'EditMyContract'])->name('hr.edit.my.contract');

    Route::post('my-hr/{id}', [HrUserController::class, 'UpdateMyContract'])->name('hr.update.my.contract');



     /* User Certificates or Qualifications Management */
     Route::get('my-certificates/{id}', [HrUserController::class, 'EditMyCertificates'])->name('hr.edit.my.certificates');
    //  Route::post('user/add-certificates/{id}', [HrUserController::class, 'InsertCertificate'])->name('hr.user.add.certificate');
    Route::post('user/add-certificate', [HrUserController::class, 'InsertCertificate'])->name('hr.user.add.certificate');
     Route::post('user/edit-certificate/{id}', [HrUserController::class, 'EditCertificate'])->name('hr.user.edit.certificate');
     Route::post('user/update-certificate/{id}', [HrUserController::class, 'UpdateCertificate'])->name('hr.user.update.certificate');
     Route::post('user/view-attachment', [HrUserController::class, 'ViewAttachment'])->name('hr.user.view.attachment');
     Route::post('user/store-attachment', [HrUserController::class, 'UploadAttachment'])->name('hr.user.store.attachment');
     Route::post('user/certificate/delete/{id}', [HrUserController::class, 'DestroyCertificate'])->name('hr.user.certificate.delete');

    //Manage Leave route
    // Route::get('leave/list', [HrLeaveController::class, 'index'])->name('hr.leave.list.index');
    Route::get('leave/action/{id}', [HrLeaveController::class, 'AddleaveAction'])->name('hr.leave.user.action');
    // Route::get('leave/view/{id}', [HrLeaveController::class, 'show'])->name('hr.leave.user.show');
    Route::post('leave/action/{id}', [HrLeaveController::class, 'InsertleaveAction'])->name('hr.leave.user.insert.action');
    // Route::post('leave/certificates/{id}', [HrLeaveController::class, 'LeaveCertificates'])->name('hr.leave.user.certificates');
    // Route::get('leave-requests-download', [HrLeaveController::class, 'DownloadLeaveRequest'])->name('admin.leave.request.download');
    Route::get('leave/list/{id?}', [HrLeaveController::class, 'index'])->name('hr.leave.list.index');

    Route::get('leave/add', [HrLeaveController::class, 'create'])->name('hr.leave.user.add');

    Route::post('leave/store', [HrLeaveController::class, 'store'])->name('hr.leave.user.store');

    Route::get('leave/edit/{id}', [HrLeaveController::class, 'edit'])->name('hr.leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [HrLeaveController::class, 'DestroyCertificate'])->name('hr.leave.user.certificate.delete');

    Route::post('leave/update/{id}', [HrLeaveController::class, 'update'])->name('hr.leave.user.update');

    Route::get('leave/view/{id}', [HrLeaveController::class, 'show'])->name('hr.leave.user.show');

    Route::get('leave/delete/{id}', [HrLeaveController::class, 'delete'])->name('hr.leave.delete');

    Route::post('leave/certificates/{id}', [HrLeaveController::class, 'LeaveCertificates'])->name('hr.leave.user.certificates');

    Route::get('leave/export/{id?}', [HrLeaveController::class, 'exportExcel'])->name('hr.leave.user.export');

    //Timesheet management routes
    Route::get('timesheet/list', [HrTimesheetController::class, 'index'])->name('hr.timesheet.list.index');
    Route::post('timesheet/datatable/list', [HrTimesheetController::class, 'getTimesheetDataTable'])->name('hr.timesheet.datatable.list');
    Route::get('timesheet/add', [HrTimesheetController::class, 'create'])->name('hr.timesheet.user.add');
    Route::get('timesheet/action/{id}', [HrTimesheetController::class, 'AddTimeSheetAction'])->name('hr.timesheet.user.action');
    Route::post('timesheet/store', [HrTimesheetController::class, 'store'])->name('hr.timesheet.user.store');
    Route::get('timesheet/edit/{id}', [HrTimesheetController::class, 'edit'])->name('hr.timesheet.user.edit');
    Route::post('timesheet/update/{id}', [HrTimesheetController::class, 'update'])->name('hr.timesheet.user.update');
    Route::get('timesheet/delete/{id}', [HrTimesheetController::class, 'delete'])->name('hr.timesheet.user.delete');
    Route::get('timesheet/show/{id}', [HrTimesheetController::class, 'ShowTimeSheet'])->name('hr.timesheet.user.show');
    Route::get('timesheet/export/{id?}', [HrTimesheetController::class, 'exportExcel'])->name('hr.timesheet.user.export');


    Route::get('timesheet/office/list', [HrTimesheetController::class, 'OfficeTimesheet'])->name('hr.timesheet.list.office.index');

    Route::post('timesheet/office/datatable/list', [HrTimesheetController::class, 'getTimesheetOfficeDataTable'])->name('hr.timesheet.office.datatable.list');

    Route::get('timesheet/office/action/{id}', [HrTimesheetController::class, 'AddOfficeTimeSheetAction'])->name('hr.timesheet.office.action');

    Route::post('timesheet/office/action/{id}', [HrTimesheetController::class, 'getOfficeTimeSheetAction'])->name('hr.timesheet.office.action.data');

    Route::post('timesheet/office/save/{id}', [HrTimesheetController::class, 'SaveOfficeTimeSheetAction'])->name('hr.timesheet.office.save.data');



    Route::get('timesheet/office/week/commencing/{id}', [HrTimesheetController::class, 'getWeekCommencingTimeSheet'])->name('hr.timesheet.office.week.commencing');

    Route::post('timesheet/office/weekend/datatable/list/{id}', [HrTimesheetController::class, 'getTimesheetOfficeWeekendDataTable'])->name('hr.timesheet.office.weekend.datatable.list');

    Route::get('timesheet/office/weekend/{id}/{start_date}/{end_date}', [HrTimesheetController::class, 'ViewOfficeTimeSheetWeekend'])->name('hr.timesheet.office.weekend.view');

    Route::get('timesheet/office/weekend/edit/{id}/{start_date}/{end_date}', [HrTimesheetController::class, 'EditOfficeTimeSheetWeekend'])->name('hr.timesheet.office.weekend.edit');

    Route::post('timesheet/office/update/{id}/{start_date}/{end_date}', [HrTimesheetController::class, 'UpdateOfficeTimeSheetAction'])->name('hr.timesheet.office.update.data');

    Route::post('/timesheet/payment-status/update', [HrTimesheetController::class, 'updatePaymentStatus'])->name('hr.timesheet.payment.update');

    /** Receipt management routes */

    Route::get('receipt/list', [HrReceiptController::class, 'index'])->name('hr.receipt.user.list');
    Route::post('receipt/datatable/list', [HrReceiptController::class, 'ReceiptDatatableList'])->name('hr.receipt.datatable.list');
    Route::get('receipt/add', [HrReceiptController::class, 'create'])->name('hr.receipt.user.add');
    Route::post('receipt/save', [HrReceiptController::class, 'store'])->name('hr.receipt.user.save');
    Route::get('receipt/show/{id}', [HrReceiptController::class, 'show'])->name('hr.receipt.user.show');
    Route::get('receipt/action/{id}', [HrReceiptController::class, 'action'])->name('hr.receipt.user.action');
    Route::post('receipt/save/{id}', [HrReceiptController::class, 'ActionSave'])->name('hr.receipt.user.ActionSave');
    Route::get('receipt/export/{id?}', [HrReceiptController::class, 'exportExcel'])->name('hr.receipt.export');

    // Change  password

    Route::get('change/password', [HrUserController::class, 'ChangePasswordUser'])->name('hr.change.password.index');

    Route::post('change/password', [HrUserController::class, 'UpdatePassword'])->name('hr.change.password.update');


   // Report Routes
   Route::get('report/dashboard',[HrReportController::class,'index'])->name('hr.report.dashboard');

   Route::get('report/employee-register',[HrReportController::class,'employeeRegister'])->name('hr.report.employee.register');

   Route::get('report/office-assignment-register',[HrReportController::class,'officeAssets'])->name('hr.report.office.assets');

   Route::get('report/leave-register',[HrReportController::class,'leaveRegister'])->name('hr.report.leave.register');

   Route::get('report/document-register',[HrReportController::class,'documentRegister'])->name('hr.report.document.register');

   Route::get('report/timesheet-register',[HrReportController::class,'timesheetRegister'])->name('hr.report.timesheet.register');


   /** Daily Diary Entry Management routes */
   Route::get('diary/list', [HrDiaryController::class, 'index'])->name('hr.diary.list');
   Route::post('diary/datatable/', [HrDiaryController::class, 'DiaryDatatable'])->name('hr.diary.datatable');

   Route::get('diary/add', [HrDiaryController::class, 'add'])->name('hr.diary.add');
   Route::get('diary/create/{date}/{id}/{identifier}', [HrDiaryController::class, 'create'])->name('hr.diary.create');
   Route::post('diary/submitted/user', [HrDiaryController::class, 'getSubmittedUser'])->name('hr.diary.submitted.user');
   Route::get('diary/labour/create/{date?}/{id?}/{type?}/{identifier?}', [HrDiaryController::class, 'labourCreate'])->name('hr.diary.labour.create');
   Route::post('diary/labour/store/{date}/{id}/{type}/{identifier}', [HrDiaryController::class, 'labourStore'])->name('hr.diary.labour.store');

   Route::get('diary/labour/get-labour-neo-latest-record', [HrDiaryController::class, 'getLabourNeoLatestRecord'])->name('hr.diary.labour.getLabourNeoLatestRecord');

    Route::get('diary/labour/get-labour-hire-latest-record', [HrDiaryController::class, 'getLabourHireLatestRecord'])->name('hr.diary.labour.getLabourHireLatestRecord');

    Route::get('diary/labour/get-material-latest-record', [HrDiaryController::class, 'getMaterialLatestRecord'])->name('hr.diary.material.getMaterialLatestRecord');

    Route::get('diary/labour/get-dry-plant-latest-record', [HrDiaryController::class, 'getDryPlantLatestRecord'])->name('hr.diary.dry.plant.getDryPlantLatestRecord');

    Route::get('diary/get-subcontractor-latest-record', [HrDiaryController::class, 'getSubcontractorLatestRecord'])->name('hr.diary.subcontractor.getSubcontractorLatestRecord');

   Route::get('diary/plant/create/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'PlantCreate'])->name('hr.diary.plant.create');
   Route::post('diary/plant/store/{date}/{id}/{identifier}', [HrDiaryController::class, 'PlantStore'])->name('hr.diary.plant.store');
   Route::get('diary/material/create/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'MaterialCreate'])->name('hr.diary.material.create');
   Route::post('diary/material/store/{date}/{id}/{identifier}', [HrDiaryController::class, 'MaterialStore'])->name('hr.diary.material.store');

   Route::get('diary/labour/list/{type}/{identifier}', [HrDiaryController::class, 'LabourList'])->name('hr.diary.labour.list');
   Route::post('diary/labour/list/{type}/{identifier}', [HrDiaryController::class, 'LabourDataTableList'])->name('hr.diary.labour.datatable.list');
   Route::get('diary/labour/edit/{date}/{id}/{type}/{identifier}', [HrDiaryController::class, 'labourEdit'])->name('hr.diary.labour.edit');
   Route::get('diary/labour/show/{date?}/{id?}/{type?}/{identifier?}', [HrDiaryController::class, 'labourShow'])->name('hr.diary.labour.show');
   Route::post('diary/labour/update/{date}/{id}/{type}/{identifier}', [HrDiaryController::class, 'labourUpdate'])->name('hr.diary.labour.update');


   Route::get('diary/plant/list/{identifier}', [HrDiaryController::class, 'PlantList'])->name('hr.diary.plant.list');
   Route::post('diary/plant/list/{identifier}', [HrDiaryController::class, 'PlantDataTableList'])->name('hr.diary.plant.datatable.list');
   Route::get('diary/plant/edit/{date}/{id}/{identifier}', [HrDiaryController::class, 'plantEdit'])->name('hr.diary.plant.edit');
   Route::get('diary/plant/show/{date}/{id}/{identifier}', [HrDiaryController::class, 'plantShow'])->name('hr.diary.plant.show');
   Route::post('diary/plant/update/{date}/{id}/{identifier}', [HrDiaryController::class, 'plantUpdate'])->name('hr.diary.plant.update');

   Route::get('diary/material/list/{identifier}', [HrDiaryController::class, 'MaterialList'])->name('hr.diary.material.list');
   Route::post('diary/material/list/{identifier}', [HrDiaryController::class, 'MaterialDataTableList'])->name('hr.diary.material.datatable.list');
   Route::get('diary/material/edit/{date}/{id}/{identifier}', [HrDiaryController::class, 'MaterialEdit'])->name('hr.diary.material.edit');
   Route::get('diary/material/show/{date}/{id}/{identifier}', [HrDiaryController::class, 'MaterialShow'])->name('hr.diary.material.show');
   Route::post('diary/material/update/{date}/{id}/{identifier}', [HrDiaryController::class, 'MaterialUpdate'])->name('hr.diary.material.update');
   Route::post('diary/submit/{date}/{id}/{identifier}', [HrDiaryController::class, 'DiarySave'])->name('hr.diary.save');
   Route::post('diary/action/{date}/{id}/{identifier}', [HrDiaryController::class, 'DiaryAction'])->name('hr.diary.action');


   Route::get('diary/subcontractor/list/{identifier}', [HrDiaryController::class, 'SubcontractorList'])->name('hr.diary.subcontractor.list');
   Route::get('diary/subcontractor/create/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'subcontractorCreate'])->name('hr.diary.subcontractor.create');
   Route::post('diary/subcontractor/store/{date}/{id}/{identifier}', [HrDiaryController::class, 'SubcontractorStore'])->name('hr.diary.subcontractor.store');
   Route::post('diary/subcontractor/list/{identifier}', [HrDiaryController::class, 'SubcontractorDataTableList'])->name('hr.diary.subcontractor.datatable.list');
   Route::get('diary/subcontractor/show/{date}/{id}/{identifier}', [HrDiaryController::class, 'subcontractorShow'])->name('hr.diary.subcontractor.show');

   Route::get('diary/subcontractor/edit/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'subcontractorEdit'])->name('hr.diary.subcontractor.edit');
    Route::post('diary/subcontractor/update/{date}/{id}/{identifier}', [HrDiaryController::class, 'SubcontractorUpdate'])->name('hr.diary.subcontractor.update');

   Route::get('diary/form/list', [HrDiaryController::class, 'FormList'])->name('hr.diary.form.list');
   Route::get('diary/form/create/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'formCreate'])->name('hr.diary.form.create');
   Route::post('diary/form/store/{date}/{id}/{identifier}', [HrDiaryController::class, 'formStore'])->name('hr.diary.form.store');
    Route::get('diary/form/show/{date}/{id}/{identifier}', [HrDiaryController::class, 'formShow'])->name('hr.diary.form.show');

    Route::get('diary/minor/plant/list', [HrDiaryController::class, 'minorPlantList'])->name('hr.diary.minor.plant.list');
    Route::get('diary/minor/plant/create/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'minorPlantCreate'])->name('hr.diary.minor.plant.create');
    Route::post('diary/minor/plant/store/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'minorPlantStore'])->name('hr.diary.minor.plant.store');

    Route::get('diary/minor/plant/edit/{date}/{id}/{identifier}', [HrDiaryController::class, 'MinorPlantEdit'])->name('hr.diary.minor.plant.edit');
    Route::get('diary/minor/plant/show/{date?}/{id?}/{identifier?}', [HrDiaryController::class, 'MinorPlantShow'])->name('hr.diary.minor.plant.show');
    Route::post('diary/minor/plant/update/{date}/{id}/{identifier}', [HrDiaryController::class, 'MinorPlantUpdate'])->name('hr.diary.minor.plant.update');


   Route::post('diary/status/update/', [HrDiaryController::class, 'DiaryStatusUpdate'])->name('hr.diary.status.update');

});

