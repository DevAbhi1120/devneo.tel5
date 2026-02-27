@extends('layouts.hseq.master.master',['layout'=>'project'])
@section('title', 'NEO - Claim Progress Schedule')
@section('content')
<style type="text/css">
	table.dataTable {
		width: 100%;
	}
	.dataTables_wrapper {
		overflow-x: auto;
	}
	.nowrap td {
		white-space: nowrap;
	}
	.dtfc-fixed-left {
		background: #f8f9fa; 
		position: sticky;
		z-index: 2; 
	}
	.sticky-col {
		position: sticky !important;
		left: 0; 
		background-color: #ffffff !important; 
		z-index: 2; 
		border-right: 1px solid #ddd; 
	}
	.description-th{
		background: #616362 !important;
	}
</style>
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Claim Progress Schedule</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
              @php
                $totalAmountClaimed        = 0;
                $remainingDaysToComplete   = DayToCompletionProject($project->id);
                $totalBudget               = ProjectBudget($project->id);
                $budget                    = ProjectBudgetAmount($project->id);
                $currentExpenses           = 0;
                $claim_process             = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);
              @endphp
              @include('hseq.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>$project->id])
              @include('hseq.project.my_project_register_nav',['nav'=>'claims_summary','id'=>$project->id])
             <div class="claim-heading mt-3 mb-2">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group heading">
                            <h5>Claims Summary</h5>
                        </div>
                        <div class="form-group claim">
                          <p class="claim-total">@if($claim_process > 0) 
								{{ $claim_process.'%' }} @else 0 %@endif</p>
                          <label for="claimed">Claimed</label>
                      </div>
                      <div class="form-group button">
                        <a class="btn btn-secondary project-claim" href="{{ route('hseq.project.create.claim.progress.schedule',[$project->id]) }}" alt="Add New">
                          <i class="fa fa-plus-circle" aria-hidden="true"></i> Add New Progress Claim
                        </a>
                      </div>
                    </div>
                    <!-- <div class="col-lg-6 d-flex align-items-end justify-content-end">
                      <div class="form-group download_button">
                        <a class="btn btn-secondary" href="{{ route('hseq.project.download.claim.summary',[$project->id]) }}" alt="Download Progress Schedule"><i class="fa-solid fa-download"></i> Download Progress Schedule</a>
                      </div>
                    </div> -->
                </div>
                <div class="row filter_box">
					<div class="col-lg-4">
						<div class="form-group">
							<p class="progress-schedule-filter form-select"> FILTER </p>
						</div>
					</div>
                <div class="col-lg-4">
                    <div class="add-eot-section">
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary" id="downlaod_claim_progress_schedule_report_button"><i class="fa-solid fa-download"></i> Download report</button>
                        </div>
                    </div>
                </div>
             </div>
             </div>
             <table class="table claim-summary mt-3 nowrap" id="claim_progress_schedule_table">
				<thead>
					<tr>
						<th>Item</th>
						<th class="sticky-col description-th">Description</th>
						<th>Qty</th>
						<th>Unit</th>
						<th>Rate</th>
						<th>Amount</th>
						@if($claimProgressSchedules->count() > 0)
							@foreach ($claimProgressSchedules as $index => $item)
								@php
									$date = \Carbon\Carbon::parse($item->applied_date)->format('M Y');
								@endphp
								<th colspan="2" class="text-center claim-month"> Claim {{ $index+1 }} - {{ $date }} </th>
							@endforeach
						@endif
						<th>Claim to Date %</th>
						<th>Payment Outstanding</th>
						<th>Qty Remaining</th>
						<th>Claim Total</th>
						<th>Total % Complete</th>
					</tr>
				</thead>
				<tbody>
					@if($project->pricing_schedules->count() > 0)
						@foreach ($project->pricing_schedules as $item)
							@php
								$margin = getProjectCodeMargin($item->code);
								if(!empty($margin)){
									$percentage = 100 - $margin;
									$qty_remaining = $margin . '%';
								} else {
									$percentage = 100;
									$qty_remaining = 0;
								}
								$claim_total = calculateClaimPercentage($item->amount, $percentage);
							@endphp
							<tr>
								<td>{{ $loop->iteration }}</td>
								<td class="sticky-col">{{ $item->description ?? 'N/A' }}</td>
								<td>{{ $item->qty ?? 0 }}</td>
								<td>{{ $item->unit ?? 'N/A' }}</td>
								<td>{{ '$'.number_format($item->rate ?? 0, 2) }}</td>
								<td>{{ '$'.number_format($item->amount ?? 0, 2) }}</td>
								@php
									$totalClaimValue = 0;
									$totalClaimQty = 0;
								@endphp
								@if(!empty($claimProgressSchedules) && $claimProgressSchedules->count() > 0)
									@foreach ($claimProgressSchedules as $index => $claim)
										@php
											$contractValue = $project->contract_value ?? 1; 
											$claimTotal = $claim->total_amount_claim ?? 0;
											$claimPercentage = ($contractValue > 0) ? calculateClaimProgressSchedulesPercentage($contractValue, $claimTotal) : 0;
											$claimQty = 0;
											foreach ($claim->claim_progress_schedule_list as $item2) {
												if ($item2->code_id == $item->code_id) {
													$claimQty = $item2->qty;
													break;
												}
											}
											$claimValue = $claimQty * ($item->rate ?? 0);
											$totalClaimValue += $claimValue;
											$totalClaimQty += $claimQty;
										@endphp
										<td class="claim-month">
											<span class="sub-heading text-uppercase">Claim Qty</span>
											<input type="number"
											name="claim_qty[{{ $claim->id }}][{{ $item->code_id }}]"
											class="form-control form-control-sm text-center claim-qty-input"
											value="{{ $claimQty }}"
											step="0.01"
											min="0"
											data-claim-id="{{ $claim->id }}"
											data-code-id="{{ $item->code_id }}"
											data-project-id="{{ $project->id }}"
											data-url="{{ route('hseq.project.claim.schedule.update') }}"
											style="padding: 0px !important;" />
										</td>
										<td class="claim-month">
											<span class="sub-heading text-uppercase">Claim Value</span>
											{{ number_format($claimValue, 2) }}
										</td>
									@endforeach
								{{-- @else
									<td colspan="2" class="text-center">No Claim Data</td> --}}
								@endif
								@php
									$paymentOutstand = $item->amount - $totalClaimValue;
									$qtyOutstand = $item->qty - $totalClaimQty;
									$completePerc = ($item->amount > 0) ? ($totalClaimValue / $item->amount) * 100 : 0;
									$claimToDate = ($item->amount > 0) ? ($paymentOutstand / $item->amount) * 100 : 0;
								@endphp

								<td>{{ number_format(100 - $claimToDate, 2) }}%</td>
								<td>{{ '$'.number_format($paymentOutstand ?? 0, 2) }}</td>
								<td>{{ $qtyOutstand ?? 0 }}</td>
								
								<td>{{ '$'.number_format($totalClaimValue ?? 0, 2) }}</td>
								<td>
									<div class="progress position-relative" style="height: 25px;">
										<div class="progress-bar bg-success" role="progressbar" 
											 style="width: {{ $completePerc }}%; color: black;" 
											 aria-valuenow="{{ $completePerc }}" aria-valuemin="0" aria-valuemax="100">
										</div>
										<span class="position-absolute w-100 text-center" style="top: 0; line-height: 25px;">
											<strong>{{ number_format($completePerc, 2) }}%</strong>
										</span>
									</div>
								</td>
							</tr>
						@endforeach
					@endif

				</tbody>
			</table>
            </div>
            <div class="row">
              <div class="form-group d-flex align-items-center justify-content-center">
               <a class="btn btn-primary" href="{{ route('hseq.my.project.register',[$project->id]) }}">Back</a>
              </div>
           </div>
        </div>
      </div>
    </div>
  </div>
</section>
@include('hseq.project.claim_summary.modal.progress_schedule_filter_modal')
@endsection
@section('flash')
  @include('hseq.flash_message.message')
@endsection

