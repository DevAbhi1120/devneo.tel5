@extends('layouts.admin.master.master',['layout'=>'receive_money'])
@section('title', 'NEO - Manage receive Money')
@section('content')
<!-- Main content -->
<style>
.invalid-feedback {
    font-size: 1rem !important;
    font-weight: 400 !important;
    color: red !important;
}
</style>
<section class="content receive-money">
    <div class="row">
      <div class="col-12">
        <div class="box">
          <div class="box-header d-flex justify-content-between align-items-center">
                <h4 class="box-title text-uppercase mb-0">Add Receive Money</h4>
                <a href="{{ route('admin.receive.money.datatable.list') }}" class="btn btn-primary text-uppercase">
                    <i class="fa fa-arrow-left text-white"></i> Back
                </a>
          </div>
          <div class="box-body">
              <form action="{{ route('admin.receive.money.store') }}" name="add-receive" method="post" class="needs-validation" enctype="multipart/form-data" id="receiveForm" novalidate>
                  @csrf
                  <div class="row mt-2">
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                              <input type="text" name="transaction_date" value="{{old('transaction_date')}}" id="transaction_date" class="form-select" required />
                              <div class="invalid-feedback">Please provide a transaction date.</div>
                            </div>
                            @if ($errors->has('transaction_date'))
                                <span class="text-danger error">{{ $errors->first('transaction_date') }}</span>
                            @endif
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="from">From<span class="danger">*</span></label>
                                <input type="text" value="{{old('from')}}" name="from" placeholder="TYPE..." id="from" class="form-control" required />
                                <div class="invalid-feedback">Please provide the 'From' information.</div>
                            </div>
                            @if ($errors->has('from'))
                                <span class="text-danger error">{{ $errors->first('from') }}</span>
                            @endif
                      </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="detail">Details <span class="danger">*</span></label>
                                <textarea rows="4" name="detail" id="detail" class="form-control" required>{{ old('detail') }}</textarea>
                                <div class="invalid-feedback">Please provide details.</div>
                            </div>
                            @if ($errors->has('detail'))
                                <span class="text-danger error">{{ $errors->first('detail') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <label for="value">Value (INC. GST) <span class="danger">*</span></label>
                              <input type="text" name="value" value="{{old('value')}}" id="value" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" required />
                              <div class="invalid-feedback">Please provide a value (Inc. GST).</div>
                          </div>
                          @if ($errors->has('value'))
                              <span class="text-danger error">{{ $errors->first('value') }}</span>
                          @endif
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                              <input type="text" name="value_ex_gst" value="{{old('value_ex_gst')}}" id="value_ex_gst" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" required />
                              <div class="invalid-feedback">Please provide a value (Exc. GST).</div>
                          </div>
                          @if ($errors->has('value_ex_gst'))
                              <span class="text-danger error">{{ $errors->first('value_ex_gst') }}</span>
                          @endif
                      </div>
                  </div>
                  <div class="row">
                    <div class="col-lg-12">
                        <div class="receive_money_table_list">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Item</th>
                                        <th>Value</th>
                                        <th>Coded To</th>
                                        <th>Cost Code</th>
                                        <th>Tax Rate</th>
                                    </tr>
                                </thead>
                                <tbody id="receive_money_table_list">
                                    <tr>
                                        <td>
                                            <select name="receive[0][category]" id="category_0" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select receive_category required" required>
                                                <option value="">SELECT CATEGORY</option>
                                                @if($categories)
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['id'] }}" {{ old("receive.0.category") == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="invalid-feedback">Please select a category.</div>
                                        </td>
                                        <td>
                                            <select name="receive[0][item]" id="item_0" class="form-select item required" disabled required>
                                                <option value="">SELECT ITEM</option>
                                            </select>
                                            <div class="invalid-feedback">Please select an item.</div>
                                        </td>
                                        <td>
                                            <input type="text" name="receive[0][value]" value="{{old('receive.0.value')}}" id="value_0" class="form-control required receive_value" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57" required />
                                            <div class="invalid-feedback">Please provide a value.</div>
                                        </td>
                                        <td>
                                            <select name="receive[0][code_to]" id="codeto_0" class="form-select receive_code required" required>
                                                <option value="">Select Code</option>
                                                @if ($code_list)
                                                    @foreach ( $code_list as $code)
                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ old("receive.0.code_to") == $code['id'] ? 'selected' : '' }}>{{ $code['code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="invalid-feedback">Please select a code.</div>
                                        </td>
                                        <td>
                                            <select name="receive[0][job_code]" id="jobcode_0" class="form-select receive_job required" required>
                                                <option value="">Select Cost Code</option>
                                                @if ($job_codes)
                                                    @foreach ( $job_codes as $code)
                                                        <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}" {{ old("receive.0.job_code") == $code['job_id'] ? 'selected' : '' }}>{{ $code['job_code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <div class="invalid-feedback">Please select a cost code.</div>
                                        </td>
                                        <td>
                                            <select name="receive[0][tax_rate]" class="form-select select2">
                                                <option value="">Select Tax Rate</option>
                                                <option data-projectid="1" value="1">GST Free Expenses</option>
                                                <option data-projectid="2" value="2">GST Expenses</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-receive-value"><i class="fa fa-plus-circle"></i> More</a>
                                        </td>
                                    </tr>
                                    <tr id="receive_total_row">
                                        <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td>
                                        <td id="receive_total_val"></td>
                                        <td colspan="4">
                                            <div id="error-message" style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;"></div>
                                        </td>
                                    </tr>
                                    <input type="hidden" name="total_receive_amount" id="total_receive_amount" value=""/>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                  <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea rows="4" name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
                        </div>
                        @if ($errors->has('notes'))
                            <span class="text-danger error">{{ $errors->first('notes') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row support_document">
                    <div class="form-group">
                        <label for="upload_supporting_document">Supporting Document</label>
                        <input type="file" value="{{old('support_document')}}" class="form-control" name="support_document" id="support_document" />
                    </div>
                </div>
                  <div class="row">
                      <div class="form-group text-center">
                           
                           <input type="submit" id="receiveSubmitBtn" name="submit" class ="btn btn-primary text-uppercase" value="submit" / >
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
<!-- /.content -->
@endsection