@extends('layouts.admin.master.master',['layout'=>'forecast'])
@section('title', 'NEO - Manage Forecast')
@section('content')

<div class="content-header forecast">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title">Forecast Setup Preview</h3>
      </div>
    </div>
</div>

<section class="content project plant">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">
                 <div class="row">
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="description">Project Name</label>
                          <input type="text" id="project_name_preview" class="form-control" value="{{ $forecastData->project_name }}" readonly/>
                       </div>
                    </div>

                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="contract_value">Contract Value</label>
                          <input type="text" id="contract_value_preview" class="form-control"  value="{{ $forecastData->contract_value }}" readonly/>
                       </div>
                    </div>
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="budget_value">Budget Value</label>
                          <input type="text" id="budget_value_preview" class="form-control"  value="{{ $forecastData->budget_value }}" readonly/>
                       </div>
                    </div>
                 </div>


                 <div class="row">
                    <div class="invoice_table_list">
                       <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Claim</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody id="invoice_table_list_preview" data-gstrate="">
                                @foreach ($forecastData->monthRevenues as $value)
                                    <tr>
                                        <td>{{ $value->month }}</td>
                                        <td>{{ $value->forecast_claim.'%' }}</td>
                                        <td>{{ $value->forecast_claim_value }}</td>
                                    </tr>
                                @endforeach
                                <tr id="total_invoice_row">
                                    <td></td>
                                    <td class="text-center sub_total">Total Percentage</td><td id="invoice_subtotal_val">{{ $forecastData->total_percentage.'%' }}</td><td></td>
                                 </tr>

                                 <tr id="invoice_total_row">
                                    <td></td>
                                    <td class="text-center">Total Value</td><td id="grand_total_val">${{ $forecastData->total }}</td><td></td>
                                 </tr>
                            </tbody>
                       </table>
                    </div>
                 </div>

                 <div class="row mt-3">
                    <div class="col-12">
                       <div class="form-group submit-btn text-center">
                          <a href="{{ route('admin.forcast.set_up.list') }}" class="btn btn-primary">Back to Setup</a>
                       </div>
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
  @include('admin.flash_message.message')
@endsection

<script>
    // JavaScript to populate preview data will be added here
</script>
