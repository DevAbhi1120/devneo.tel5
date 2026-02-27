<?php

namespace App\Exports;

use App\Models\{PaymentRules,FrequencyPayments};
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentRuleExport implements FromCollection, WithHeadings
{
    protected $id;
    public function __construct($id = null){
        $this->id = $id;
    }

    public function collection()
    {
        $query = PaymentRules::with('project', 'supplier');
        if (Auth::user()->roles->first()->name !== 'Administrator') {
            $query = $query->where('created_by', Auth::id());
        }

        $query = $query->orderBy('payment_rules.id', 'desc');
        return $query->get()->map(function ($item) {

        $remainingEmis = '';
        $emiCount = 0;
        $emiPending = 0;

        if (!empty($item->payment_terms) && !empty($item->payment_date) && !empty($item->frequency_payment)) {
            $paymentDate = Carbon::parse($item->payment_date)->addDay(); 
            $today = Carbon::today();
            $frequency = strtolower(FrequencyPayments::find($item->frequency_payment)->name);

            switch ($frequency) {
                case 'weekly':
                    $intervalMethod = 'addWeek';
                    $intervalValue = 1;
                    break;
                case 'fortnightly':
                    $intervalMethod = 'addWeeks';
                    $intervalValue = 2;
                    break;
                case 'monthly':
                    $intervalMethod = 'addMonth';
                    $intervalValue = 1;
                    break;
                case 'quarterly':
                    $intervalMethod = 'addMonths';
                    $intervalValue = 3;
                    break;
                case 'yearly':
                    $intervalMethod = 'addYear';
                    $intervalValue = 1;
                    break;
                default:
                    $intervalMethod = null;
            }
            if ($intervalMethod) {
                $nextEmiDate = $paymentDate->copy();
                if ($paymentDate->lte($today)) {
                    $emiCount++;
                }
                while ($emiCount < $item->payment_terms) {
                    $nextEmiDate->{$intervalMethod}($intervalValue);
                    if ($nextEmiDate->gt($today)) {
                        break;
                    }
                    $emiCount++;
                }
            }
            $emiPending = max($item->payment_terms - $emiCount, 0);
            $remainingEmis = $emiPending;
        }

        $toggle = $emiCount > 0 ? "Paid" : "Unpaid";

        return [
            'Supplier Name'    => $item->supplier->supplier_name ?? '',
            'Project Number'   => $item->project->project_number ?? '',
            'Project Code'     => $item->project->project_code_id ?? '',
            'Value Inc Gst'    => $item->value_inc_gst ?? '',
            'Payment Date'     => \Carbon\Carbon::parse($item->payment_date)->format('d-m-Y') ?? '',
            'End Date'         => \Carbon\Carbon::parse($item->end_date)->format('d-m-Y') ?? '',
            'Frequency Of Payment'=> getFrequencyPayment($item->frequency_payment),
            'Status'           => $toggle,
            'Payment Pending'  => $remainingEmis ?? '',
            'Payment Description'  => $item->payment_description ?? '',
        ];
    });

    }

    public function headings(): array
    {
        return [
            'Supplier Name',
            'Project Number',
            'Project Code',
            'Value Inc Gst',
            'Payment Date',
            'End Date',
            'Frequency Of Payment',
            'Status',
            'Payment Pending',
            'Payment Description'
        ];
    }
}