@extends('layouts.admin.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - Edit Direct Debit')
@section('content')
<section class="content direct-debit">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title text-uppercase">Edit Direct Debit</h4>
          <div class="add-direct-debit-section">
              <div class="form-group">
                  <a class="btn btn-primary" href="{{ route('admin.direct.debit.datatable.list') }}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
              </div>
          </div>
        </div>
        <div class="box-body">
            <form action="{{ route('admin.direct.debit.update',[$direct_debit->id]) }}" name="edit-debit" method="post" class="needs-validation" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="supplier">Supplier <span class="danger">*</span></label>
                            <select name="supplier" id="supplier" class="form-select">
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
                            <input type="text" name="payment_date" id="payment_date" placeholder="dd-mm-yyyy" value="{{ \Carbon\Carbon::parse($direct_debit->payment_date)->format('d/m/Y') }}" class="form-select" />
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
                            <textarea rows="4" name="detail" id="detail" class="form-control">{{ $direct_debit->detail }}</textarea>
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
                            <select name="recurring_type" id="recurring_type" class="form-select">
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
                            <input type="text" name="end_date" id="end_date" placeholder="dd-mm-yyyy" class="form-select" value="{{ \Carbon\Carbon::parse($direct_debit->end_date)->format('d/m/Y') }}" />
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
                            <input type="text" name="value" id="value" class="form-control" value="{{ $direct_debit->value }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                        </div>
                        @if ($errors->has('value'))
                            <span class="text-danger error">{{ $errors->first('value') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                            <input type="text" name="value_ex_gst" readonly id="value_ex_gst" class="form-control" value="{{ $direct_debit->value_ex_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                    @if(isset($direct_debit->category_data) && $direct_debit->category_data && count($direct_debit->category_data) > 0)
                                    @foreach ($direct_debit->category_data as $index => $val)
                                    <tr>
                                        <td>
                                            <select name="debit[{{$index}}][category]" id="category_{{$index}}" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select debit_category required">
                                                <option value="">SELECT CATEGORY</option>
                                                @if($categories)
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['id'] }}"{{ $val['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][item]" id="item_{{$index}}" class="form-select item required" disabled>
                                                <option value="">SELECT ITEM</option>
                                            </select>
                                            <input type="hidden" id="selected_item_{{$index}}" value="{{ $val['category_id'] }}">
                                        </td>
                                        <td>
                                            <input type="text" name="debit[{{$index}}][value]" id="value_{{$index}}"  class="form-control required debit_value" value="{{ $val['price']}}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][code_to]" id="codeto_{{$index}}"  class="form-select debit_code required">
                                                <option value="">Select Code</option>
                                                @if ($code_list)
                                                    @foreach ( $code_list as $code)
                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $val['code_name']== $code['code'] ? 'selected' : ''}}>{{ $code['code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[{{$index}}][job_code]" id="jobcode_{{$index}}"  class="form-select debit_job required">
                                                <option value="">Select Cost Code</option>
                                                @if ($job_codes)
                                                    @foreach ( $job_codes as $code)
                                                        <option data-projectid="{{ $code['project_id'] }}" {{ $val['job_id']== $code['job_id'] ? 'selected' : ''}} value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            @if($index ==0)
                                                <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-debit-value"><i class="fa fa-plus-circle"></i> More</a>
                                            @else 
                                                <a href="javascript:void(0)" class="btn btn-danger remove-debit-value"><i class="fa fa-trash"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td>
                                            <select name="debit[0][category]" id="category_0" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select debit_category required">
                                                <option value="">SELECT CATEGORY</option>
                                                @if($categories)
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[0][item]" id="item_0" class="form-select item required" disabled>
                                                <option value="">SELECT ITEM</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="debit[0][value]" id="value_0"  class="form-control required debit_value" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                        </td>
                                        <td>
                                            <select name="debit[0][code_to]" id="codeto_0"  class="form-select debit_code required">
                                                <option value="">Select Code</option>
                                                @if ($code_list)
                                                    @foreach ( $code_list as $code)
                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}">{{ $code['code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td>
                                            <select name="debit[0][job_code]" id="jobcode_0"  class="form-select debit_job required">
                                                <option value="">Select Cost Code</option>
                                                @if ($job_codes)
                                                    @foreach ( $job_codes as $code)
                                                        <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-debit-value"><i class="fa fa-plus-circle"></i> More</a>
                                        </td>
                                    </tr>
                                    @endif
                                    <tr id="debit_total_row">
                                        <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="debit_total_val">{{ '$'.$direct_debit->total_amount }}</td>
                                        <td>
                                            <div id="error-message" style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;"></div>
                                        </td>
                                    </tr>
                                    <input type="hidden" name="total_debit_amount" id="total_debit_amount" value=""/>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row support_document">
                    <div class="form-group">
                        <label for="upload_supporting_document">Supporting Document</label>
                        <input type="file" class="form-control" name="support_document" id="support_document" />
                    </div>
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
                            <textarea rows="2" name="notes" id="notes" class="form-control">{{ $direct_debit->notes }}</textarea>
                        </div>
                        @if ($errors->has('notes'))
                            <span class="text-danger error">{{ $errors->first('notes') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="form-group text-center">
                         <input type="submit" name="submit" class ="btn btn-primary text-uppercase" value="submit" / >
                    </div>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

