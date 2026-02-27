@extends('layouts.admin.master.master',['layout'=>'projectReport','type'=>'projectForecasting'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket" style="background: #6c757d !important;">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title text-uppercase">Forecasting Report</h3>
      </div>
      <div class="float-end">
          <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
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
						<select name="forecast_sort" id="forecast_sort" class="form-select">
							<option value="">SORT</option>
							<option value="id_asc">CONTRACT VAL ASC</option>
							<option value="id_desc">CONTRACT VAL DESC</option>
						</select>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="form-group">
						<p class="forecast-filter form-select"> FILTER </p>
					</div>
				</div>   
            </div>
          <div class="table-responsive mt-3">
            <table id="forecast_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                    <th>Description</th>
                    <th>Contract Value</th>
                    <th>Budget Value</th>
                    <th>Total</th>
                </tr>
              </thead>
              <tbody>
                @if($allSetup)
                    @foreach ($allSetup as $value)
                        <tr>
                            <td>{{isset($value->project) && $value->project ? $value->project->project_name : ''}}</td>
                            <td>{{ $value->contract_value }}</td>
                            <td>{{ $value->budget_value }}</td>
                            <td>{{ $value->total }}</td>
                        </tr>
                    @endforeach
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

<div class="modal center-modal fade" id="forecast-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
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
							<input type="text" name="description" id="description" class="form-control" placeholder="Description"  />
						</div>
					</div>
					{{-- <div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="eot_description" id="eot_description" class="form-control" placeholder="DESCRIPTION" />
						</div>
					</div> --}}
				</div>
			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-forecast">Filter</button>
				<button type="button" class="btn btn-danger clear-forecast-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
