@extends('layouts.project_engineer.master.master',['layout'=>'projectReport','type'=>'claimProgressSchedule'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
    <div class="d-flex align-items-center">
      <div class="me-auto">
          <h3 class="page-title text-uppercase">Claim Progress Schedule Report</h3>
        </div>
        <div class="float-end">
            <button type="submit" class="btn btn-primary" onclick="window.history.back();"><i class="fa fa-backward"></i> Back </button>
        </div>
    </div>
  </div>
  <section class="content docket list">
    <div class="row">

      <div class="col-12">
        <div class="box">

          <div class="box-body">

              <div class="row filter_box">
                   <div class="col-lg-4">
                      <div class="form-group">
                          <select name="eot_status" id="project_list_all" class="form-select">
                              <option value="">Select Project</option>
                              @if($allProjects)
                                  @foreach ($allProjects as $value)
                                      <option value="{{ $value->id }}" {{ ($value->id == $project->id) ? 'selected' : '' }}>{{ $value->project_name }}</option>
                                  @endforeach
                              @endif
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="add-eot-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_claim_report_button"><i class="fa-solid fa-download"></i> Download Report</button>
                          </div>
                      </div>
                  </div>
              </div>

            <div class="table-responsive mt-3">
              <table id="progress_schedule_list_table" class="table table-striped table-bordered display">
                <thead>
                  <tr>
                      <th>Item</th>
                      <th>Description</th>
                      <th>Qty</th>
                      <th>Unit</th>
                      <th>Rate</th>
                      <th>Amount</th>
                      <th>Code</th>

                      @if($claimProgressSchedules->count() > 0)
                        @foreach ($claimProgressSchedules as $index => $item)
                            @php
                              $date          = \Carbon\Carbon::parse($item->applied_date)->format('M Y');
                            @endphp
                            <th colspan="2" class="text-center claim-month"> Claim {{ $index+1 }} - {{ $date }} </th>
                        @endforeach
                      @endif
                      <th>Claim to date</th>
                      <th>Claim total</th>
                      <th>Qty Remaining</th>
                    </tr>
                </thead>
                <tbody>
                  @if($project->pricing_schedules->count() > 0)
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
                      <td>{{ $item->code }}</td>
                      @if($claimProgressSchedules->count() > 0)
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
                      @endif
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
          </div>
        </div>
      </div>

      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
@endsection

@section('flash')
  @include('project_engineer.flash_message.message')
@endsection
