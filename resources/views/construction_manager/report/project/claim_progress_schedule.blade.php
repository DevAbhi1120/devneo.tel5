@extends('layouts.construction_manager.master.master',['layout'=>'project'])

@section('title', 'NEO - Claim Progress Schedule')

@section('content')

<!-- Main content -->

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

                $remainingDaysToComplete   = DayToCompletionProject(isset($project) && isset($project->id) && $project->id ? $project->id : '');

                $totalBudget               = ProjectBudget(isset($project) && isset($project->id) && $project->id ? $project->id : '');

                $budget                    = ProjectBudgetAmount(isset($project) && isset($project->id) && $project->id ? $project->id : '');

                $currentExpenses           = 0;

                $claim_process             = calculateClaimProgress($totalAmountClaimed,$remainingDaysToComplete,$budget,$currentExpenses);

              @endphp



              @include('manager.project.my_project_register_inner_calculation',['nav'=>'claims_summary','id'=>isset($project) && isset($project->id) && $project->id ? $project->id : ''])

              @include('manager.project.my_project_register_nav',['nav'=>'claims_summary','id'=>isset($project) && isset($project->id) && $project->id ? $project->id : ''])



             <div class="claim-heading mt-3 mb-2">

                <div class="row">

                    <div class="col-lg-6">

                        <div class="form-group heading">

                            <h5>Claims Summary</h5>

                        </div>

                        <div class="form-group claim">

                          <p class="claim-total">@if($claim_process > 0) {{ $claim_process }} % @else 0 %@endif</p>

                          <label for="claimed">Claimed</label>

                      </div>

                      {{-- <div class="form-group button">

                        <a class="btn btn-secondary project-claim" href="{{ route('construction.manager.project.create.claim.progress.schedule',[isset($project) && isset($project->id) && $project->id ? $project->id : '']) }}" alt="Add New">

                          <i class="fa fa-plus-circle" aria-hidden="true"></i> Add New Progress Claim

                        </a>

                      </div> --}}

                    </div>

                    <!-- <div class="col-lg-6 d-flex align-items-end justify-content-end">

                      <div class="form-group download_button">

                        <a class="btn btn-secondary" href="{{ route('construction.manager.project.download.claim.summary',[isset($project) && isset($project->id) && $project->id ? $project->id : '']) }}" alt="Download Progress Schedule"><i class="fa-solid fa-download"></i> Download Progress Schedule</a>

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

             <table class="table claim-summary mt-3" id="claim_progress_schedule_table">



              <thead>



                <tr>

                  <th>Item</th>

                  <th>Description</th>

                  <th>Qty</th>

                  <th>Unit</th>

                  <th>Rate</th>

                  <th>Amount</th>

                  {{-- <th>Code</th> --}}



                  {{-- @if($claimProgressSchedules->count() > 0)

                    @foreach ($claimProgressSchedules as $index => $item)

                        @php

                          $date          = \Carbon\Carbon::parse($item->applied_date)->format('M Y');

                        @endphp

                        <th colspan="2" class="text-center claim-month"> Claim {{ $index+1 }} - {{ $date }} </th>

                    @endforeach

                  @endif --}}

                  <th>Claim to date</th>

                  <th>Claim total</th>

                  <th>Qty Remaining</th>

                </tr>

              </thead>

              <tbody>



                @if(isset($project) && isset($project->pricing_schedules) && $project->pricing_schedules->count() > 0)

                  @foreach ($project->pricing_schedules as $item)

                  @php

                    $margin = getProjectCodeMargin($item->code);

                    if(!empty($margin)){

                        $percentage    = 100 - $margin;

                        $qty_remaining = $margin.'%';

                    }else{

                        $percentage    = 100;

                        $qty_remaining = '-';

                    }

                   $claim_total = calculateClaimPercentage($item->amount,$percentage);

                  @endphp

                    <tr>

                      <td>{{ $loop->iteration }}</td>

                      <td>{{ $item->description }}</td>

                      <td>{{ $item->qty }}</td>

                      <td>{{ $item->unit }}</td>

                      <td>${{ $item->rate }}</td>

                      <td>${{ $item->amount }}</td>

                      {{-- <td>{{ $item->code }}</td> --}}

                      {{-- @if($claimProgressSchedules->count() > 0)

                        @foreach ($claimProgressSchedules as $index => $item)

                          <td class="claim-month">

                              <span class="sub-heading text-uppercase">Claim Amount</span>

                              {{ calculateClaimProgressSchedulesPercentage($project->contract_value,$item->total_amount_claim) }} %

                          </td>

                          <td class="claim-month">

                              <span class="sub-heading text-uppercase">Claim Total</span>

                              $ {{ $item->total_amount_claim }}

                          </td>

                        @endforeach

                      @endif --}}

                      <td>{{ $percentage }}%</td>

                      <td>${{ $claim_total }}</td>

                      <td>{{ $qty_remaining }} </td>

                  </tr>

                  @endforeach

                   @else

                   <tr><td colspan="10" class="text-center">No Record Found</td></tr>

                @endif

              </tbody>



            </table>



            </div>

            <div class="row">

              <div class="form-group d-flex align-items-center justify-content-center">

               <a class="btn btn-primary" href="{{ route('construction.manager.my.project.register',[isset($project) && isset($project->id) && $project->id ? $project->id : '']) }}">Back</a>

              </div>

           </div>



        </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->
@include('construction_manager.project.claim_summary.modal.progress_schedule_filter_modal')
@endsection



@section('flash')

  @include('construction_manager.flash_message.message')

@endsection

