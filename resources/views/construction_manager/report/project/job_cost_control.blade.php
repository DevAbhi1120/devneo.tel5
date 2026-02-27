@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'jcc'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Job Cost Control Report</h3>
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
                      <div class="form-group">
                         <p class="job-cost-control-filter form-select"> FILTER </p>
                      </div>
                   </div>
                  <div class="col-lg-4">
                     <div class="add-eot-section">
                         <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_jcc_report_button"><i class="fa-solid fa-download"></i> Download Report</button>
                         </div>
                     </div>
                 </div>
             </div>



            <div class="table-responsive mt-3">
              <table id="jccs_list_table" class="table table-striped table-bordered display">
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

      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
  <div class="modal center-modal fade" id="job-cost-control-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title text-uppercase">Filter</h5>
               <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
              <div class="modal-body">
                  <div id="eot_loader" class="filter_loader"></div>

                  <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <input type="text" name="code" id="code" class="form-control" placeholder="CODE" />
                          </div>
                      </div>

                      <div class="col-lg-6">
                          <div class="form-group">
                              <input type="text" name="description" id="description" class="form-control" placeholder="DESCRIPTION" />
                          </div>
                      </div>
                  </div>
                  <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <input type="text" name="unit" id="unit" class="form-control" placeholder="UNIT" />
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <input type="text" name="item_number" id="item_number" class="form-control" placeholder="ITEM NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
                          </div>
                      </div>
                  </div>

              </div>
              <div class="modal-footer d-flex">
                  <button type="button" class="btn btn-primary" id="filter-job-cost-control">Filter</button>
                  <button type="button" class="btn btn-danger clear-eot-filter">Clear Filter</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
          </div>
      </div>
  </div>
<!-- /.content -->
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
