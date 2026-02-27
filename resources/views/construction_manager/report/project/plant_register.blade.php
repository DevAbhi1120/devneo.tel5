@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'plantRegister'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Plant Register Report</h3>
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
                         <select name="variations_sort" id="variations_sort" class="form-select">
                            <option value="">SORT</option>
                            <option value="id_asc">VARIATION NO. ASC</option>
                            <option value="id_desc">VARIATION NO. DESC</option>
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
                    <th>Plant No.</th>
                    <th>Plant Name</th>
                    <th>Supplier Name</th>
                    <th>Project</th>
                    <th>Capacity</th>
                    <th>Make</th>
                    <th>Model</th>
                  </tr>
                </thead>
                <tbody>
                  @if($plants)
                      @foreach ($plants as $plant)
                          <tr>
                              <td>{{ $loop->iteration }}</td>
                              <td>{{ $plant->plant_id }}</td>
                              <td>{{ $plant->plant_name }}</td>
                              <td>{{ $plant->supplier_item->name }}</td>
                              <td>{{ $plant->project->project_name  }}</td>
                              <td>{{ $plant->plant_capacity  }}</td>
                              <td>{{ $plant->make_of_asset  }}</td>
                              <td>{{ $plant->model_of_asset  }}</td>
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
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
