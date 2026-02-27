<?php

namespace App\Http\Controllers\ConstructionManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Projects,Receipts,ReceiptStatus,ProjectClaimsInvoices,InvoiceProcess,ProjectDirectDebits,ProjectSpendMoney,ProjectCodeCategories,ClaimPaymentSummaries};
use Illuminate\Support\Carbon;


class CashflowReportController extends Controller
{

    public function index(){
        return view('construction_manager.report.cashflow.index');
    }

    #@====Invoice Summary ===@#
    public function invoiceSummary(){

        $invoices    = InvoiceProcess::with('supplier','project_category_Data')->paginate(20);
        foreach ($invoices  as $row){
            if($row->status == 1){
                $row->status                         = 'Pending';
            }else if($row->status == 2){
                $row->status                         = 'Approved';
            }else if($row->status == 3){
                $row->status                        = 'Processed';
            }else if($row->status == 4){
                $row->status                         = 'Paid';
            }else if($row->status == 5){
                $row->status                        = 'Overdue';
            }else if($row->status == 6){
                $row->status                       = 'Part-Paid';
            }else if($row->status == 7){
                $row->status                        = 'Pending';
            }
            if($row->project_category_Data->category_id==1){
                $row->category="Labour Hire";
            }else{
                $row->category="Plant Hire";
            }
            $row->supplier_name=ucwords($row->supplier->name);
        }
        // echo "<pre>";
        // print_r($invoices->supplier);die;
        return view('construction_manager.report.cashflow.invoice_summary',compact('invoices'));
    }
    #@====Reciept Register ===@#
    public function recieptRegister(){
        $allReceipts   = Receipts::with('field_user')->get();
        return view('construction_manager.report.cashflow.reciept_register',compact('allReceipts'));
    }
    #@====Direct Debit  ===@#
    public function directDebit(){
        $count      =  ProjectDirectDebits::count();
        $directDebits      = ProjectDirectDebits::with('supplier_name')->paginate(50);
        return view('construction_manager.report.cashflow.direct_debit',compact('count','directDebits'));
    }
    #@====Spend Money ===@#
    public function spendMoney(){
        $spendMoneyList      = ProjectSpendMoney::with(['supplier_name','getCategoryData'])->paginate(50);
        $allCodesCategories = ProjectCodeCategories::get();
        return view('construction_manager.report.cashflow.spend_money',compact('spendMoneyList','allCodesCategories'));
    }
    #@====Recieve Money Register ===@#
    public function receiveMoney(){
        $receiveMoneyList      = ClaimPaymentSummaries::with('gst_rate')->paginate(50);

        foreach ($receiveMoneyList  as $row){
            if($row->status == 1){
                $row->status                         = 'Pending';
            }else if($row->status == 2){
                $row->status                         = 'Approved';
            }else if($row->status == 3){
                $row->status                        = 'Processed';
            }else if($row->status == 4){
                $row->status                         = 'Paid';
            }else if($row->status == 5){
                $row->status                        = 'Overdue';
            }else if($row->status == 6){
                $row->status                       = 'Part-Paid';
            }else if($row->status == 7){
                $row->status                        = 'Pending';
            }
        }
        $allCodesCategories = ProjectCodeCategories::get();
        return view('construction_manager.report.cashflow.receive_money',compact('receiveMoneyList','allCodesCategories'));
    }
}
