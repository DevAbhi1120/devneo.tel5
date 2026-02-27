<?php
    use Illuminate\Support\Carbon;
    use App\Models\{TimesheetOffice,User,Settings,Projects,DiaryLabours,DiaryPlants,DiaryMaterials,LabourPositions,Supplier,ClaimProgressSchedules,ProjectRegions,TimesheetDailySummaries,JobTimesheets,SubContractors,ProjectMaterials,ProjectPlants,Assets,ProjectLabours,Notifications, DiaryForms, DiarySubcontractors,DiaryMinorPlant,ProjectAssignCodes,ProjectCodeCategories,ProjectClaimsInvoices,ProjectSpendMoney,Receipts,ReceiptTypeCard};
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Str;

    

    if (! function_exists('calculation_job_break_time')) {
        function calculation_job_break_time($job_on_break,$job_off_break) {
            if(isset($job_on_break) && isset($job_off_break)){
                $on_break            =  \Carbon\Carbon::parse($job_on_break);
                $off_break           =  \Carbon\Carbon::parse($job_off_break);
                $diffInMinutes       =   $on_break->diffInMinutes($off_break);
                if ($diffInMinutes >= 60) {
                    $hours                  =   $diffInMinutes / 60;
                    $hours                  =   round($hours, 1);
                    $breaktime              =   $hours;
                } else {
                    $minutes                 =   $diffInMinutes % 60;
                    $hours                   =   $minutes / 60;
                    $breaktime               =   gmdate('H:i', $hours * 3600);
                }
                return $breaktime;
            }
        }
    }

    if (!function_exists('getFrequencyPayment')) {
        function getFrequencyPayment($code){
            $map = [
                '1' => 'Weekly',
                '2' => 'Fortnightly',
                '3' => 'Monthly',
            ];
            return $map[$code] ?? ucfirst($code);
        }
    }

    if (! function_exists('save_notification')) {
        function save_notification($type,$title,$description,$send_by,$send_to,$is_read) {
            $insNoti['type']=$type;
            $insNoti['title']=$title;
            $insNoti['description']=$description;
            $insNoti['send_by']=$send_by;
            $insNoti['send_to']=$send_to;
            $insNoti['is_read']=$is_read;
            $create=Notifications::create($insNoti);
            return $create;
        }
    }

    if (! function_exists('get_suplier_name_by_id')) {
        function get_suplier_name_by_id($id, $default = 'Unknown Supplier') {
            $supplier = Supplier::find($id);
            return $supplier ? $supplier->supplier_name : $default;
        }
    }

    if (!function_exists('calculation_job_hours')) {
        function calculation_job_hours($job_start_time, $job_finish_time) {
            $start_time = \Carbon\Carbon::parse($job_start_time);
            $finish_time = \Carbon\Carbon::parse($job_finish_time);
            $diffInMinutes = $finish_time->diffInMinutes($start_time);
            $hours = floor($diffInMinutes / 60);
            $minutes = $diffInMinutes % 60;
            $result = '';
            if ($hours > 0) {
                $result .= $hours;
            }
            if ($minutes > 0) {
                $result .= '.'.$minutes;
            }
            return $result;
        }
    }

    if (! function_exists('calculation_total_hours')) {
        function calculation_total_hours($timesheet){
            if(isset($timesheet[0]['jobs'])){
                $jobCount      =   count($timesheet[0]['jobs']);
                $hours_to_code =   0;
                if($jobCount > 1){
                    foreach ($timesheet[0]['jobs'] as $job){
                        $hours_to_code       +=    calculation_job_hours($job['job_start_time'],$job['job_finish_time']);
                    }
                } else {
                    $hours_to_code = calculation_job_hours($timesheet[0]['jobs'][0]['job_start_time'],$timesheet[0]['jobs'][0]['job_finish_time']);
                }
                if(isset($timesheet[0]['al_hours'])){
                    $hours_to_code = $hours_to_code + $timesheet[0]['al_hours'];
                }
                if(isset($timesheet[0]['sl_hours'])){
                    $hours_to_code = $hours_to_code + $timesheet[0]['sl_hours'];
                }
                if(isset($timesheet[0]['unpaid_hours'])){
                    $hours_to_code = $hours_to_code + $timesheet[0]['unpaid_hours'];
                }
                return $hours_to_code;
            }
        }
    }

    if (! function_exists('calculation_hour_to_code_hours')) {
        function calculation_hour_to_code_hours($timesheet){
            if(isset($timesheet[0]['jobs'])){
                $jobCount      =   count($timesheet[0]['jobs']);
                $hours_to_code =   0;
                if($jobCount > 1){
                    foreach ($timesheet[0]['jobs'] as $job){
                        $hours_to_code += calculation_job_hours($job['job_start_time'],$job['job_finish_time']);
                    }
                } else {
                    $hours_to_code = calculation_job_hours($timesheet[0]['jobs'][0]['job_start_time'],$timesheet[0]['jobs'][0]['job_finish_time']);
                }
                if(isset($timesheet[0]['al_hours'])){
                    $hours_to_code = $hours_to_code + $timesheet[0]['al_hours'];
                }
                if(isset($timesheet[0]['sl_hours'])){
                    $hours_to_code = $hours_to_code + $timesheet[0]['sl_hours'];
                }
                return $hours_to_code;
            }
        }
    }

    if (! function_exists('count_weekend_office_timesheet')) {
        function count_weekend_office_timesheet($type){
            if($type == 'request_for_approval'){
                $status = 1;
            } else if($type == 'approval'){
                $status = 3;
            }
            return TimesheetOffice::selectRaw('MIN(timesheet_date) AS start_date, MAX(timesheet_date) AS end_date')
                ->where('status', $status) 
                ->groupBy(DB::raw('WEEK(timesheet_date, 1)'))
                ->orderBy('start_date')
                ->get()
                ->count();
        }
    }

    if (! function_exists('getUserName')) {
        function getUserName($id){
            $user = User::find($id);
            if($user){
                return $user->name;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('getSupplierName')) {
        function getSupplierName($id){
            $Supplier = Supplier::find($id);
            if($Supplier){
                return $Supplier->supplier_name;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('getReceptType')) {
        function getReceptType($key){
            $receptArr = ['1'=>'Credit Card','2'=>'Fuel Card','3'=>'Expense Claim','4'=>'Bunnings'];
            if(array_key_exists($key, $receptArr)){
                return $receptArr[$key];
            } else {
                return null;
            }
        }
    }

    if (! function_exists('getCardDetail')) {
        function getCardDetail($key){
            $cardArr = ReceiptTypeCard::pluck('card_name', 'id')->toArray();
            if(array_key_exists($key, $cardArr)){
                return $cardArr[$key];
            } else {
                return null;
            }
        }
    }

    if (! function_exists('getJobCode')) {
        function getJobCode($key){
            $codeArr = ['1'=>'PSV001','2'=>'PSV002','PSV003','PSV004'];
            if(array_key_exists($key, $codeArr)){
                return $codeArr[$key];
            } else {
                return null;
            }
        }
    }

    // if (! function_exists('getDocumentType')) {
    //     function getDocumentType($key){
    //         $TypeArr[1]  = ['Safe Work Method Statement (SWMS)'];
    //         $TypeArr[2]  = ['Job Safety Analysis (JSA)'];
    //         $TypeArr[3]  = ['Personal Protective Equipment (PPE) Register'];
    //         $TypeArr[4]  = ['Site Safety Inspection Checklist'];
    //         $TypeArr[5]  = ['Hazard Report Form'];
    //         $TypeArr[6]  = ['Incident Report Form'];
    //         $TypeArr[7]  = ['Risk Assessment Form'];
    //         $TypeArr[8]  = ['Emergency Response Plan'];
    //         $TypeArr[9]  = ['Work Health and Safety (WHS) Management Plan'];
    //         $TypeArr[10] = ['Site Induction Checklist'];
    //         $TypeArr[11] = ['Toolbox Meeting Record'];
    //         $TypeArr[12] = ['Plant and Equipment Register'];
    //         $TypeArr[13] = ['Chemical Register'];
    //         $TypeArr[14] = ['First Aid Register'];
    //         if(array_key_exists($key, $TypeArr)){
    //             return $TypeArr[$key];
    //         } else {
    //             return null;
    //         }
    //     }
    // }

    if (! function_exists('getDocumentType')) {
        function getDocumentType($key) {
            $TypeArr = [
                1  => 'Safe Work Method Statement (SWMS)',
                2  => 'Job Safety Analysis (JSA)',
                3  => 'Personal Protective Equipment (PPE) Register',
                4  => 'Site Safety Inspection Checklist',
                5  => 'Hazard Report Form',
                6  => 'Incident Report Form',
                7  => 'Risk Assessment Form',
                8  => 'Emergency Response Plan',
                9  => 'Work Health and Safety (WHS) Management Plan',
                10 => 'Site Induction Checklist',
                11 => 'Toolbox Meeting Record',
                12 => 'Plant and Equipment Register',
                13 => 'Chemical Register',
                14 => 'First Aid Register',
            ];
            return $TypeArr[$key] ?? null;
        }
    }

    if (! function_exists('getAttributeName')) {
        function getAttributeName($id){
            $row  = Settings::find($id);
            if($row){
                return $row->value;
            } else {
                return null;
            }
        }
    }

    if (! function_exists('getProjectCodeMargin')) {
        function getProjectCodeMargin($code_name){
            return DB::table('project_assign_codes')
            ->select('project_assign_codes.assign_margin')
            ->join('project_code_categories', 'project_assign_codes.code_id', '=', 'project_code_categories.id')
            ->join('project_pricing_schedules', 'project_pricing_schedules.code', '=', 'project_code_categories.code_name')
            ->where('project_pricing_schedules.code', '=', $code_name)
            ->value('assign_margin');
        }
    }

    if (! function_exists('calculateClaimPercentage')) {
        function calculateClaimPercentage($amount, $percentage) {
            $decimalPercentage = $percentage / 100;
            $percentageAmount = $amount * $decimalPercentage;
            return $percentageAmount;
        }
    }

    if (! function_exists('getNeoVarNumber')) {
        function getNeoVarNumber($number) {
            $FirstCharacterCode = Str::substr($number, 0, 1);
            $last_number        = explode($FirstCharacterCode,$number);
            $numericPart        = (int)$last_number;
            $nextNumericPart    = $numericPart + 1;
            return $FirstCharacterCode . $nextNumericPart;
        }
    }

    if (! function_exists('getNeoEotNumber')) {
        function getNeoEotNumber($number) {
            $FirstCharacterCode = Str::substr($number, 0, 1);
            $last_number        = explode($FirstCharacterCode,$number);
            $numericPart        = (int)$last_number;
            $nextNumericPart    = $numericPart + 1;
            return $FirstCharacterCode . $nextNumericPart;
        }
    }

    if (! function_exists('getPlantBelongTo')) {
        function getPlantBelongTo($key){
            $codeArr = ['1'=>'Neo','2'=>'kennards','Cat Rental','Brooks Hire'];
            if(array_key_exists($key, $codeArr)){
                return $codeArr[$key];
            } else {
                return null;
            }
        }
    }

    if (! function_exists('getFileNameWithoutExtension')) {
        function getFileNameWithoutExtension($filename) {
            $name = pathinfo($filename, PATHINFO_FILENAME);
            return $name;
        }
    }

    if (! function_exists('getProjectName')) {
        function getProjectName($id){
            $project = Projects::find($id);
            if($project){
                return $project->project_name;
            }else{
                return '';
            }
        }
    }

    if (! function_exists('getProjectNumber')) {
        function getProjectNumber($id){
            $project = Projects::find($id);
            if($project){
                return $project->project_number;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('getProjectCode')) {
        function getProjectCode($id){
            $project = Projects::find($id);
            if($project){
                return $project->project_number;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('CountDiaryLabourCount')) {
        function CountDiaryLabourCount($date,$user_id,$type,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date  = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count       = DiaryLabours::where(['labour_type'=>$type,'diary_id'=>$uid])->where(['diary_date'=>$diary_date])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('CountDiaryPlant')) {
        function CountDiaryPlant($date,$user_id,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date  = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count       = DiaryPlants::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('CountDiaryPlant')) {
        function CountDiaryMinorPlant($date,$user_id,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date  = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count       = DiaryMinorPlant::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('CountDiaryMaterial')) {
        function CountDiaryMaterial($date,$user_id,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count              = DiaryMaterials::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('CountDiaryMinorPlant')) {
        function CountDiaryMinorPlant($date,$user_id,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count              = DiaryMinorPlant::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('DiaryFormsCount')) {
        function DiaryFormsCount($date,$user_id,$uid){   
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count              = DiaryForms::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('DiarySubcontractorsCount')) {
        function DiarySubcontractorsCount($date,$user_id,$uid){
            if($uid == null){
                $dataUid = getProjectDetailsFromUrl()['diaryId'];
                $uid     = $dataUid;
            }   
            $diary_date         = \Carbon\Carbon::parse($date)->format('Y-m-d');
            $count              = DiarySubcontractors::where(['diary_date'=>$diary_date,'diary_id'=>$uid])->groupBy('submitted_by', 'diary_date')->count();
            if($count > 0){
                return $count;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('UpdateCompletionAmount')) {
        function UpdateCompletionAmount($id,$contract_value){
            $project = Projects::find($id);
            if($project){
                $practical_completion           = $project->practical_completion;
                $custom_practical_completion    = $project->custom_practical_completion;
                if(!empty($practical_completion) && ($practical_completion == 'custom')){
                    $percentage     = $custom_practical_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                } else {
                    $percentage     = $practical_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                }
                return $amount;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('UpdateFinalCompletion')) {
        function UpdateFinalCompletion($id,$provisional_sum_total_gst){
            $project = Projects::find($id);
            if($project){
                $final_completion           = $project->final_completion;
                $custom_final_completion    = $project->custom_final_completion;
                if(!empty($final_completion) && ($final_completion == 'custom')){
                    $percentage     = $custom_final_completion;
                    $amount         = ($percentage / 100) * $provisional_sum_total_gst;
                    $amount         = number_format((float)$amount, 2, '.', '');
                } else {
                    $percentage     = $final_completion;
                    $amount         = ($percentage / 100) * $provisional_sum_total_gst;
                    $amount         = number_format((float)$amount, 2, '.', '');
                }
                return $amount;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('UpdatePracticalCompletion')) {
        function UpdatePracticalCompletion($id,$contract_value){
            $project = Projects::find($id);
            if($project){
                $cash_practical_completion           = $project->cash_practical_completion;
                $custom_cash_practical_completion    = $project->custom_cash_practical_completion;
                if(!empty($cash_practical_completion) && ($cash_practical_completion == 'custom')){
                    $percentage     = $custom_cash_practical_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                } else {
                    $percentage     = $cash_practical_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                }
                return $amount;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('UpdateFinalCashCompletion')) {
        function UpdateFinalCashCompletion($id,$contract_value){
            $project = Projects::find($id);
            if($project){
                $final_completion           = $project->cash_final_completion;
                $custom_final_completion    = $project->custom_cash_final_completion;
                if(!empty($final_completion) && ($final_completion == 'custom')){
                    $percentage     = $custom_final_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                } else {
                    $percentage     = $final_completion;
                    $amount         = ($percentage / 100) * $contract_value;
                    $amount         = number_format((float)$amount, 2, '.', '');
                }
                return $amount;
            } else {
                return '';
            }
        }
    }

    if (! function_exists('convert_break_time')) {
        function convert_break_time($minutes) {
            if (strpos($minutes, '.') !== false) {
                $total_minutes = round(floatval($minutes) * 60);
            } else {
                $total_minutes = intval($minutes);
            }
            $hours             = floor($total_minutes / 60);
            $remaining_minutes = $total_minutes % 60;
            $result = '';
            if ($hours > 0) {
                $result .= $hours;
            }
            if ($remaining_minutes > 0) {
                $result .= '.'.$remaining_minutes;
            }
            return $result;
        }
    }

    if (! function_exists('MinusBreakTime')) {
        function MinusBreakTime($main_time,$break_time){
            if(!empty($main_time) && !empty($break_time)){
                $main_minutes      = floor($main_time) * 60 + ($main_time - floor($main_time)) * 100;
                $break_minutes     = floor($break_time) * 60 + ($break_time - floor($break_time)) * 100;
                $remaining_minutes = $main_minutes - $break_minutes;
                $remaining_hours   = floor($remaining_minutes / 60);
                $remaining_minutes = $remaining_minutes % 60;
                $result            = '';
                if ($remaining_hours > 0) {
                    $result .= $remaining_hours;
                }
                if ($remaining_minutes > 0) {
                    $result .= '.'.$remaining_minutes;
                }
                return $result;
            }
        }
    }

    if (! function_exists('DayToCompletionProject')) {
        function DayToCompletionProject($project_id){
            $project    = Projects::find($project_id);
            if($project){
                $firstDate    = Carbon::parse($project->completion_date);
                $current_date = date('Y-m-d');
                $lastDate     = Carbon::parse($current_date);
                if ($lastDate->greaterThan($firstDate)) {
                    $day_to_completion     = $lastDate->diffInDays($firstDate);
                    return '-'.$day_to_completion;
                } else {$day_to_completion = $lastDate->diffInDays($firstDate);
                    return $day_to_completion;
                }
            } else {
                return 0;
            }
        }
    }

    if (!function_exists('ProjectBudget')) {
        function ProjectBudget($project_id) {
            $project = Projects::find($project_id);
            if ($project) {
                if (!empty($project->contract_value) && !empty($project->assign_profit_margin_value)) {
                    $contractValue = $project->contract_value;
                    $margin        = $project->assign_profit_margin_value;
                        $contractValue = (float)$contractValue;
                        $margin        = str_replace("$",'',$margin); 
                        $margin        = (float)$margin;
                        $marginAmount  = $contractValue * ($margin / 100);
                        $totalBudget   = $contractValue + $marginAmount; 
                        return AmountUnit(round($totalBudget, 2));
                } else {
                    return 0;
                }
            } else {
                return 0;
            }
        }
    }

    if (!function_exists('ProjectBudgetAmount')) {
        function ProjectBudgetAmount($project_id) {
            $project = Projects::find($project_id);
            if ($project) {
                if (!empty($project->contract_value) && !empty($project->assign_profit_margin_value)) {
                    $contractValue = $project->contract_value;
                    $margin        = $project->assign_profit_margin_value;
                    $contractValue = (float)$contractValue;
                    $margin        = (float)$margin;
                    $marginAmount  = $contractValue * ($margin / 100);
                    $totalBudget   = $contractValue + $marginAmount;
                    $totalBudget   = round($totalBudget, 2);
                    return $totalBudget;
                } else {
                    return 0;
                }
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('AmountUnit')) {
        function AmountUnit($amount){
            $units = ['K', 'M', 'M', 'B', 'T', 'Q'];
            $unit  = '';
            $formattedAmount     = $amount;
            if ($amount >= 10000000) {
                $unit            = $units[3]; // Cr
                $formattedAmount = number_format($amount / 10000000, 1);
            } elseif ($amount >= 1000000) {
                $unit            = $units[2]; // M
                $formattedAmount = number_format($amount / 1000000, 1);
            } elseif ($amount >= 1000) {
                $unit            = $units[0]; // K
                $formattedAmount = number_format($amount / 1000, 1);
            } elseif ($amount >= 1000000000) {
                $unit            = $units[4]; // B
                $formattedAmount = number_format($amount / 1000000000, 1);
            } elseif ($amount >= 1000000000000) {
                $unit            = $units[5]; // T
                $formattedAmount = number_format($amount / 1000000000000, 1);
            } elseif ($amount >= 1000000000000000) {
                $unit            = $units[6]; // Q
                $formattedAmount = number_format($amount / 1000000000000000, 1);
            }
            return $formattedAmount .'' . $unit;
        }
    }

    if (! function_exists('CostToDate')) {
        function CostToDate($project_id){
            $project    = Projects::find($project_id);
            if($project){
                return 0;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('convertBudgetNotationToMultiplier')) {
        function convertBudgetNotationToMultiplier($notation){
            $notation    = strtoupper($notation);
            $multipliers = [
                'K' => 1000,
                'M' => 10000000,
                'M' => 1000000,
                'B' => 1000000000,
                'T' => 1000000000000,
                'Q' => 1000000000000000,
            ];
            return $multipliers[$notation] ?? 1;
        }
    }

    if (! function_exists('calculateClaimProgress')) {
        function calculateClaimProgress($totalAmountClaimed, $remainingDaysToComplete, $totalBudget, $currentExpenses){
            if(!empty($remainingDaysToComplete)  && !empty($totalBudget)){
                $progressFromClaims     = $totalAmountClaimed;
                $remainingDays          = $remainingDaysToComplete;
                $totalBudgetValue       = $totalBudget;
                $currentExpensesValue   = $currentExpenses;
                $totalBudget            = $totalBudgetValue * (100 / 100);
                $progressFromClaims     = $progressFromClaims + $currentExpensesValue;
                $remainingDays          = max(0, $remainingDays);
                $claimProgress          = ($progressFromClaims / $totalBudget) * 100;
                return $claimProgress;
            } else {
                return 0;
            }
        }
    }

    if (! function_exists('getPositionName')) {
        function getPositionName($id){
            $LabourPosition = LabourPositions::find($id);
            if($LabourPosition){
                return $LabourPosition->name;
            } else {
                return '';
            }
        }
    }

    if (!function_exists('getMonthlyclaimAmount')) {
        function getMonthlyclaimAmount($project_id) {
            $project = Projects::find($project_id);
            if (!$project) {
                return []; 
            }
            $contract_value = $project->contract_value;
            $claimprogressschedules = ClaimProgressSchedules::where('project_id', $project_id)
                ->where('total_amount_claim', '<>', 0)
                ->get();
    
            $output = [];
            if ($claimprogressschedules) {
                $total_claim_amonut = 0;
                $total_claim_amonut_percentage = 0;
                foreach ($claimprogressschedules as $row) {
                    $claim_amount = ($row->total_amount_claim / $contract_value) * 100;
                    $claim_amount = number_format($claim_amount, 0);
                    $claim_month = Carbon::createFromFormat('Y-m-d', $row->period_end)->format('F Y');
                    $output[] = [
                        'claim_amount' => $claim_amount . '%',
                        'claim_total' => $row->total_amount_claim,
                        'claim_month' => $claim_month,
                    ];
                    $total_claim_amonut += $row->total_amount_claim;
                    $total_claim_amonut_percentage += (float) $claim_amount;
                }
            }
            return $output;
        }
    }
    
    if (!function_exists('getclaimdata')) {
        function getclaimdata($project_id, $type) {
            $project = Projects::find($project_id);
            if (!$project) {
                return 0; 
            }
            $contract_value = $project->contract_value;
            if (!$contract_value || $contract_value == 0) {
                return 0; 
            }
            $claimprogressschedules = ClaimProgressSchedules::where('project_id', $project_id)
                ->where('total_amount_claim', '<>', 0)
                ->get();
            $total_claim_amount = 0;
            $total_claim_amount_percentage = 0;
            foreach ($claimprogressschedules as $row) {
                $claim_amount = ($row->total_amount_claim / $contract_value) * 100;
                $claim_amount = number_format($claim_amount, 0);
                $total_claim_amount += (float) $row->total_amount_claim;
                $total_claim_amount_percentage += (float) $claim_amount;
            }
            if ($type === 'amount') {
                return $total_claim_amount;
            }
            if ($type === 'percentage') {
                return $total_claim_amount_percentage;
            }
            return 0; 
        }
    }
    
    if(! function_exists('getJobNumbers')){
        function getJobNumbers(){
            $jobNumbers     = [
                ['value' => 1, 'label' => 'PSV001'],
                ['value' => 2, 'label' => 'PSV002'],
                ['value' => 3, 'label' => 'PSV003'],
                ['value' => 4, 'label' => 'PSV004'],
                ['value' => 5, 'label' => 'PSV005'],
            ];
            $jobNumberObjects       = [];
            foreach ($jobNumbers as $jobNumber) {
                $jobNumberObjects[] = (object) $jobNumber;
            }
            return $jobNumberObjects;
        }
    }

    if(! function_exists('getJccContractAmount')){
        function getJccContractAmount($code_name,$project_id = null){
            if(!empty($project_id)){
                $project    = Projects::with('pricing_schedules')->where(['id'=>$project_id])->first();
                if($project->pricing_schedules){
                    $amount = 0;
                    foreach ($project->pricing_schedules as $key => $row) {
                        if($code_name == $row->code){
                            $amount += $row->amount;
                        }
                    }
                    return $amount;
                }
            }
            return 0.0;
        }
    }

    if (!function_exists('getJccBudgetAmount')) {
        function getJccBudgetAmount($code_name, $project_id = null) {
            if (!empty($project_id)) {
                $project = Projects::with('pricing_schedules')->where(['id' => $project_id])->first();
                $assign_profit_margin_records = ProjectAssignCodes::where('project_id', $project_id)->get();
                if ($project && $project->pricing_schedules && $assign_profit_margin_records) {
                    $contractAmount = 0;
                    foreach ($project->pricing_schedules as $row) {
                        if ($code_name == $row->code) {
                            $contractAmount += $row->amount;
                        }
                    }
                    $codeId = ProjectCodeCategories::select('project_code_categories.id')
                                ->where('code_name', $code_name)
                                ->first();
                    if ($codeId && $contractAmount > 0) {
                        $totalCalculatedAmount    = 0;
                        foreach ($assign_profit_margin_records as $record) {
                            if ($record->code_id == $codeId->id) {
                                $profitMargin     = $record->assign_margin ?? 0;
                                $calculatedAmount = $contractAmount / ((100 + $profitMargin) / 100);
                                $totalCalculatedAmount += $calculatedAmount;
                            }
                        }
                        return round($totalCalculatedAmount, 2);
                    }
                }
            }
            return 0.0;
        }
    }

    if(! function_exists('getJccCostToDate')){
        function getJccCostToDate($code_name,$project_id = null){
            if(!empty($project_id)){
                $project        = Projects::with('pricing_schedules','assign_codes')->where(['id'=>$project_id])->first();
                if($project->pricing_schedules){
                    $amount     = 0;
                    foreach ($project->pricing_schedules as $key => $row) {
                        if($code_name == $row->code){
                            $amount +=$row->amount;
                        }
                    }
                    $dailyDiaryPlanCost = DiaryPlants::get();
                    $totalDiaryPlanCost = $dailyDiaryPlanCost->where('project_id', $project_id)->sum('rate');
                    $projectLabour      = ProjectLabours::get();
                    $totalProjectLabour = $projectLabour->where('project_id', $project_id)->sum('rate');
                    $projectClaimsInvoices      = ProjectClaimsInvoices::get();
                    $totalProjectClaimsInvoices = $projectClaimsInvoices->where('project_id', $project_id)->sum('total');
                    $projectSpendMoney      = ProjectSpendMoney::get();
                    $totalProjectSpendMoney = $projectSpendMoney->where('project_id', $project_id)->sum('value');
                    $totalExpanseClaim      = Receipts::where(function ($query) use ($project_id) {
                        $query->where('project_id', $project_id)
                              ->orWhere('recept_type', 3);
                    })->sum('claimed_value');
                    $totalFuelCard      = Receipts::where(function ($query) use ($project_id) {
                        $query->where('project_id', $project_id)
                              ->orWhere('recept_type', 2);
                    })->sum('claimed_value');
                    $recieptCost      = Receipts::get();
                    $totalRecieptCost = $recieptCost->where('project_id', $project_id)->sum('claimed_value');
                    $totalProjectSpendMoney = $projectSpendMoney->where('project_id', $project_id)->sum('value');
                    $expenditureCosts          = [
                        'project_code_cost'          => isset($amount) && $amount ? $amount : 0,
                        'daily_diaries_plant_cost'   => isset($totalDiaryPlanCost) && $totalDiaryPlanCost ? $totalDiaryPlanCost : 0,
                        'daily_diaries_labour_cost'  => isset($totalProjectLabour) && $totalProjectLabour ? $totalProjectLabour : 0,
                        'cashflow_register_cost'     => isset($totalCashFlowRegisterCost) && $totalCashFlowRegisterCost ? $totalCashFlowRegisterCost : 0,
                        'invoices_cost'              => isset($totalProjectClaimsInvoices) && $totalProjectClaimsInvoices ? $totalProjectClaimsInvoices : 0,
                        'receipts_cost'              => isset($totalRecieptCost) && $totalRecieptCost ? $totalRecieptCost : 0,
                        'expense_claim_cost'         => isset($totalExpanseClaim) && $totalExpanseClaim ? $totalExpanseClaim : 0,
                        'spend_money_cost'           => isset($totalProjectSpendMoney) && $totalProjectSpendMoney ? $totalProjectSpendMoney : 0,
                    ];
                    if($project->assign_codes){
                        $daily_diaries_plant_cost    = 0;
                        $daily_diaries_labour_cost   = 0;
                        $cashflow_register_cost      = 0;
                        $invoices_cost               = 0;
                        $receipts_cost               = 0;
                        $expense_claim_cost          = 0;
                        $spend_money_cost            = 0;
                        $totalCost                   = 0;
                        foreach ($project->assign_codes as $key => $row) 
                        {
                            if (!empty($row->assign_margin)) 
                            {
                                $assign_margin_percentage     = floatval($row->assign_margin);
                                if (is_numeric($assign_margin_percentage)) {
                                    $fuelAllocationPercentage = $assign_margin_percentage / 100;
                                    $fuelCostToDate           = array_sum($expenditureCosts);
                                    $fuelAllocationAmount     = $fuelCostToDate + $fuelAllocationPercentage * $totalFuelCard ;
                                    $totalCost                = $fuelAllocationAmount;
                                } else {
                                    $totalCost = 0;
                                }
                            }
                            return $totalCost;
                        }
                    }
                }
            }
            return 0.0;
        }
    }

    if (!function_exists('getJccPercentageComplete')) {
        function getJccPercentageComplete($totalTarget, $completedValue){
            $totalTarget = isset($totalTarget->code_name) && $totalTarget->code_name ? $totalTarget->code_name : 0;
            $totalTarget = (float)$totalTarget;
            $completedValue = (float)$completedValue;
            if ($totalTarget <= 0 || $completedValue < 0) {
                return 0;
            }
            if ($completedValue >= $totalTarget) {
                return 100;
            }
            $percentage = ($completedValue / $totalTarget) * 100;
            return number_format($percentage, 2);
        }
    }
    
    if (!function_exists('getJccCurrentMargin')) {
        function getJccCurrentMargin($percentage_complete, $contract_amount, $cost_to_date){
            $cost_to_date       = (float)$cost_to_date;
            $contract_amount    = (float)$contract_amount;
            if($percentage_complete > 0 && $contract_amount > 0){
                $current_margin = $percentage_complete*($contract_amount-$cost_to_date)/($percentage_complete*$contract_amount)*100;
                $current_margin = number_format($current_margin,2);
            } else {
                $current_margin = 0.0;
            }
            return $current_margin;
        }
    }

    if (!function_exists('getJccFinalCost')) {
        function getJccFinalCost($percentage_complete, $cost_to_date,$totalPer){
            $totalPer = round($totalPer,2);
            $cost_to_date = (float)$cost_to_date;
            if (is_numeric($totalPer) && $totalPer != 0) {
                $final_cost = $cost_to_date * 100 / $totalPer;
            } else {
                $final_cost = 0; 
            }
            return $final_cost;
        }
    }

    if (!function_exists('ProjectNumberGenerate')) {
        function ProjectNumberGenerate($request){
            if (isset($request->region) && !empty($request->region)) {
                $region     = ProjectRegions::find($request->region);
                $project_id = $request->project_id;
                if (!empty($project_id) && !empty($request->region)) {
                    $exit_project_number  = '';
                    $region_number        = Str::substr($region->name, 0, 1);
                    $project_count        = Projects::where('project_number', 'LIKE', $region_number.'%')->where('id',$project_id)->count();
                    if($project_count > 0){
                        $project          = Projects::find($project_id);
                        if($project->project_region == $request->region){
                            $exit_project_number = $project->project_number ;
                            $project_number      = '';
                        } else {
                            $project_number      = $project->project_number;
                        }
                    } else {
                        $project_number = 0;
                    }
                } else {
                    $region_number        = Str::substr($region->name, 0, 1);
                    $project_count        = Projects::where('project_number', 'LIKE', $region_number.'%')->latest()->count();
                    if($project_count > 0){
                        $project          = Projects::where('project_number', 'LIKE', $region_number.'%')->latest()->first();
                        $project_number   = $project->project_number;
                    }else{
                        $project          = Projects::latest()->first();
                        $project_number   = $region_number.'00';
                    }
                }
                if(!empty($exit_project_number)){
                    $auto_generate_number      = $exit_project_number;
                } else {
                    $FirstCharacterCode        = Str::substr($project_number, 0, 1);
                    $last_number               = explode($FirstCharacterCode,$project_number);
                    if(isset($last_number[1]) && !empty($last_number[1])){
                        $project_region_number = $last_number[1];
                        $project_region_number = $project_region_number + 1;
                        if ($project_region_number < 9) {
                            $number            = sprintf("%02d", $project_region_number);
                        }
                    }
                    $number                    = ($project_region_number < 9) ? sprintf("%02d", $project_region_number) : $project_region_number;
                    $FirstCharacterRegion      = Str::substr($region->name, 0, 1);
                    $auto_generate_number      = $FirstCharacterRegion . $number;
                }
                $response = ['success' => true, 'value' => $auto_generate_number];
            } else {
                $response = ['success' => false, 'value' => ''];
            }
            return $response;
        }
    }

    if (!function_exists('getSelectedPaymentTerm')) {
        function getSelectedPaymentTerm($termId) {
            $payment_terms  = Settings::where(['key' => 'payment_term_day', 'name' => 'project', 'type' => 1])->get();
            $paymentTermArr = [];
            if ($payment_terms) {
                foreach ($payment_terms as $key => $term) {
                    if (is_numeric($term->value)) {
                        $value = $term->value . ' Days';
                    } else {
                        $value = $term->value;
                    }
                    $paymentTermArr[] = ['id' => $term->id, 'value' => $value];
                }
                $paymentTermArr[]     = ['id' => 8, 'value' => 'Other'];
            }
            $desiredValue = null;
            foreach ($paymentTermArr as $term) {
                if ($term['id'] == $termId) {
                    $desiredValue = $term['value'];
                    break;
                }
            }
            return $desiredValue; 
        }
    }

    if (!function_exists('getJobNumberActiveProject')) {
        function getJobNumberActiveProject(){
            $uniqueProjects   = TimesheetDailySummaries::select('project_id', 'tid')->distinct()->get();
            $projectsWithJobs = [];
            $jobNumbers       = getJobNumbers(); 
            foreach ($uniqueProjects as $project) {
                $tid  = $project->tid;
                $jobs = JobTimesheets::where('tid', $tid)->pluck('job_id')->unique()->values();
                foreach ($jobs as $job) {
                    $label = getJobLabel($job, $jobNumbers); 
                    $projectsWithJobs[] = [
                        'project_id' => $project->project_id,
                        'job_id'     => $job,
                        'job_code'   => $label, 
                    ];
                }
            }
            return $projectsWithJobs;
        }
    }

    if (!function_exists('getJobLabel')) {
        function getJobLabel($jobValue, $jobNumbers){
            foreach ($jobNumbers as $jobNumber) {
                if ($jobNumber->value == $jobValue) {
                    return $jobNumber->label;
                }
            }
            return null;
        }
    }

    if (!function_exists('getCategoryItem')) {
        function getCategoryItem($type) {
            $type       = (int) $type;
            if ($type == 1) {
                $plants = ProjectPlants::get(['id', 'plant_id']);
                foreach ($plants as $plant) {
                    $items[] = ['id' => $plant->id, 'label' => $plant->plant_id, 'type' => 1];
                }
            } elseif ($type == 2) {
                $materials   = ProjectMaterials::get(['id', 'item']);
                foreach ($materials as $material) {
                    $items[] = ['id' => $material->id, 'label' => $material->item, 'type' => 2];
                }
            } elseif ($type == 3) {
                $sub_contractors = SubContractors::get(['id', 'business_name']);
                foreach ($sub_contractors as $sub_contractor) {
                    $items[]     = ['id' => $sub_contractor->id, 'label' => $sub_contractor->business_name, 'type' => 3];
                }
            }
            return $items;
        }
    }

    if (!function_exists('getCategoryData')) {
        function getCategoryData(){
            $categories = [
                ['id' => 1, 'name' => 'Plant'],
                ['id' => 2, 'name' => 'Material'],
                ['id' => 3, 'name' => 'Subcontractor']
            ];
            return $categories;
        }
    }

    if (!function_exists('getCodeToList')) {
        function getCodeToList(){
            $projectCodes = Projects::get()->map(function ($project) {
                return [
                    'code'  => $project->project_number,
                    'id'    => $project->id,
                    'type'  => 1,
                ];
            });
            $assetCodes   = Assets::get()->map(function ($asset) {
                return [
                    'code'  => $asset->asset_number,
                    'id'    => $asset->id,
                    'type'  => 2,
                ];
            });
            $data         = array_merge($projectCodes->toArray(), $assetCodes->toArray());
            return $data;
        }
    }

    if (!function_exists('allowanceData')) {
        function allowanceData($id = null){
            $id = (int) $id;
            $allowance_list    =    [
                ['id' => 1, 'name' => 'Travel'],
                ['id' => 2, 'name' => 'LAFA'],
                ['id' => 3, 'name' => 'KM Charge'],
                ['id' => 4, 'name' => 'Meal'],
            ];
            if ($id !== null) {
                foreach ($allowance_list as $item) {
                    if ($item['id'] === $id) {
                        return $item['name'];
                    }
                }
            }
            return $allowance_list;
        }
    }

    if (!function_exists('DiaryPlantType')) {
        function DiaryPlantType($id = null){
            $id                  =      (int) $id;
            $diary_plant_list    =      [
                ['id' => 1, 'name' => 'DRY-HIRE'],
                ['id' => 2, 'name' => 'WET-HIRE'],
            ];
            if ($id !== null) {
                foreach ($diary_plant_list as $item) {
                    if ($item['id'] === $id) {
                        return $item['name'];
                    }
                }
            }
            return $diary_plant_list;
        }
    }

    if (!function_exists('getFieldUser')) {
        function getFieldUser($role_ids){
            return User::whereHas('roles', function($q) use ($role_ids){
                $q->whereIn('id', $role_ids);
            })->get();
        }
    }

    if (!function_exists('getFieldUserEdit')) {
        function getFieldUserAdd($role_ids){
            $userId = Auth::user()->id;
            return User::whereHas('roles', function($q) use ($role_ids) {
                $q->whereIn('id', $role_ids);
            })->where('id', '!=', $userId)->get();
        }
    }

    if (!function_exists('getUserRole')) {
        function getUserRole($role_id){
            //User Role
            // 7 = General Manager
            // 8 = Construction Manager
            // 4 = Project Manager
            // 9 = Project Engineer
            // 3 = Account Manager
            // 10 = Account Administrator
            // 12 = HR
            // 13 = Contract Administrator
            // 5 = Supervisor
            // 14 = Leading Hand
            // 6 = Field Staff
            // 11 = HSEQ Officer
            $role = [7,8,4,9,3,10,12,13,5,14,6,11];
            return $index = array_search($role_id, $role);
        }
    }

    if (!function_exists('SubContractorBusinessName')) {
        function SubContractorBusinessName($id){
            $subcontractor = SubContractors::with('sub_business_name')->where('id',$id)->first();
            if($subcontractor){
                if($subcontractor->sub_business_name->name == 'Other' || $subcontractor->sub_business_name->name == 'other'){
                    return $subcontractor->business_name_other;
                }
                return $subcontractor->sub_business_name->name ?? '';
            }
        }
    }

    if (!function_exists('getHireUserName')) {
        function getHireUserName($id){
            $employee = ProjectLabours::where(['id'=>$id,'labour_type'=>2])->first();
            if($employee){
                return $employee->name;
            }
        }
    }

    
    if (!function_exists('getInvoiceJobInfo')) {
        function getInvoiceJobInfo($id = null) {
            $jobs_numbers = getJobNumbers();
            $jobLabels    = [];
            foreach ($jobs_numbers as $job) {
                $jobLabels[$job->value] = $job->label;
            }
            if ($id !== null) {
                if (isset($jobLabels[$id])) {
                    return $jobLabels[$id];
                } else {
                    return null; 
                }
            }
            return $jobs_numbers;
        }
    }

    if (!function_exists('getContractNameByID')) {
        function getContractNameByID($id){
            $contract          =  Settings::where(['key'=>'contract_type_name','name'=>'project','type'=>1,'id'=>$id])->first();
            $contract_name     = '';
            if($contract){
                $contract_name =    $contract->value;
            }
            return $contract_name;
        }
    }

    if (!function_exists('calculateClaimProgressSchedulesPercentage')) {
        function calculateClaimProgressSchedulesPercentage($mainAmount, $claimAmount) {
            if ($mainAmount == 0) {
                return 0; 
            }
            $percentage = ($claimAmount / $mainAmount) * 100;
            return number_format($percentage, 2) ;
        }
    }

    if (!function_exists('getInvoiceItemsById')) {
        function getInvoiceItemsById($item) {
            $type          = $item['type'];
            $data          = getCategoryItem($type);
            $count         = count($data);
            $result        = [];
            if($count > 0){
                foreach($data as $item){
                    if($item['type'] == 1){
                        $asset_id = (int) $item['label'];
                        $asset    = Assets::find($asset_id);
                        $name     = $asset->asset_number;
                        $id       = $item['id'];
                        $result[] = ['id'=>$id,'name'=>$name];
                    } else if($item['type'] == 2){
                        $name     = $item['label'];
                        $id       = $item['id'];
                        $result[] = ['id'=>$id,'name'=>$name];
                    } else if($item['type'] == 3){
                        $sub_contractor_id = (int) $item['id'];
                        $subcontractor     = SubContractors::with('sub_business_name')->find($sub_contractor_id);
                        if($subcontractor->sub_business_name->name == 'Other' || $subcontractor->sub_business_name->name  == 'other'){
                            $name          = $subcontractor->business_name_other;
                        } else {
                            $name          = $subcontractor->sub_business_name->name ?? '';
                        }
                        $id                = $item['id'];
                        $result[]          = ['id'=>$id,'name'=>$name];
                    }
                }
                return $result;
            }
        }
    }

    if (!function_exists('sendNotification')) {
        function sendNotification($deviceId,$device_type,$title,$msg,$clickAction){
            $deviceId = "dW691-lPRIK9gGhjTgrlt2:APA91bHMYiTQQymiC-WbyX6gSr9YpnQjmtg_gD9W8Fs_7Xbq3_P-7NHMAhdYDXjFZWFWrwv8WHdSFI5W70U1mqBLUPB1NnjEpfzECvQksaFe5NqmOfgwQyBarRpjgCfMEYTNBggm7JON";
            $title    = $title;
            $message  = $msg;
            $d_type   = $device_type;
            $accesstoken = 'AAAA1Vd9PcU:APA91bE6ufOY1OQhNzRAFTCWMTJFRfQZoElbTKS7NF1YlQsDFn1in2XXlNE3DbG5qK5ctYrMTJ61bn6pdkhiSaKz26iv4jgEUacRsjYvYKBVJEh9GCWSf6CqbrHfoFyk8Afhrp2ZZw8t'; 
            $URL       = 'https://fcm.googleapis.com/fcm/send';
            $post_data = json_encode([
                "to" => $deviceId,
                "data" => [
                    "click_action" => $clickAction,
                    "status" => "done",
                ],
                "notification" => [
                    "body" => $message,
                    "title" => $title,
                ],
            ]);
            $crl   = curl_init();
            $headr = [
                'Content-type: application/json',
                'Authorization: key=' . $accesstoken,
            ];
            curl_setopt($crl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($crl, CURLOPT_URL, $URL);
            curl_setopt($crl, CURLOPT_HTTPHEADER, $headr);
            curl_setopt($crl, CURLOPT_POST, true);
            curl_setopt($crl, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
            $rest = curl_exec($crl);
            curl_close($crl);
            if ($rest === false) {
                $result_noti = 0;
            } else {
                $result_noti = 1;
            }
            return true;
            // return response()->json([
            //     'status' => true,
            //     'statusCode' => $this->successStatus,
            //     'message' => __("Manager list successfully"),
            //     'data' => "Send",
            // ], $this->successStatus);
        }
    }

    if (!function_exists('checkUserRole')) {
        function checkUserRole(){
            $assignedRoleId = [1,3,4,5,7,8,9,10,11,12,13,14];
            return $assignedRoleId;
        }
    }

    if (!function_exists('checkRecieptRole')) {
        function checkRecieptRole(){
            $assignedRoleId = [1,3,4,5,7,8,9,10,11,12,13,14];
            return $assignedRoleId;
        }
    }

    if (!function_exists('getProjectDetailsFromUrl')) {
        function getProjectDetailsFromUrl() {
            $currentUrl   = url()->current();
            $segments     = explode('/', parse_url($currentUrl, PHP_URL_PATH));
            $lastSegment  = end($segments); 
            $lastHyphenPos = strrpos($lastSegment, '-');
    
            if ($lastHyphenPos !== false) {
                $afterLastHyphen = substr($lastSegment, $lastHyphenPos + 1);
    
                if (is_numeric($afterLastHyphen)) {
                    $project_id = $afterLastHyphen;
                } else {
                    $project_id = null;
                }
            } else {
                $project_id = null;
            }
            if (!$project_id) {
                $getProjectId = DiaryForms::where('diary_id', $lastSegment)->value('project_id') ??
                                DiaryLabours::where('diary_id', $lastSegment)->whereIn('labour_type', [1, 2])->value('project_id') ??
                                DiaryMaterials::where('diary_id', $lastSegment)->value('project_id') ??
                                DiaryMinorPlant::where('diary_id', $lastSegment)->value('project_id') ??
                                DiaryPlants::where('diary_id', $lastSegment)->value('project_id') ??
                                DiarySubcontractors::where('diary_id', $lastSegment)->value('project_id');
    
                $project_id = $getProjectId ?? null;
            }
            $diaryId = explode('-', $lastSegment)[0] ?? '';
            $product_name = $project_id ? Projects::where('projects.id', $project_id)->value('project_name') : null;
    
            return [
                'project_id'   => $project_id,
                'diaryId'      => $diaryId,
                'product_name' => $product_name
            ];
        }
    }

    if (!function_exists('getCardNameById')) {
        function getCardNameById($cardId) {
            if($cardId !="") {
                $cardName = ReceiptTypeCard::where('id', $cardId)->pluck('card_name')->first();
                if($cardName){
                    return $cardName;
                }            
            }
        }
    }
    
    // ------------------------------------------------------------------------
// Receipt Items Display Helpers (for show.blade.php)
// ------------------------------------------------------------------------

if (!function_exists('getCategoryName')) {
    function getCategoryName($id)
    {
        $category = ProjectCodeCategories::find($id);
        return $category ? $category->name : 'N/A';
    }
}

if (!function_exists('getItemName')) {
    function getItemName($id)
    {
        // Most common: items are stored in ProjectMaterials with 'item' column
        // Change model/column if your items are stored differently (e.g., Assets, Item, etc.)
        $item = ProjectMaterials::find($id);
        return $item ? ($item->item ?? $item->name ?? 'N/A') : 'N/A';
    }
}

if (!function_exists('getCodedToName')) {
    function getCodedToName($id)
    {
        $code = ProjectAssignCodes::find($id);
        return $code ? ($code->code_name ?? $code->code ?? $code->name ?? 'N/A') : 'N/A';
    }
}

if (!function_exists('getCostCodeName')) {
    function getCostCodeName($id)
    {
        // Cost codes usually come from JobTimesheets or similar
        $costCode = JobTimesheets::find($id);
        return $costCode ? ($costCode->job_code ?? 'N/A') : 'N/A';
    }
}

    
    