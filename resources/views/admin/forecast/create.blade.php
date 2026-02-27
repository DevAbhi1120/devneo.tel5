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

              <form name="invoice_frm" id="invoice_frm" method="post" action="{{ route('admin.forecast.store.setup') }}" class="needs-validation" enctype="multipart/form-data" novalidate>
                 @csrf
                 <input type="hidden" id="total_percent" name="total_percent" value="" />
                 <input type="hidden" id="grand_total" name="grand_total" value="" />

                 <div class="row">
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="description">Description <span class="danger">*</span></label>
                          <select name="description" id="project_id" class="form-control" required>
                            <option value="">Select Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->project_name }}</option>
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
                          <input type="text" id="contract_value" name="contract_value" class="form-control" required value="" readonly=""/>
                       </div>
                       @if ($errors->has('contract_value'))
                          <span class="text-danger error">{{ $errors->first('contract_value') }}</span>
                       @endif
                    </div>
                    <div class="col-lg-4">
                       <div class="form-group">
                          <label for="budget_value">Budget Value <span class="danger">*</span></label>
                          <input type="text" id="budget_value" name="budget_value" class="form-control" value="" required placeholder="TYPE" readonly=""/>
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
                                <th>Claim %</th>
                                <th>Value</th>

                             </tr>
                          </thead>
                          <tbody id="invoice_table_list" data-gstrate="">
                                <tr>
                                   <td>
                                    <select name="invoice[0][month]" id="month_0" class="form-select" required>
                                        <option value="">Select Title</option>
                                        <option value="January">January</option>
                                        <option value="February">February</option>
                                        <option value="March">March</option>
                                        <option value="April">April</option>
                                        <option value="May">May</option>
                                        <option value="June">June</option>
                                        <option value="July">July</option>
                                        <option value="August">August</option>
                                        <option value="September">September</option>
                                        <option value="October">October</option>
                                        <option value="November">November</option>
                                        <option value="December">December</option>
                                    </select>

                                   </td>
                                   <td>
                                        <input type="text" name="invoice[0][claim]" id="description_0" placeholder="Type Percentage" class="form-control required claim" required value="" />
                                   </td>
                                   <td>
                                        <input class="form-control required" type="text" name ="invoice[0][selectedVal]" id="selectedVal_0" required placeholder="value" readonly />
                                   </td>

                                      <td>
                                         <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i> More</a>
                                      </td>

                                </tr>
                                <input type="hidden" name="sub_total" id="sub_total">
                                <tr id="total_invoice_row">
                                   <td></td>
                                   <td class="text-center sub_total">Total Percentage</td><td id="invoice_subtotal_val"></td><td></td>
                                </tr>

                                <tr id="invoice_total_row">
                                   <td></td>
                                   <td class="text-center">Total Value</td><td id="grand_total_val"></td><td></td>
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
