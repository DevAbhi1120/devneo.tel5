<?php

namespace App\Http\Controllers\ConstructionManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\{User,Supplier,SupplierCategories,Projects,Assets,SubContractors,ProjectDirectDebits,ProjectDirectDebitDataCategories,ProjectSpendMoney,ProjectDirectDebitDocuments,Receipts,ProjectClaimsInvoices,ProjectCodeCategories};
use App\Http\Traits\{ProjectTrait};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;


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
        return view('construction_manager.cash_flow.invoices.index',compact('invoices'));
    }



    public function RecipetList(){
        $receipts         = Receipts::with('field_user')->get();
        return view('construction_manager.cash_flow.receipt.index',compact('receipts'));
    }
    public function DebitList(){
        $count      =  ProjectDirectDebits::count();
        $directDebits      = ProjectDirectDebits::with('supplier_name')->paginate(50);
        return view('construction_manager.cash_flow.debit_list.index',compact('count','directDebits'));

    }

    public function DirectDebitList(){
        $count      =  ProjectDirectDebits::count();
        return view('construction_manager.cash_flow.direct_debit.index',compact('count'));
    }

    public function ShowSpendMoneyList(){
        $spendMoneyList      = ProjectSpendMoney::with(['supplier_name','getCategoryData'])->paginate(50);
        $allCodesCategories=ProjectCodeCategories::get();
        return view('construction_manager.cash_flow.spend_money.list',compact('spendMoneyList','allCodesCategories'));
    }


}
