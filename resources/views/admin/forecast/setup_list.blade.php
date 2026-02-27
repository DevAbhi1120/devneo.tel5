@extends('layouts.admin.master.master',['layout'=>'forecast'])
@section('title', 'NEO - Manage Forecast')
@section('content')

<div class="content-header forecast">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title">Forecast Setup List</h3>
      </div>
    </div>
</div>
<section class="content project list">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">

              <div class="row mb-4 filter_box">
                <div class="col-md-4">
                    <label for="filter_description"><strong>Project Name:</strong></label>
                    <input type="text" class="form-control" id="filter_description" placeholder="Please Type">
                </div>
                <!-- <div class="col-md-4">
                    <label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
                    <input type="text" class="form-control" id="filter_supplier_by" placeholder="Select suplier">
                </div> -->
                <div class="col-md-6 export_csv_button">
                    <div class="add-variation-section">
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary" id="export_csv_button">Download Forecast Report</button>
                        <a class="btn btn-primary" href="{{ route('admin.forcast.set_up.create') }}" alt="Add Invoice"><i class="fa-solid fa-plus-circle"></i> Add New Forecast Setup</a>
                        </div>
                    </div>
                </div>
              </div>
              <div class="row">
                 <table class="table table-striped table-bordered" id="forecat_datatable" data-count="" data-action="">
                      <thead>
                          <tr>
                              <th>Description</th>
                              <th>Contract Value</th>
                              <th>Budget Value</th>
                              <th>Total</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                      <tbody>
                        @foreach ($allSetup as $value)
                        <tr>
                            <td>{{ isset($value->project) && $value->project ? $value->project->project_name : '' }}</td>
                            <td>${{ $value->contract_value }}</td>
                            <td>${{ $value->budget_value }}</td>
                            <td>${{ $value->total }}</td>
                            <td>
                                <a href="{{ route('admin.forcast.set_up.edit')}}?id={{ encrypt($value->id) }}" data-toggle='tooltip' data-placement='top' title='Edit EOT'> <i class='fa-solid fa-pencil'></i></a>
                                <a href="{{ route('admin.forcast.set_up.view')}}?id={{ encrypt($value->id) }}" data-toggle="tooltip" data-placement="top" title="Edit EOT">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.forcast.report')}}?id={{$value->id}}" data-toggle='tooltip' data-placement='top' title='Edit EOT'> <button class="btn btn-secondary" type="button" id="dropdownMenuButton1"  aria-expanded="false"> Report </button></a>
                            </td>
                        </tr>

                        @endforeach

                      </tbody>
                  </table>
              </div>
              <div class="row">
                 <div class="form-group d-flex align-items-center justify-content-center">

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
@endsection

@section('flash')
  @include('admin.forecast.flash_message.message')
@endsection

