@extends('layouts.construction_manager.master.master',['layout'=>'project'])
@section('title', 'NEO - Job Cost Control List')
@section('content')
<!-- Main content -->
<div class="content-header project">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title">Manage Job Control List</h3>
        </div>
    </div>
</div>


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
        </div>
    @endif
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-body">
                    <table class="table jcc-detail" id="jcc_detail">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Contract Amount</th>
                                <th>Budget Amount</th>
                                <th>Cost of Date</th>
                                <th>Percentage Complete</th>
                                <th>Current Margin</th>
                                <th>Final Cost</th>
                                <th>Budget Variance</th>
                            </tr>
                        </thead>
                          <tbody>
                             @if(count($job_control_jobs['data']) > 0)
                                @foreach ($job_control_jobs['data'] as $item)
                                   <tr>
                                      <td>{{ $item['project_code'] }}</td>
                                      <td>{{ $item['description_of_works'] }}</td>
                                      <td>{{ $item['contract_amount'] }}</td>
                                      <td>{{ $item['budget_amount'] }}</td>
                                      <td>{{ $item['cost_to_date'] }}</td>
                                      <td>{{ $item['percentage_complete'] }}</td>
                                      <td>{{ $item['current_margin'] }}</td>
                                      <td>{{ number_format($item['final_cost'],2) }}</td>
                                      <td>{{ number_format($item['budget_variance'],2) }}</td>
                                   </tr>
                                @endforeach
                                <tr>
                                   <td colspan="2" class="text-center"><strong>Total</strong></td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_contract_amount'],2) }}
                                      @endisset
                                   </td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_budget_amount'],2) }}
                                      @endisset
                                   </td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_cost_to_date'],2) }}
                                      @endisset
                                   </td>
                                   <td></td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_current_margin'],2) }}
                                      @endisset
                                   </td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_final_cost'],2) }}
                                      @endisset
                                   </td>
                                   <td>
                                      @isset($job_control_jobs['total'])
                                         {{ number_format($job_control_jobs['total']['total_budget_variance'],2) }}
                                      @endisset
                                   </td>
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
  <!-- /.row -->
</section>
<!-- /.content -->
@include('construction_manager.project.modal.job_cost_control_modal')
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
