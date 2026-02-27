@extends('layouts.admin.master.master',['layout'=>'receive_money'])
@section('title', 'NEO - View Receive Money')
@section('content')
<style>
    .non-clickable {
        pointer-events: none;
        background-color: #e9ecef; /* optional: disabled look */
        color: #6c757d;           /* optional: disabled text color */
    }
</style>
<!-- Main content -->
<section class="content spend-money">
    {{-- <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
           <i class="fa fa-arrow-left text-white"></i> Back
        </button>
    </div> --}}
    <div class="row">
        @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div>{{$error}}</div>
                @endforeach
            @endif

      <div class="col-12">
        <div class="box">
          <div class="box-header">
            <h4 class="box-title text-uppercase">View Receive Money</h4>
             <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
                    <i class="fa fa-arrow-left text-white"></i> Back
                </button>
            </div>
          </div>
          <div class="box-body">
                  <div class="row mt-2">
                      <div class="col-lg-6">
                          <div class="form-group">
                              <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                              <input type="text" disabled value="{{ \Carbon\Carbon::parse($received_money->transaction_date)->format('d-m-Y') }}" id="transaction_date" class="form-select" />
                          </div>
                          @if ($errors->has('transaction_date'))
                              <span class="text-danger error">{{ $errors->first('transaction_date') }}</span>
                          @endif
                      </div>
                      {{-- <div class="col-lg-6">
                        <div class="form-group">
                            <label for="supplier">Supplier <span class="danger">*</span></label>
                            <select name="supplier" id="supplier" disabled class="form-select">
                                <option value="">Select Supplier</option>
                                @if ($suppliers)
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier['id'] }}" @if($received_money->supplier == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if ($errors->has('supplier'))
                            <span class="text-danger error">{{ $errors->first('supplier') }}</span>
                        @endif
                    </div> --}}
                      <div class="col-lg-6">
                            <div class="form-group">
                                <label for="from">From<span class="danger">*</span></label>
                                <input type="text" name="from" readonly value="{{isset($received_money->from) && $received_money->from ? $received_money->from : ''}}" placeholder="TYPE..." id="from" class="form-control" />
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
                            <textarea rows="4" name="detail" readonly id="detail" class="form-control">{{isset($received_money->detail) && $received_money->detail ? $received_money->detail : ''}}</textarea>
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
                              <input type="text" name="value" readonly value="{{isset($received_money->value) && $received_money->value ? $received_money->value : ''}}" id="value" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                          </div>
                          @if ($errors->has('value'))
                              <span class="text-danger error">{{ $errors->first('value') }}</span>
                          @endif
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group">
                              <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                              <input type="text" name="value_ex_gst" id="value_ex_gst" class="form-control" readonly value="{{isset($received_money->value_ex_gst) && $received_money->value_ex_gst ? $received_money->value_ex_gst : ''}}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                      @if(isset($received_money->getCategoryData) && $received_money->getCategoryData && count($received_money->getCategoryData)>0)
                                      @foreach ($received_money->getCategoryData as $index => $val)
                                      <tr>
                                          <td>
                                              <select name="spend[{{$index}}][category]" id="category_{{$index}}" data-route="{{ route('admin.receive.item.by.category.id') }}" disabled class="form-select receive_category required">
                                                  <option value="">SELECT CATEGORY</option>
                                                  @if($categories)
                                                      @foreach ($categories as $category)
                                                          <option value="{{ $category['id'] }}" {{ $val['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                      @endforeach
                                                  @endif
                                              </select>
                                          </td>
                                          <td>
                                            <select name="spend[{{$index}}][item]" disabled id="item_{{$index}}" class="form-select item non-clickable">
                                                <option value="">SELECT ITEM</option>
                                            </select>
                                            <input type="hidden" id="selected_item_{{$index}}" value="{{ $val['category_id'] }}">
                                          </td>
                                          <td>
                                              <input type="text" name="spend[{{$index}}][value]" id="value_{{$index}}" readonly class="form-control required spend_value" value="{{isset($val->price) && $val->price ? $val->price : ''}}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                          </td>
                                          <td>
                                              <select name="spend[{{$index}}][code_to]" id="codeto_{{$index}}" disabled class="form-select spend_code required">
                                                  <option value="">Select Code</option>
                                                  @if ($code_list)
                                                      @foreach ( $code_list as $code)
                                                          <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $val['code_name']== $code['code'] ? 'selected' : ''}}>{{ $code['code'] }}</option>
                                                      @endforeach
                                                  @endif
                                              </select>
                                          </td>
                                          <td>
                                              <select name="spend[{{$index}}][job_code]" id="jobcode_{{$index}}" disabled class="form-select spend_job required">
                                                  <option value="">Select Job</option>
                                                  @if ($job_codes)
                                                      @foreach ( $job_codes as $code)
                                                          <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}" {{ $val['job_id']== $code['job_id'] ? 'selected' : ''}}>{{ $code['job_code'] }}</option>
                                                      @endforeach
                                                  @endif
                                              </select>
                                          </td>
                                          <td class="text-center">
                                            <select class="form-select select2" disabled>
                                                <option value="">Select Tax Rate</option>
                                                <option data-projectid="1" value="1" {{ old("receive.$index.tax_rate", $val['tax_rate'] ?? '') == 1 ? 'selected' : '' }}>GST Free Expenses</option>
                                                <option data-projectid="2" value="2" {{ old("receive.$index.tax_rate", $val['tax_rate'] ?? '') == 2 ? 'selected' : '' }}>GST Expenses</option>
                                                {{-- @for ($i = 1; $i <= 10; $i++)
                                                    <option data-projectid="{{ $i }}" 
                                                            value="{{ $i }}" @if($val['tax_rate'] == $i) selected @endif>
                                                        {{ $i }}
                                                    </option>
                                                @endfor --}}
                                            </select>
                                        </td>
                                        </tr>
                                          @endforeach
                                          @else
                                          <tr>
                                          <td>
                                            <select name="spend[0][category]" id="category_0" data-route="{{ route('admin.receive.item.by.category.id') }}" class="form-select receive_category required">
                                                <option value="">SELECT CATEGORY</option>
                                                @if($categories)
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="spend[0][item]" id="item_0" class="form-select item required" disabled>
                                                <option value="">SELECT ITEM</option>

                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="spend[0][value]" id="value_0"  class="form-control required spend_value" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                        </td>
                                        <td>
                                            <select name="spend[0][code_to]" id="codeto_0"  class="form-select spend_code required">
                                                <option value="">Select Code</option>
                                                @if ($code_list)
                                                    @foreach ( $code_list as $code)
                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}">{{ $code['code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="spend[0][job_code]" id="jobcode_0"  class="form-select spend_job required">
                                                <option value="">Select Job</option>
                                                @if ($job_codes)
                                                    @foreach ( $job_codes as $code)
                                                        <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <!-- <td>
                                          <select name="spend[0][job_code]" id="jobcode_0"  class="form-select spend_job required">
                                              <option value="">Select Job</option>
                                              @if ($job_codes)
                                                  @foreach ( $job_codes as $code)
                                                      <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                  @endforeach
                                              @endif
                                          </select>
                                        </td> -->
                                        <td class="text-center">
                                            <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-receive-value"><i class="fa fa-plus-circle"></i> More</a>
                                        </td>
                                        </tr>
                                        @endif
                                      <tr id="receive_total_row">
                                          <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="receive_total_val">{{ '$'.$received_money->total_amount }}</td>
                                      </tr>
                                      <input type="hidden" name="total_receive_amount" id="total_receive_amount" value="{{ $received_money->total_amount }}"/>
                                  </tbody>
                              </table>
                          </div>
                      </div>
                  </div>
                  <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="notes">Notes <span class="danger">*</span></label>
                            <textarea rows="4" name="notes" readonly id="notes" class="form-control">{{isset($received_money->notes) && $received_money->notes ? $received_money->notes : ''}}</textarea>
                        </div>
                        @if ($errors->has('notes'))
                            <span class="text-danger error">{{ $errors->first('notes') }}</span>
                        @endif
                    </div>
                </div>
                  <div class="row support_document">
                      <div class="form-group">
                          <label for="upload_supporting_document">Supporting Document</label>
                          {{-- <input type="file" class="form-control" name="support_document" id="support_document" /> --}}
                      </div>
                      @if ($received_money->documents->isNotEmpty())
                      @php
                          $signature_url = '';
                      @endphp
                      @if(isset($received_money->documents[0]['file_path']))
                          @php
                              $fileName = 'cashflow/receive_money/'.$received_money->documents[0]['file_path'];
                              $signature_url = Storage::url($fileName);
                          @endphp
                      @endif
                      <div class="signature"> 
                          <i class="fa fa-pdf"></i>
                          <a href="{{ $signature_url }}" class="btn btn-sm btn-primary" target="_blank">{{$received_money->documents[0]['name']}}</a>
                      </div>
                  @endif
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
