<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;



class Projects extends Model{



    protected $fillable = [

        'project_code_id',

        'project_name',

        'project_region',

        'project_other_region',

        'project_number',

        'project_description',

        'client_representative',

        'project_address',

        'project_notes',

        'client_id',

        'client_representative',

        'client_rep_email',

        'client_phone_number',

        'client_address',

        'invoices_sent_to',

        'project_manager',

        'project_engineer',

        'contract_admin',

        'construction_manager',

        'supervisor',

        'contractor_type',

        'superintendent',

        'contract_type',

        'contract_type_other',

        'contract_number',
        
        'profit_value',

        'commencement_date',

        'completion_date',

        'payment_term',

        'payment_term_other',

        'claims_certification_period',

        'claims_certification_period_other',

        'defect_liability_period',

        'lump_sum',

        'schedule_of_rate',

        'contract_value',

        'contract_value_gst',

        'provisional_sum_total',

        'provisional_sum_total_gst',

        'assign_profit_margin',

        'assign_profit_margin_value',

        'insurance_percentage',

        'insurance_percentage_value',

        'bank_guarantee_required',

        'practical_completion',

        'custom_practical_completion',

        'practical_completion_amount',

        'final_completion',

        'custom_final_completion',

        'final_completion_amount',

        'cash_retentions_required',

        'cash_practical_completion',

        'custom_cash_practical_completion',

        'cash_practical_completion_amount',

        'cash_final_completion',

        'custom_cash_final_completion',

        'cash_final_completion_amount',

        'is_project_pricing_schedule',

        'is_project_material',

        'is_project_plant',

        'is_project_labourer',

        'step',

        'status',

        'user_id',

        'superintendent_rep_email'

        // 'created_by',

        // 'updated_by',

    ];



    protected $appends = ['claimed_percentage','days_to_completion','budget','cost_to_date'];



    public function getClaimedPercentageAttribute(){

        $totalAmountClaimed              = 0;

        return $totalAmountClaimed;

    }

    public function getDaysToCompletionAttribute(){

        $remainingDaysToComplete         = DayToCompletionProject($this->id);

        return $remainingDaysToComplete;

    }

    public function getBudgetAttribute(){

        $totalBudget                     = ProjectBudget($this->id);

        return $totalBudget;

    }

    public function getCostToDateAttribute(){

        $totalAmountClaimed              = 0;

        $remainingDaysToComplete         = DayToCompletionProject($this->id);

        $totalBudget                     = ProjectBudget($this->id);

        $budget                          = ProjectBudgetAmount($this->id);

        $currentExpenses                 = 0;

        $claim_process                   = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);

        return $claim_process;

    }

    function pricing_schedules(){

        return $this->hasMany(ProjectPricingSchedules::class, 'project_id', 'id');

    }

    function assign_codes(){

        return $this->hasMany(ProjectAssignCodes::class, 'project_id', 'id');

    }

    function materials(){

        return $this->hasMany(ProjectMaterials::class, 'project_id', 'id');

    }

    function client(){

        return $this->hasOne(Clients::class, 'id', 'client_id');

    }

    function manager(){

        return $this->hasOne(User::class, 'id', 'project_manager');

    }





    function invoice_summary(){

        return $this->hasMany(ProjectClaimsInvoices::class, 'project_id', 'id');

    }

    function claim_progress_schedule(){

        return $this->hasMany(ClaimProgressSchedules::class, 'project_id', 'id');

    }

    function claim_payment_summary(){

        return $this->hasMany(ClaimPaymentSummaries::class, 'project_id', 'id');

    }

    function variations_register(){

        return $this->hasMany(Variation::class, 'project_id', 'id');

    }

    function eot_register(){

        return $this->hasMany(ExtensionTime::class, 'project_id', 'id');

    }

}

