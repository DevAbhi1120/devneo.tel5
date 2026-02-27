@extends('layouts.construction_manager.master.master',['layout'=>'projectReport','type'=>'projectForecasting'])
@section('title', 'NEO - Manage Docket')
@section('content')
<!-- Main content -->
<div class="content-header view Docket">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Forecasting Report</h3>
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
                          <select name="forecast_sort" id="forecast_sort" class="form-select">
                              <option value="">SORT</option>
                              <option value="id_asc">ETO NO. ASC</option>
                              <option value="id_desc">ETO NO. DESC</option>
                          </select>
                      </div>
                      </div>
                      <div class="col-lg-4">
                      <div class="form-group">
                          <p class="forecast-filter form-select"> FILTER </p>
                      </div>
                      </div>
                      <div class="col-lg-4">
                      <div class="add-forecast-section">
                          <div class="form-group">
                              <button type="button" class="btn btn-secondary" id="downlaod_forecast_report_button"><i class="fa-solid fa-download"></i> Download Report</button>
                          </div>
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
                              <td>{{ $value->project->project_name }}</td>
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
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
