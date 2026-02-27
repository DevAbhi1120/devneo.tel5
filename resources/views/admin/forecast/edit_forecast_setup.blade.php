@extends('layouts.admin.master.master',['layout'=>'forecast'])
@section('title', 'NEO - Manage Forecast')
@section('content')

<div class="content-header forecast">
    <div class="d-flex align-items-center">
      <div class="me-auto">
        <h3 class="page-title">Forecast Setup Add</h3>
      </div>
    </div>
</div>

<section class="content project plant">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-body">

              <form name="invoice_frm" id="invoice_frm" method="post" action="{{ route('admin.forecast.update.setup',[$setupData->id]) }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                 @csrf
                 <input type="hidden" id="total_percent" name="total_percent" value="" />
                 <input type="hidden" id="grand_total" name="grand_total" value="" />

                 <div class="row">
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="description">Project Name <span class="danger">*</span></label>
                          <select name="description" id="project_id" class="form-control" required>
                            <option value="">Select Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ $project->id == $setupData->description_id ? 'selected' : ''}}>{{ $project->project_name }}</option>
                            @endforeach
                          </select>
                       </div>
                       @if ($errors->has('description'))
                          <span class="text-danger error">{{ $errors->first('description') }}</span>
                       @endif
                    </div>

                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="contract_value">Contract Value <span class="danger">*</span></label>
                          <input type="text" id="contract_value" name="contract_value" class="form-control" required value="{{ $setupData->contract_value }}" readonly=""/>
                       </div>
                       @if ($errors->has('contract_value'))
                          <span class="text-danger error">{{ $errors->first('contract_value') }}</span>
                       @endif
                    </div>
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="budget_value">Budget Value <span class="danger">*</span></label>
                          <input type="text" id="budget_value" name="budget_value" class="form-control" value="{{ $setupData->budget_value }}" required placeholder="TYPE" readonly=""/>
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

                             </tr>
                          </thead>
                          <tbody id="invoice_table_list" data-gstrate="">
                            @foreach ($setupData->monthRevenues as $index => $value)
                                <tr>
                                   <td>
                                    <select name="invoice[{{$index}}][month]" id="month_{{$index}}" class="form-select" required>
                                        <option value="">Select Title</option>
                                        <option value="January" {{ $value->month == 'January' ? 'selected' : '' }}>January</option>
                                        <option value="February" {{ $value->month == 'February' ? 'selected' : '' }}>February</option>
                                        <option value="March" {{ $value->month == 'March' ? 'selected' : '' }}>March</option>
                                        <option value="April" {{ $value->month == 'April' ? 'selected' : '' }}>April</option>
                                        <option value="May" {{ $value->month == 'May' ? 'selected' : '' }}>May</option>
                                        <option value="June" {{ $value->month == 'June' ? 'selected' : '' }}>June</option>
                                        <option value="July" {{ $value->month == 'July' ? 'selected' : '' }}>July</option>
                                        <option value="August" {{ $value->month == 'August' ? 'selected' : '' }}>August</option>
                                        <option value="September" {{ $value->month == 'September' ? 'selected' : '' }}>September</option>
                                        <option value="October" {{ $value->month == 'October' ? 'selected' : '' }}>October</option>
                                        <option value="November" {{ $value->month == 'November' ? 'selected' : '' }}>November</option>
                                        <option value="December" {{ $value->month == 'December' ? 'selected' : '' }}>December</option>
                                    </select>

                                   </td>
                                   <td>
                                        <input type="text" name="invoice[{{$index}}][claim]" id="description_{{$index}}" class="form-control required claim" required value="{{ $value->forecast_claim }}" />
                                   </td>
                                   <td>
                                        <input class="form-control required" type="text" name ="invoice[{{$index}}][selectedVal]" id="selectedVal_{{$index}}" value="{{ $value->forecast_claim_value }}" required placeholder="value"  />
                                   </td>

                                      <td>
                                        @if ($loop->iteration > 1)
                                            <a href="javascript:void(0)" class="btn btn-danger remove-invoice-value"><i class="fa fa-trash"></i></a>
                                        @else
                                            <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i> More</a>
                                        @endif
                                      </td>

                                </tr>
                                @endforeach
                                <input type="hidden" name="sub_total" id="sub_total">
                                <tr id="total_invoice_row">
                                   <td></td>
                                   <td class="text-center sub_total">Total Percentage</td><td id="invoice_subtotal_val">
                                    @if($setupData->total_percentage) 
                                       {{ $setupData->total_percentage.' %' }}
                                    @endif</td><td></td>
                                </tr>

                                <tr id="invoice_total_row">
                                   <td></td>
                                   <td class="text-center">Total Value</td><td id="grand_total_val">

                                    @if($setupData->total) 
                                       ${{ $setupData->total }}
                                    @endif</td><td></td>
                                </tr>

                             </tbody>
                       </table>
                    </div>
                 </div>

                 <div class="row mt-3">
                    <div class="col-12">
                       <div class="form-group submit-btn text-center">
                          <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Submit" />
                       </div>
                    </div>
                 </div>
              </form>
           </div>
        </div>
      </div>

      <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  @include('admin.forecast.modal.add_month_forecast_modal')

<!-- /.content -->
@endsection
<script>
    var getBudgetValueRoute="{{ route('admin.forcast.budget.value') }}"
</script>

@section('flash')
  @include('admin.flash_message.message')
@endsection
