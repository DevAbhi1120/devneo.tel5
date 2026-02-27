@extends('layouts.admin.master.master',['layout'=>'projectReport','type'=>'EotRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket" style="background: #6c757d !important;">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">EOT REPORT</h3>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
            <i class="fa fa-arrow-left text-white"></i> Back
        </button>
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
                            <td>{!! $eot->case_of_delay !!}</td>
                            <td>{{ isset($eot->original_date_practical_completion) ? date('d-m-Y', strtotime($eot->original_date_practical_completion)) : '';  }}</td>
                            <td>{{ $eot->number_of_day }}</td>
                            <td>{{ $statusList[$eot->status] }}</td>
                            <td>{{ $eot->approve_days }}</td>
                            <td>{{ isset($eot->date_approval) ? date('d-m-Y', strtotime($eot->date_approval)) : '';  }}</td>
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

<div class="modal center-modal fade" id="eot-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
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
							<input type="text" name="eot_number" id="eot_number" class="form-control" placeholder="EOT NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="eot_description" id="eot_description" class="form-control" placeholder="DESCRIPTION" />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-5">
						<div class="form-group">
							<input type="text" name="eot_date_notified" id="eot_date_notified" class="form-control" placeholder="DATE NOTIFIED" />
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group text-center">
							<label for="OR">----OR----</label>
						</div>
					</div>
					<div class="col-lg-5">
						<div class="form-group">
							<input type="text" name="eot_date_notified_range" id="eot_date_notified_range" class="form-control" placeholder="DATE NOTIFIED RANGE" />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="eot_day_requested" id="eot_day_requested" class="form-control" placeholder="DAYS REQUESTED" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="eot_approved_day" id="eot_approved_day" class="form-control" placeholder="APPROVED DAYS" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<select name="eot_status" id="eot_status" class="form-select">
								<option value="">STATUS</option>
                                <option value="Pending">PENDING APPROVAL</option>
                                <option value="Approved">APPROVED WITH AMENDMENT</option>
                                <option value="Processed">NOT APPROVED</option>
							</select>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="eot_variation_no" id="eot_variation_no" class="form-control" placeholder="VARIATION No." onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
				</div>

			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-eot">Filter</button>
				<button type="button" class="btn btn-danger clear-eot-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<!-- /.content -->
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
