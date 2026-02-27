@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'EotRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">EOT Register Report</h3>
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
                         <select name="eot_sort" id="eot_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">ETO NO. ASC</option>
                            <option value="id_desc">ETO NO. DESC</option>
                         </select>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="form-group">
                         <p class="eot-filter form-select"> FILTER </p>
                      </div>
                   </div>
                   <div class="col-lg-4">
                      <div class="add-eot-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_eot_report_button"><i class="fa-solid fa-download"></i> Download EOT Report</button>
                          </div>
                      </div>
                  </div>
              </div>


            <div class="table-responsive mt-3">
              <table id="eot_list_table" class="table table-striped table-bordered display">
                <thead>
                  <tr>
                    <th>S.No.</th>
                    <th>Eot No.</th>
                    <th>Project</th>
                    <th>Description</th>
                    <th>Date Notified</th>
                    <th>Days Reqested</th>
                    <th>Status</th>
                    <th>Approved Days</th>
                    <th>Date Of Approved</th>
                    <th>Variation No.</th>
                  </tr>
                </thead>
                <tbody>
                    @if($eots)
                    @php
                        $totalSubmittedValue = 0;
                        $totalApprovedValue = 0;
                    @endphp
                        @foreach ($eots as $eot)

                            @php
                                $statusList=['1'=>'Pending Approval','2'=>'Approved','3'=>'Processed','4'=>'Paid','5'=>'Overdue','6'=>'Part-Paid'];

                                $totalSubmittedValue += $eot->number_of_day;
                                $totalApprovedValue += $eot->approve_days;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $eot->id }}</td>
                                <td>{{ $eot->project->project_name }}</td>
                                <td>{{ $eot->case_of_delay }}</td>
                                <td>{{ $eot->original_date_practical_completion }}</td>
                                <td>{{ $eot->number_of_day }}</td>
                                <td>{{ $statusList[$eot->status] }}</td>
                                <td>{{ $eot->approve_days }}</td>
                                <td>{{ $eot->date_of_apporoval }}</td>
                                <td>{{ $eot->variation_no }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                    <td></td>
                    <td></td>
                    <td colspan="2" style="text-align: right;"><strong>Total Days</strong></td>
                    <td></td>
                    <td><strong>{{ $totalSubmittedValue }}</strong></td>
                    <td></td>
                    <td><strong>{{ $totalApprovedValue }}</strong></td>
                    <td></td>
                    </tr>
                </tfoot>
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
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
