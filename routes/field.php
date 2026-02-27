<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Field\DashboardController as FieldDashboardController;
use App\Http\Controllers\Field\UserController as ProfileUserController;
use App\Http\Controllers\Field\LeaveController as FieldLeaveController;
use App\Http\Controllers\Field\TimesheetController as FieldTimesheetController;
use App\Http\Controllers\Field\ReceiptController as FieldReceiptController;
use App\Http\Controllers\Field\DocketController as FieldDocketController;
use App\Http\Controllers\Field\ExpenseClaimController as FieldExpenseClaimController;


Route::group(['middleware' => ['auth', 'role:Field Staff|field staff']], function () {
    Route::get('dashboard', [FieldDashboardController::class, 'index'])->name('dashboard');

    Route::get('logout', [FieldDashboardController::class, 'logout'])->name('logout');

    Route::get('profile/dashboard', [ProfileUserController::class, 'index'])->name('profile.dashboard.index');

    Route::get('my-detail/{id}', [ProfileUserController::class, 'EditMyDetail'])->name('profile.edit.my.detail');

    Route::post('my-detail/{id}', [ProfileUserController::class, 'UpdateMyDetail'])->name('profile.update.my.detail');

    Route::get('my-contract/{id}', [ProfileUserController::class, 'EditMyContract'])->name('profile.edit.my.contract');

    Route::post('my-contract/{id}', [ProfileUserController::class, 'UpdateMyContract'])->name('profile.update.my.contract');

    Route::get('my-certificates/{id}', [ProfileUserController::class, 'EditMyCertificates'])->name('profile.edit.my.certificates');

    Route::post('user/add-certificates/{id}', [ProfileUserController::class, 'InsertCertificate'])->name('profile.user.add.certificate');

    Route::post('user/edit-certificate/{id}', [ProfileUserController::class, 'EditCertificate'])->name('profile.user.edit.certificate');

    Route::post('user/update-certificate/{id}', [ProfileUserController::class, 'UpdateCertificate'])->name('profile.user.update.certificate');

    Route::post('user/view-attachment', [ProfileUserController::class, 'ViewAttachment'])->name('profile.user.view.attachment');

    Route::post('user/store-attachment', [ProfileUserController::class, 'UploadAttachment'])->name('profile.user.store.attachment');

    Route::post('user/certificate/delete/{id}', [ProfileUserController::class, 'DestroyCertificate'])->name('profile.user.certificate.delete');

    Route::get('field-form/list', [ProfileUserController::class, 'getdocument'])->name('document.user.list');

    Route::post('field-form/datatable/list', [ProfileUserController::class, 'DocumentDatatableList'])->name('document.datatable.list');

    Route::get('field-form/add', [ProfileUserController::class, 'addDocument'])->name('document.user.add');

    Route::post('field-form/store', [ProfileUserController::class, 'DocumentStore'])->name('document.user.store');

    Route::get('field-form/edit/{id}', [ProfileUserController::class, 'editDocument'])->name('document.user.edit');

    Route::post('field-form/delete/file/{id}', [ProfileUserController::class, 'DestroyCertificate'])->name('document.user.file.delete');

    Route::post('field-form/update/{id}', [ProfileUserController::class, 'DocumentUpdate'])->name('document.user.update');

    Route::get('field-form/export/{id?}', [ProfileUserController::class, 'exportFieldFormExcel'])->name('field.form.export');

    // Manage Photos

    Route::get('photo/list', [ProfileUserController::class, 'getPhoto'])->name('photo.user.list');

    Route::post('photo/datatable/list', [ProfileUserController::class, 'PhotoDatatableList'])->name('photo.datatable.list');

    Route::get('photo/add', [ProfileUserController::class, 'addPhoto'])->name('photo.user.add');

    Route::post('photo/store', [ProfileUserController::class, 'PhotoStore'])->name('photo.user.store');

    Route::get('photo/edit/{id}', [ProfileUserController::class, 'editPhoto'])->name('photo.user.edit');

    Route::get('photo/delete/file/{id}', [ProfileUserController::class, 'DeletePhotoFile'])->name('photo.user.file.delete');

    Route::post('photo/update/{id}', [ProfileUserController::class, 'PhotoUpdate'])->name('photo.user.update');



    //Leave management routes

    Route::get('leave/list', [FieldLeaveController::class, 'index'])->name('leave.list.index');

    Route::get('leave/add', [FieldLeaveController::class, 'create'])->name('leave.user.add');

    Route::post('leave/store', [FieldLeaveController::class, 'store'])->name('field.leave.user.store');

    Route::get('leave/edit/{id}', [FieldLeaveController::class, 'edit'])->name('leave.user.edit');

    Route::get('leave/certificate/delete/{id}', [FieldLeaveController::class, 'DestroyCertificate'])->name('leave.user.certificate.delete');

    Route::post('leave/update/{id}', [FieldLeaveController::class, 'update'])->name('leave.user.update');

    Route::get('leave/view/{id}', [FieldLeaveController::class, 'show'])->name('leave.user.show');

    Route::get('leave/delete/{id}', [FieldLeaveController::class, 'delete'])->name('leave.delete');

    Route::post('leave/certificates/{id}', [FieldLeaveController::class, 'LeaveCertificates'])->name('leave.user.certificates');

    Route::get('leave/export/{id?}', [FieldLeaveController::class, 'exportExcel'])->name('leave.user.export');

    Route::post('/leave/{id}/accept', [FieldLeaveController::class, 'accept'])->name('leave.user.accept');

    //Timesheet management routes

    Route::get('timesheet/list', [FieldTimesheetController::class, 'index'])->name('timesheet.list.index');

    Route::post('timesheet/datatable/list', [FieldTimesheetController::class, 'getTimesheetDataTable'])->name('timesheet.datatable.list');

    Route::get('timesheet/add', [FieldTimesheetController::class, 'create'])->name('timesheet.user.add');

    Route::post('timesheet/store', [FieldTimesheetController::class, 'store'])->name('timesheet.user.store');

    Route::get('timesheet/edit/{id}', [FieldTimesheetController::class, 'edit'])->name('timesheet.user.edit');

    Route::post('timesheet/update/{id}', [FieldTimesheetController::class, 'update'])->name('timesheet.user.update');

    Route::get('timesheet/delete/{id}', [FieldTimesheetController::class, 'delete'])->name('timesheet.user.delete');

    Route::get('timesheet/show/{id}', [FieldTimesheetController::class, 'ShowTimeSheet'])->name('timesheet.user.show');

    Route::get('/admin/timesheets/export/{id?}', [FieldTimesheetController::class, 'exportExcel'])->name('timesheets.export');

    /** Receipt management routes */

    Route::get('receipt/list', [FieldReceiptController::class, 'index'])->name('receipt.user.list');

    Route::post('receipt/datatable/list', [FieldReceiptController::class, 'ReceiptDatatableList'])->name('receipt.datatable.list');

    Route::get('receipt/add', [FieldReceiptController::class, 'create'])->name('receipt.user.add');

    Route::post('receipt/save', [FieldReceiptController::class, 'store'])->name('receipt.user.save');

    Route::get('/get-receipt-type-cards/{id}', [FieldReceiptController::class, 'getReceiptTypeCards'])->name('receipt.user.getReceiptTypeCards');

    Route::get('receipt/show/{id}', [FieldReceiptController::class, 'show'])->name('receipt.user.show');
    Route::get('receipt/export/{id?}', [FieldReceiptController::class, 'exportExcel'])->name('receipt.user.export');


    /** Expanse Claim Receipt management routes */

    Route::get('expense-claim/list', [FieldExpenseClaimController::class, 'index'])->name('expense.claim.user.list');

    Route::post('expense-claim/datatable/list', [FieldExpenseClaimController::class, 'ReceiptDatatableList'])->name('expense.claim.datatable.list');

    Route::get('expense-claim/add', [FieldExpenseClaimController::class, 'create'])->name('expense.claim.user.add');

    Route::post('expense-claim/save', [FieldExpenseClaimController::class, 'store'])->name('expense.claim.user.save');

    Route::get('expense-claim/show/{id}', [FieldExpenseClaimController::class, 'show'])->name('expense.claim.user.show');

    Route::get('expense-claim/get-supplier-options', [FieldExpenseClaimController::class, 'getSupplierOptions'])->name('expense.claim.getSupplierOptions');

    Route::get('expense-claim/edit/{id}', [FieldExpenseClaimController::class, 'edit'])->name('expense.claim.user.edit');

    Route::post('expense-claim/update/{id}', [FieldExpenseClaimController::class, 'update'])->name('expense.claim.user.update');

    Route::get('expense-claim/export/{id?}', [FieldExpenseClaimController::class, 'exportExcel'])->name('expense.claim.user.export');

    // Change  password

    Route::get('change/password', [ProfileUserController::class, 'ChangePasswordUser'])->name('profile.change.password.index');

    Route::post('change/password', [ProfileUserController::class, 'UpdatePassword'])->name('profile.change.password.update');

    // Docket

    Route::get('docket/list', [FieldDocketController::class, 'index'])->name('field.docket.index');
    Route::get('docket/add', [FieldDocketController::class, 'create'])->name('docket.field.create');
    Route::post('docket/store', [FieldDocketController::class, 'store'])->name('docket.field.store');
    Route::get('docket/edit/{id}', [FieldDocketController::class, 'edit'])->name('docket.field.edit');
    Route::get('docket/view/{id}', [FieldDocketController::class, 'show'])->name('docket.field.view');
    Route::post('docket/update/{id}', [FieldDocketController::class, 'Update'])->name('docket.field.update');
    Route::get('docket/export/{id?}', [FieldDocketController::class, 'exportDocketExcel'])->name('docket.field.export');
});
