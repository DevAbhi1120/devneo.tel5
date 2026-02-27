<?php

namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use App\Models\{ProjectDirectDebits,ProjectSpendMoney,Receipts,ProjectClaimsInvoices,ProjectCodeCategories};
use App\Http\Traits\{ProjectTrait};

class CashFlowController extends Controller
{
    use ProjectTrait;
    
    public function InvoiceList(){
        $invoices    = ProjectClaimsInvoices::with('project')->paginate(10);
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
        }
        $total = isset($invoices) && $invoices ? $invoices->pluck('total')->sum() : 0;
        return view('manager.cash_flow.invoices.index',compact('invoices','total'));
    }

    public function RecipetList(){
        $receipts         = Receipts::with('field_user')->get();
        $totalClaimedValue = isset($receipts) && $receipts ? $receipts->pluck('claimed_value')->sum() : 0;
        $totalValueExGst = isset($receipts) && $receipts ? $receipts->pluck('value_ex_gst')->sum() : 0;
        return view('manager.cash_flow.receipt.index',compact('receipts','totalClaimedValue','totalValueExGst'));
    }

    public function DebitList(){
        $count      =  ProjectDirectDebits::count();
        $directDebits      = ProjectDirectDebits::with('supplier_name')->paginate(50);
        return view('manager.cash_flow.debit_list.index',compact('count','directDebits'));
    }

    public function DirectDebitList(){
        $count      =  ProjectDirectDebits::count();
        return view('manager.cash_flow.direct_debit.index',compact('count'));
    }

    public function ShowSpendMoneyList(){
        $spendMoneyList      = ProjectSpendMoney::with(['supplier_name','getCategoryData'])->paginate(50);
        $allCodesCategories=ProjectCodeCategories::get();
        return view('manager.cash_flow.spend_money.list',compact('spendMoneyList','allCodesCategories'));
    }
}
