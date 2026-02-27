<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LeaveController;
use App\Http\Controllers\Api\TimeSheetController;
use App\Http\Controllers\Api\ReceiptController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\RegisterProjectController;
use App\Http\Controllers\Api\VariationController;
use App\Http\Controllers\Api\EOTController;
use App\Http\Controllers\Api\ClaimSummaryController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\DocketController;
use App\Http\Controllers\Api\SubcontractorController;
use App\Http\Controllers\Api\ProjectPlantController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\ClaimProgressScheduleController;
use App\Http\Controllers\Api\ProjectClaimsInvoiceSummariesController;
use App\Http\Controllers\Api\PaymentRuleController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\CashflowRegisterController;
use App\Http\Controllers\Api\DiaryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ForecastController;
use App\Http\Controllers\Api\NewFormController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [LoginController::class, 'login']);
Route::post('forget-password', [UserController::class, 'forgetPassword']);
Route::post('resend-otp', [UserController::class, 'resendOtp']);
Route::post('verify-forgot-password', [UserController::class, 'OTPForgetPassword']);
Route::post('reset-password', [UserController::class, 'changeForgotPassword']);


Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('check-login', [UserController::class, 'checkLogin']);
    Route::get('user-certificate-title-list', [UserController::class, 'getUserCertificateTitle']);

    /** My Detail Api */
    Route::post('update-my-detail', [UserController::class, 'updateMyDetail']);

    /** My Contract Api */
    Route::get('employment-type-list', [UserController::class, 'getEmploymentTypeList']);
    Route::get('payment-frequency-list', [UserController::class, 'getPaymentFrequencyList']);
    Route::get('timesheet-required-list', [UserController::class, 'getTimeSheetRequiredList']);
    Route::post('update-my-contract', [UserController::class, 'updateMyContract']);

    /** My Certificate Api */
    Route::get('my-certificates', [UserController::class, 'getCertificates']);
    Route::post('insert-certificate', [UserController::class, 'insertCertificate']);
    Route::get('edit-certificate', [UserController::class, 'editCertificate']);
    Route::post('update-certificate', [UserController::class, 'updateCertificate']);
    Route::get('delete-certificate', [UserController::class, 'deleteCertificate']);

    /** Document List for field user */

    Route::get('my-document', [UserController::class, 'getDocuments']);
    Route::get('document-type', [UserController::class, 'getDocumentType']);
    Route::get('job-number-list', [UserController::class, 'getJobNumberList']);
    Route::post('add-document', [UserController::class, 'AddDocument']);
    Route::get('delete-document', [UserController::class, 'DeleteDocumentFile']);

    Route::get('my-photo', [UserController::class, 'getPhotos']);
    Route::post('add-photo', [UserController::class, 'AddImage']);
    Route::get('delete-photo', [UserController::class, 'DeletePhoto']);
    Route::get('labour-position-list', [UserController::class, 'labourPositionList']);
    Route::get('diary-labour-list', [UserController::class, 'DiaryLabourList']);
    /** Leave request upload form api for field user */

    Route::get('manager-list', [LeaveController::class, 'getManagers']);
    Route::post('leave-upload', [LeaveController::class, 'insertLeaveUpload']);
    Route::get('leave-list', [LeaveController::class, 'getLeaveList']);
    Route::post('leave-action', [LeaveController::class, 'ActionLeave']);

    /** Upload TimeSheet request upload form api for field user */
    Route::post('timesheet-upload', [TimeSheetController::class, 'insertTimeSheet']);
    Route::get('project-number-list', [TimeSheetController::class, 'getProjectNo']);
    Route::get('project-code-list', [TimeSheetController::class, 'getProjectCode']);
    Route::get('timesheet-list', [TimeSheetController::class, 'getTimeSheetList']);
    Route::get('update-timesheet-status', [TimeSheetController::class, 'updateTimeSheetStatus']);

    /** Upload Receipt request from field user */

    Route::get('receipt-type-list', [ReceiptController::class, 'getReceiptType']);
    Route::post('receipt-upload', [ReceiptController::class, 'insertReceipt']);
    Route::get('receipt-list', [ReceiptController::class, 'getReceiptList']);
    Route::get('card-detail', [ReceiptController::class, 'getCardDetailList']);
    Route::get('update-receipt-status', [ReceiptController::class, 'updateRecieptStatus']);
    Route::post('receipt-action', [LeaveController::class, 'ReceiptLeave']);

    /** Project Upload for Manager User */

    Route::prefix('project')->group(function () {
        Route::get('get-latest-project', [ProjectController::class, 'getLatestProject']);
        Route::get('auto-generate-project-number', [ProjectController::class, 'getAutoGenerateProjectNumber']);
        Route::get('client-list', [ProjectController::class, 'getClients']);
        Route::post('add-setup', [ProjectController::class, 'SaveProjectSetup']);
        Route::post('client-assign', [ProjectController::class, 'SaveClient']);
        Route::post('add-client', [ClientController::class, 'AddNewClient']);
        Route::get('supervisor-list', [ProjectController::class, 'getSupervisor']);
        Route::post('add-project-manager', [ProjectController::class, 'AssignProjectManager']);
        Route::get('contract-type', [ProjectController::class, 'getContractType']);
        Route::get('payment-term', [ProjectController::class, 'getPaymentTermList']);
        Route::post('add-contract-detail', [ProjectController::class, 'AddContractDetail']);
        Route::get('gst-rate-list', [ProjectController::class, 'getGSTRates']);
        Route::post('add-schedule-rates', [ProjectController::class, 'SaveScheduleOfRates']);
        Route::get('completion-list', [ProjectController::class, 'getCompletionList']);
        Route::post('add-bank-guarantee', [ProjectController::class, 'SaveBankGuarantee']);
        Route::post('add-cash-retentions', [ProjectController::class, 'SaveCashRetentions']);
        Route::get('pricing-schedule-sample-url', [ProjectController::class, 'getPriceScheduleSampleUrl']);
        Route::post('import-pricing-schedule', [ProjectController::class, 'SavePricingSchedule']);
        Route::get('assign-code-list', [ProjectController::class, 'getAssignCodeList']);
        Route::post('add-assign-code', [ProjectController::class, 'SaveAssignCodes']);
        Route::get('pricing-schedule-list', [ProjectController::class, 'getPricingSchedule']);
        Route::get('code-list', [ProjectController::class, 'getCodeList']);
        Route::post('update-pricing-schedule', [ProjectController::class, 'UpdatePricingSchedule']);
        Route::get('supplier-list', [ProjectController::class, 'getSupplierList']);
        Route::get('material-list', [ProjectController::class, 'getMaterialList']);
        Route::post('material-save', [ProjectController::class, 'MaterialSave']);
        Route::get('delete-material', [ProjectController::class, 'deleteMaterial']);
        Route::get('asset-list', [ProjectController::class, 'getAssetList']);
        Route::get('asset-type-list', [ProjectController::class, 'getAssetTypeList']);
        Route::get('plant-list', [ProjectController::class, 'getPlantsList']);
        Route::post('plant-save', [ProjectController::class, 'PlantSave']);
        Route::get('delete-plant', [ProjectController::class, 'deletePlant']);
        Route::get('field-list', [ProjectController::class, 'getFieldList']);
        Route::post('add-labour', [ProjectController::class, 'AddLabour']);
        Route::get('labour-list', [ProjectController::class, 'getLabourList']);
        Route::get('delete-labour', [ProjectController::class, 'deleteLabour']);
        Route::get('project-list', [ProjectController::class, 'getProjectList']);
        Route::post('add-to-diary', [ProjectController::class, 'AddToDiary']);

        // My Project Register Routes

        Route::get('register-project-list', [RegisterProjectController::class, 'RegisterProjectList']);
        Route::get('variation-fields', [VariationController::class, 'getVariationFields']);
        Route::post('add-variation', [VariationController::class, 'AddVariation']);
        Route::get('variation-list', [VariationController::class, 'VariationList']);
        Route::get('variation-download', [VariationController::class, 'DownloadVariation']);

        Route::get('eot-fields', [EOTController::class, 'getEotFields']);
        Route::post('add-eot', [EOTController::class, 'AddEot']);
        Route::get('eot-list', [EOTController::class, 'EotList']);
        Route::get('eot-download', [EOTController::class, 'DownloadEOT']);

        Route::post('add-claim-payment-summary', [ClaimSummaryController::class, 'AddClaimPaymentSummary']);
        Route::get('claim-payment-summary-list', [ClaimSummaryController::class, 'getClaimPaymentSummaryList']);

        // Claims progress schedule
        Route::get('claim-progress-schedule-list', [ClaimProgressScheduleController::class, 'ClaimProgressScheduleList']);
        Route::post('claim-progress-schedule-save', [ClaimProgressScheduleController::class, 'ClaimProgressScheduleSave']);

        // Project claim Invoice Summary
        Route::get('project-claim-tax-invoice', [ProjectClaimsInvoiceSummariesController::class, 'ProjectClaimsTaxInvoice']);
        Route::post('project-claim-tax-invoice-save', [ProjectClaimsInvoiceSummariesController::class, 'ProjectClaimsTaxInvoiceSave']);
        Route::get('job-cost-control-list',[ProjectController::class, 'getJobCostControlList']);
    });

    Route::get('supplier-category-list', [SupplierController::class, 'getSupplierCategoryList']);
    Route::post('supplier-save', [SupplierController::class, 'SaveSupplier']);
    Route::get('supplier-list', [SupplierController::class, 'getSupplierList']);
    Route::get('supplier-download', [SupplierController::class, 'DownloadSupplier']);

    //Dockets Routes
    Route::post('docket-save', [DocketController::class, 'AddDocket']);
    Route::get('docket-list', [DocketController::class, 'DocketList']);
    Route::post('add-to-invoice', [DocketController::class, 'AddToInvoice']);

     //Subcontractor Routes
    Route::get('subcontractor-name-list', [SubcontractorController::class, 'SubcontractorNameList']);
    Route::get('subcontractor-work-type-list', [SubcontractorController::class, 'SubcontractorTypeOfWorkList']);
    Route::post('subcontractor-save', [SubcontractorController::class, 'SubcontractorSave']);
    Route::get('subcontractor-list', [SubcontractorController::class, 'SubcontractorList']);

     // Plants Routes
    Route::get('unit-list', [UnitController::class, 'getUnitList']);
    Route::post('payment-rule-save', [PaymentRuleController::class, 'PaymentRuleSave']);
    Route::get('payment-rule-list', [PaymentRuleController::class, 'PaymentRuleList']);

     // Invoice Routes
    Route::post('invoice-save', [InvoiceController::class, 'AddInvoice']);
    Route::get('invoice-list', [InvoiceController::class, 'InvoiceList']);
    Route::get('account-list', [InvoiceController::class, 'getAccountUsers']);
    Route::get('invoice-category-list', [InvoiceController::class, 'getInvoiceCategories']);
    Route::get('invoice-item-list', [InvoiceController::class, 'getInvoiceItems']);
    Route::get('invoice-tax-summary', [InvoiceController::class, 'InvoiceTaxSummaryList']);
    Route::get('invoice-status-list', [InvoiceController::class, 'getInvoiceStatusList']);
    Route::get('invoice-coded-to-list', [InvoiceController::class, 'getInvoiceCodedToList']);
    Route::get('invoice-job-code-list', [InvoiceController::class, 'getInvoiceJobCodeList']);
    Route::post('invoice-approval', [InvoiceController::class, 'AddInvoiceApproval']);


     //Cashflow
    Route::post('save-spend-money', [CashflowRegisterController::class, 'SaveSpendMoney']);
    Route::get('spend-money-list', [CashflowRegisterController::class, 'getSpendMoneyList']);
    Route::post('save-direct-debit', [CashflowRegisterController::class, 'SaveDirectDebit']);
    Route::get('direct-debit-list', [CashflowRegisterController::class, 'getDirectDebitList']);
    Route::get('recurring-list', [CashflowRegisterController::class, 'getRecurringList']);

     //Daily Diary Labour
    Route::get('employee-list', [DiaryController::class, 'getEmployeeList']);
    Route::get('diary-identifier', [DiaryController::class, 'getIdentifier']);
    Route::get('allowance-list', [DiaryController::class, 'getAllowanceList']);
    Route::post('diary-labour-save', [DiaryController::class, 'DiaryLabourSave']);
    Route::get('diary-labour-list', [DiaryController::class, 'DiaryLabourList']);

     //Daily Diary Plant
    Route::get('plant-type-list', [DiaryController::class, 'getPlantTypeList']);
    Route::post('diary-plant-save', [DiaryController::class, 'DiaryPlantSave']);
    Route::get('diary-plant-list', [DiaryController::class, 'getDiaryPlantList']);

     //Daily Diary Material
    Route::get('material-product-list', [DiaryController::class, 'geMaterialProductList']);
    Route::post('diary-material-save', [DiaryController::class, 'DiaryMaterialSave']);

    Route::get('diary-assigned-list', [DiaryController::class, 'DiaryAssignedList']);
    Route::get('diary-list', [DiaryController::class, 'DiaryList']);
    Route::get('diary-list-new', [DiaryController::class, 'DiaryListNew']);
    Route::post('diary-final-save', [DiaryController::class, 'DiaryFinalSave']);
    Route::post('diary-process', [DiaryController::class, 'DiaryProcessSave']);

    //Diary Products
    Route::get('product-list', [DiaryController::class, 'productList']);
    Route::get('product-category-list', [DiaryController::class, 'productCategoryList']);

    //Diary Subcontractors
    Route::post('create-diary-subcontractor',[DiaryController::class,'submitDiarySubcontractor']);

    //Form diary
    Route::post('create-diary-form',[DiaryController::class,'submitDiaryForm']);


    Route::post('send-notification',[NotificationController::class, 'sendNotification']);
    Route::get('get-notification-list',[NotificationController::class, 'get_notification_list']);
    Route::post('delete-notification',[NotificationController::class, 'deleteNotification']);


    Route::post('create-forecast-setup',[ForecastController::class,'createForecastSetup']);
    Route::post('create-forecast-report',[ForecastController::class,'createForecastReport']);

    Route::get('get-contract-listing',[NewFormController::class,'getContractListing']);

});
