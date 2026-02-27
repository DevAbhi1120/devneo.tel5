@extends('layouts.admin.master.master',['layout'=>'projectReport','type'=>'plantRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket" style="background: #6c757d !important;">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Dry Plant Register Report</h3>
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
                       <select name="plant_sort" id="plant_sort" class="form-select">
                          <option value="">SORT</option>
                          <option value="id_asc">PLANT NO. ASC</option>
                          <option value="id_desc">PLANT NO. DESC</option>
                       </select>
                    </div>
                 </div>
                 <div class="col-lg-4">
                    <div class="form-group">
                       <p class="plant-filter form-select"> FILTER </p>
                    </div>
                 </div>
                 <div class="col-lg-4">
                    <div class="add-variation-section">
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary" id="downlaod_plant_report_button"><i class="fa-solid fa-download"></i> Download Plant Register</button>
                        </div>
                    </div>
                </div>
            </div>
          <div class="table-responsive mt-3">
            <table id="plant_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Supplier Name</th>
                  <th>Plant ID No.</th>
                  <th>Plant Name</th>
                  <th>Capacity</th>
                  <th>Make</th>
                  <th>Model</th>
                  <th>Current Project</th>
                </tr>
              </thead>
              <tbody>
                @if($plants)
                    @foreach ($plants as $plant)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $plant->supplier_item->name }}</td>
                            <td>{{ $plant->plant_id }}</td>
                            <td>{{ $plant->plant_name }}</td>
                            <td>{{ $plant->plant_capacity  }}</td>
                            <td>{{ $plant->make_of_asset  }}</td>
                            <td>{{ $plant->model_of_asset  }}</td>
                            <td>{{ isset($plant->project) && isset($plant->project->project_name) && $plant->project->project_name ? $plant->project->project_name : ''  }}</td>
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

<div class="modal center-modal fade" id="plant-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Filter</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
			<div class="modal-body">
				<div id="variation_loader" class="filter_loader"></div>

				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_name" id="plant_name" class="form-control" placeholder="Plant Name" />
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_make" id="plant_make" class="form-control" placeholder="MAKE" />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="plant_model" id="plant_model" class="form-control" placeholder="MODEL" />
						</div>
					</div>
                    <div class="col-lg-6">
						<div class="form-group">
                            <select name="supplier_name" id="supplier_name" class="form-control">
                                <option value="">Select Supplier</option>
                                @if($suppliers)
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->name }}">{{ $supplier->name }}</option>
                                    @endforeach
                                @endif
                            </select>
						</div>
					</div>

				</div>



			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-plant">Filter</button>
				<button type="button" class="btn btn-danger clear-plant-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
