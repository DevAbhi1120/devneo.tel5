@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Job Cost Control List')
@section('content')
<!-- Main content -->
<div class="content-header project">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Manage Job Control List</h3>
        </div>
        <div class="float-end">
			<button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
		</div>
    </div>
</div>

<style>
 
   .project-group {
     display: flex;
     flex-direction: column;
     justify-content: center;
     align-items: center;
     font-weight: bold;
   }
 
   .project-header {
     margin-bottom: 5px;
     font-size: 16px;
   }
 
   .project-columns {
     font-size: 14px;
   }
 
   .project-columns div {
     padding: 2px 0;
   }
 </style>

<section class="content project list">
    @if($project)
        <div class="row filter filter_box">
            <div class="col-6">
                <div class="form-group">
                    <label for="all_project">Project</label>
                    <select id="filter_project" data-prefix="admin" name="filter_project" class="form-select">
                        <option value="">Select Project</option>
                        @foreach ($projects as $item)
                            <option value="{{ $item->id }}" @if($project->id ==$item->id) selected @endif> {{ $item->project_number }} </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-group">
                    <label for="all_project">Filter</label>
                   <p class="job-cost-control-filter form-select"> Choose Filters</p>
                </div>
             </div>
             <div class="col-lg-2">
                <div class="form-group">
                    <button type="button" class="btn btn-primary" id="downlaod_jcc_report_button">Download Report</button>
                </div>
             </div>
             <div class="col-lg-1">
                <div class="form-group">
                    <button type="button" class="btn btn-primary" id="jcc_clear_report_button">Clear Filter</button>
                </div>
             </div>
        </div>
      @endif
      <div class="row mt-3 mb-2">
         <div class="col-md-12 d-flex justify-content-end">
            <div style="width: 300px;">
                  <input type="text" id="jcc_search_input" class="form-control" placeholder="Search...">
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-12">
            <div class="box">
               <div class="box-body">
                  <table class="table jcc-detail" id="jcc_detail">
                     <thead>
                        <tr>
                           <th>Codes</th>
                           <th>Description</th>
                           <th>Contract Amount</th>
                           <th>Budget Amount</th>
                           <th>Cost To Date</th>
                           <th>Percentage Complete</th>
                           <th>Current Margin</th>
                           <th colspan="2">
                           <table width="100%">
                              <tr align="center">
                                 <td colspan="2">Projected</td>
                              </tr>
                              <tr>
                                 <td style="font-size:13px;width:50%;">Final Cost</td>
                                 <td style="font-size:13px;width:50%;">Budget Variance</td>
                              </tr>
                           </table>
                           </th>
                        </tr>
                     </thead>
                     <tbody>
                        @if(count($job_control_jobs['data']) > 0)
                           @foreach ($job_control_jobs['data'] as $item)
                              <tr>
                                 @php
                                    $contract = $item['contract_amount'];
                                    $budget = $item['budget_amount'];
                                    $percentage = $budget != 0 ? ($budget / $contract) * 100 : 0;
                                    
                                    $completePercentage = (!empty($item['contract_amount']) && $item['contract_amount'] != 0)
                                    ? round(($item['claim_value'] / $item['contract_amount']) * 100, 2)
                                    : 0;

                                    $costToDate = (float) $item['cost_to_date'];
                                    $contractAmount = (float) $contract;
                                    $completionFactor = $completePercentage / 100;
                                    if ($contractAmount > 0 && $completionFactor > 0) {
                                       // $numerator = $completionFactor * ($contractAmount - $costToDate);
                                       // $denominator = $completionFactor * $contractAmount;
                                       // $currentMargin = $numerator / $denominator;
                                       // $currentMargin = round($currentMargin * 100, 2); 
                                       $currentMargin = ($completionFactor * ($contractAmount - $costToDate)) / ($completionFactor * $contractAmount);
                                       $currentMargin = round($currentMargin, 2);
                                    } else {
                                       $currentMargin = 0;
                                    } 

                                    if (!empty($completePercentage) && $completePercentage != 0) {
                                       $finalCost = ($costToDate * 100) / $completePercentage;
                                    } else {
                                       $finalCost = 0;
                                    }
                                    $finalCost = round($finalCost, 2);

                                    $budgetVariance = $finalCost - $item['budget_amount'];
                                 @endphp
                                 <td>{{ $item['project_code'] }}</td>
                                 <td>{{ $item['description_of_works'] }}</td>
                                 <td>{{ '$' . number_format($item['contract_amount'], 2) }}</td>
                                 <td>{{ '$' . number_format($item['budget_amount'], 2) }}</td>
                                 <td>{{ '$' . number_format($item['cost_to_date'], 2) }}</td>
                                 {{-- <td>{{ $item['percentage_complete'] }}</td> --}}
                                 {{-- <td>{{ number_format($percentage, 2) . '%' }}</td> --}}
                                 <td>{{ $completePercentage . '%' }}</td>
                                 <td>{{ $currentMargin. '%' }}</td>
                                 <td>{{ '$'.$finalCost }}</td>
                                 <td style="color: {{ $budgetVariance < 0 ? 'red' : 'black' }};">
                                    {{ ($budgetVariance < 0 ? '- ' : '') . '$' . number_format(abs($budgetVariance), 2) }}
                                 </td>
                              </tr>
                           @endforeach
                           <tr>
                              <td colspan="2" class="text-center"><strong>Totals</strong></td>
                              <td>
                                 @isset($job_control_jobs['total'])
                                    {{ '$'.number_format($job_control_jobs['total']['total_contract_amount'],2) }}
                                 @endisset
                              </td>
                              <td>
                                 @isset($job_control_jobs['total'])
                                    {{ '$'.number_format($job_control_jobs['total']['total_budget_amount'],2) }}
                                 @endisset
                              </td>
                              <td>
                                 @isset($job_control_jobs['total'])
                                    {{ '$'.number_format($job_control_jobs['total']['total_cost_to_date'],2) }}
                                 @endisset
                              </td>
                              <td><strong>CV</strong></td>
                              <td><strong>
                                 Total
                              </strong></td>
                              <td>
                                 @isset($job_control_jobs['total'])
                                    {{ '$'.number_format($job_control_jobs['total']['total_final_cost'],2) }}
                                 @endisset
                              </td>
                              <td style="color: {{ $job_control_jobs['total']['total_budget_variance'] < 0 ? 'red' : 'black' }};">
                                 @isset($job_control_jobs['total'])
                                    {{ ($job_control_jobs['total']['total_budget_variance'] < 0 ? '- ' : '') . '$' . number_format(abs($job_control_jobs['total']['total_budget_variance']), 2) }}
                                 @endisset
                              </td>
                           </tr>
                           <tr>
                           <td colspan="2" class="text-center"><strong>Assigned Profit $ Value</strong></td>
                           <td></td>
                           <td>
                              {{'$'.number_format($job_control_jobs['total']['total_contract_amount'] - $job_control_jobs['total']['total_budget_amount'], 2)}}
                           </td>
                           <td></td>
                           <td><strong>DC</strong></td>
                           <td><strong>Predicted Margin</strong></td>
                           <td>
                              <?php
                                 $total_contract_amount = $job_control_jobs['total']['total_contract_amount'];
                                 $total_final_cost = $job_control_jobs['total']['total_final_cost'];
                                 if ($total_contract_amount != 0) {
                                    $percentage = number_format(($total_contract_amount - $total_final_cost) / $total_contract_amount * 100, 0) . '%';
                                 } else {
                                    $percentage = 'N/A'; 
                                 }
                                 echo $percentage;
                              ?>
                           <td></td>
                        </tr>
                        @else
                           <tr>
                              <td colspan="9">No Record Found</td>
                           </tr>
                        @endif
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
</section>
@include('admin.project.modal.job_cost_control_modal')
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
