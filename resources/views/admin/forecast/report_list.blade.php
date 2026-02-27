@extends('layouts.admin.master.master',['layout'=>'forecast'])
@section('title', 'NEO - Manage Forecast')
@section('content')

<div class="content-header forecast">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title">Forecast Report</h3>
      </div>
    </div>
</div>

<section class="content project plant">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">
              <form name="invoice_frm" id="invoice_frm" method="post" action="#" class="needs-validation" enctype="multipart/form-data" novalidate>
                 @csrf
                 <input type="hidden" id="total_actual_claim" name="total_actual_claim" value="" />
                 <input type="hidden" id="total_difference_value" name="total" value="" />
                 <input type="hidden" name="forecast_id" value="{{ $allForecast->id }}">
                 <div class="row">
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="description">Project Name <span class="danger">*</span></label>
                          <input type="text" name="project_id" class="form-control" value="{{ isset($allForecast->project) && $allForecast->project ? $allForecast->project->project_name : '' }}" disabled>
                       </div>
                       @if ($errors->has('description'))
                          <span class="text-danger error">{{ $errors->first('description') }}</span>
                       @endif
                    </div>

                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="contract_value">Contract Value <span class="danger">*</span></label>
                          <input type="text" id="contract_value" name="contract_value" class="form-control" required value="{{ $allForecast->contract_value }}" disabled/>
                       </div>
                       @if ($errors->has('contract_value'))
                          <span class="text-danger error">{{ $errors->first('contract_value') }}</span>
                       @endif
                    </div>
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="budget_value">Budget Value <span class="danger">*</span></label>
                          <input type="text" id="budget_value" name="budget_value" class="form-control" value="{{ $allForecast->budget_value }}" required placeholder="TYPE" disabled/>
                       </div>
                       @if ($errors->has('budget_value'))
                          <span class="text-danger error">{{ $errors->first('budget_value') }}</span>
                       @endif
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
                                <th>Actual Month Claim</th>
                                <th>Forecast Actual Difference</th>
                             </tr>
                           </thead>
                           <tbody id="invoice_table_list" data-gstrate="">
                              {{-- @foreach ($allForecast->monthRevenues as $key =>$value)
                                 <input type="hidden" name="invoice[0][id]" id="month_{{ $key}}" value="{{ $value->id}}">
                                 <tr>
                                    <td>
                                        <input type="text" name="invoice[0][month]" id="month_{{ $key}}" class="form-control required claim" required value="{{ $value->month}}" disabled/>
                                    </td>
                                    <td>
                                        <input type="text" name="invoice[0][claim]" id="description_{{$key}}" class="form-control required claim" required value="{{ $value->forecast_claim}}" disabled/>
                                    </td>
                                    <td>
                                        <input class="form-control required" type="text" name ="invoice[0][selectedVal]" id="selectedVal_{{ $key}}" required placeholder="value" value="{{ $value->forecast_claim_value}}"  disabled/>
                                    </td>

                                    <td>
                                       <input class="form-control required" type="text" name ="invoice[{{$key}}][month_claim]" id="month_claim_{{ $key}}" required placeholder="" value="{{ $value->actual_month_claim }}" max="{{ $value->forecast_claim_value}}"/>
                                    </td>
                                    <td>
                                        <input class="form-control required" type="text" name ="invoice[{{$key}}][difference]" id="difference_{{ $key}}" required   value="{{ $value->forecast_actual_difference }}" placeholder="" readonly/>
                                    </td>

                                </tr>
                              @endforeach --}}
                              @foreach ($allForecast->monthRevenues as $key => $value)
                                    <input type="hidden" name="invoice[{{$key}}][id]" id="id_{{ $key }}" value="{{ $value->id }}">
                                    <tr>
                                       <td>
                                             <input type="text" name="invoice[0][month]" id="month_{{ $key }}" class="form-control required claim" required value="{{ $value->month }}" disabled />
                                       </td>
                                       <td>
                                             <input type="text" name="invoice[0][claim]" id="description_{{ $key }}" class="form-control required claim" required value="{{ $value->forecast_claim }}" disabled />
                                       </td>
                                       <td>
                                             <input class="form-control required" type="text" name="invoice[0][selectedVal]" id="selectedVal_{{ $key }}" required placeholder="value" value="{{ $value->forecast_claim_value }}" disabled />
                                       </td>
                                       <td>
                                             <input class="form-control required" type="text" name="invoice[{{ $key }}][month_claim]" id="month_claim_{{ $key }}" required placeholder="" value="{{ $value->actual_month_claim }}" max="{{ $value->forecast_claim_value }}" disabled />
                                       </td>
                                       <td>
                                             <input class="form-control required" type="text" name="invoice[{{ $key }}][difference]" id="difference_{{ $key }}" required value="{{ $value->forecast_actual_difference }}" placeholder="" readonly />
                                       </td>
                                    </tr>
                                 @endforeach

                                 <tr id="invoice_total_row">
                                    <td></td>
                                    <td></td>
                                    <td class="text-center">Total</td>
                                    <td id="invoice_total_val">{{ $allForecast->total_actual_claim }}</td>
                                    <td id="total_difference">{{ $allForecast->total }}</td>
                                 </tr>

                           </tbody>
                       </table>
                    </div>
                 </div>

                 {{-- <div class="row mt-3">
                    <div class="col-12">
                       <div class="form-group submit-btn text-center">
                          <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Submit" />
                       </div>
                    </div>
                 </div> --}}
              </form>
           </div>
        </div>
      </div>

      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>

<!-- /.content -->
@endsection
<script>
    var getBudgetValueRoute="{{ route('admin.forcast.budget.value') }}"
</script>

@section('flash')
  @include('admin.flash_message.message')
@endsection
