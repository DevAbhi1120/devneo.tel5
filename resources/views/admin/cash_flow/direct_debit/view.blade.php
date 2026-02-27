@extends('layouts.admin.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - View Direct Debit')
@section('content')
<!-- Main content -->
<section class="content direct-debit">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title text-uppercase">View Direct Debit</h4>
          <div class="add-direct-debit-section">
              <div class="form-group">
                  <a class="btn btn-primary" href="{{ route('admin.direct.debit.datatable.list') }}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
              </div>
          </div>
        </div>
        <div class="box-body">
                <div class="row mt-2">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="supplier">Supplier <span class="danger">*</span></label>
                            <select name="supplier" id="supplier" disabled class="form-select " readonly>
                                <option value="">Select Supplier</option>
                                @if ($suppliers)
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier['id'] }}" @if($direct_debit->supplier == $supplier['id']) selected @endif>{{ $supplier['supplier_name'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if ($errors->has('supplier'))
                            <span class="text-danger error">{{ $errors->first('supplier') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="payment_date">Payment Start Date <span class="danger">*</span></label>
                            <input type="text" name="payment_date" id="payment_date" disabled placeholder="dd-mm-yyyy" value="{{ \Carbon\Carbon::parse($direct_debit->payment_date)->format('d/m/Y') }}" class="form-select" />

                        </div>
                        @if ($errors->has('payment_date'))
                            <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="detail">Details <span class="danger">*</span></label>
                            <textarea rows="4" name="detail" id="detail" readonly class="form-control">{{ $direct_debit->detail }}</textarea>
                        </div>
                        @if ($errors->has('detail'))
                            <span class="text-danger error">{{ $errors->first('detail') }}</span>
                        @endif
                    </div>
                </div>
                
                <div class="row mt-2">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="recurring">Recurring <span class="danger">*</span></label>
                            <select name="recurring_type" id="recurring_type" disabled class="form-select " >
                                <option value="">Select Recurring</option>
                                @if ($suppliers)
                                    @foreach ($recurring_type as $type)
                                        <option value="{{ $type['id'] }}" @if($type['id'] == $direct_debit->recurring_type) selected @endif>{{ $type['name'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if ($errors->has('recurring'))
                            <span class="text-danger error">{{ $errors->first('recurring') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="end_date">Payment End Date <span class="danger">*</span></label>
                            <input type="text" name="end_date" id="end_date" placeholder="dd-mm-yyyy" disabled class="form-select" value="{{ \Carbon\Carbon::parse($direct_debit->end_date)->format('d/m/Y') }}" readonly/>
                        </div>
                        @if ($errors->has('end_date'))
                            <span class="text-danger error">{{ $errors->first('end_date') }}</span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="value">Value (INC. GST)<span class="danger">*</span></label>
                            <input type="text" name="value" id="value" class="form-control" value="{{ $direct_debit->value }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" readonly />
                        </div>
                        @if ($errors->has('value'))
                            <span class="text-danger error">{{ $errors->first('value') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                            <input type="text" name="value_ex_gst" id="value_ex_gst" class="form-control" value="{{ $direct_debit->value_ex_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" readonly />
                        </div>
                        @if ($errors->has('value_ex_gst'))
                            <span class="text-danger error">{{ $errors->first('value_ex_gst') }}</span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="direct_debit_table_list">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Item</th>
                                        <th>Value</th>
                                        <th>Coded To</th>
                                        <th>Cost Code</th>
                                    </tr>
                                </thead>
                                <tbody id="direct_debit_table_list">

                                    @foreach ($direct_debit->category_data as $index => $val)
                                    <tr>
                                        <td>
                                            <select name="debit[{{$index}}][category]" id="category_{{$index}}" disabled data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select debit_category required ">
                                                <option value="">SELECT CATEGORY</option>
                                                @if($categories)
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['id'] }}"{{ $val['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][item]" id="item_{{$index}}" class="form-select item required " disabled>
                                                <option value="">SELECT ITEM</option>
                                            </select>
                                            <input type="hidden" id="selected_item_{{$index}}" value="{{ $val['category_id'] }}">

                                        </td>
                                        <td>
                                            <input type="text" name="debit[{{$index}}][value]" id="value_{{$index}}"  class="form-control required debit_value" value="{{ $val['price']}}" readonly onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][code_to]" id="codeto_{{$index}}" disabled class="form-select debit_code required ">
                                                <option value="">Select Code</option>
                                                @if ($code_list)
                                                    @foreach ( $code_list as $code)
                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $val['code_name']== $code['code'] ? 'selected' : ''}}>{{ $code['code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][job_code]" id="jobcode_{{$index}}" disabled class="form-select debit_job required ">
                                                <option value="">Select Cost Code</option>
                                                @if ($job_codes)
                                                    @foreach ( $job_codes as $code)
                                                        <option data-projectid="{{ $code['project_id'] }}" {{ $val['job_id']== $code['job_id'] ? 'selected' : ''}} value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr id="debit_total_row">
                                        <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="debit_total_val">{{ $direct_debit->total_amount }}</td>
                                    </tr>
                                    <input type="hidden" name="total_debit_amount" id="total_debit_amount" value=""/>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row support_document">
                    @if ($direct_debit->documents->isNotEmpty())

                        @php
                            $signature_url = '';
                        @endphp

                        @if(isset($direct_debit->documents[0]['file_path']))
                            @php
                                $fileName = 'cashflow/direct_debit/'.$direct_debit->documents[0]['file_path'];
                                $signature_url = Storage::url($fileName);
                            @endphp
                        @endif
                        
                        <div class="signature"> 
                            <i class="fa fa-pdf"></i>
                            <a href="{{ $signature_url }}" class="btn btn-sm btn-primary" target="_blank">{{$direct_debit->documents[0]['name']}}</a>
                        </div>
                    @endif
                </div>
                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="notes">Notes <span class="danger">*</span></label>
                            <textarea rows="2" name="notes" readonly id="notes" class="form-control">{{ $direct_debit->notes }}</textarea>
                        </div>
                        @if ($errors->has('notes'))
                            <span class="text-danger error">{{ $errors->first('notes') }}</span>
                        @endif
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

