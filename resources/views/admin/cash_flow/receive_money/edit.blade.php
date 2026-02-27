@extends('layouts.admin.master.master',['layout'=>'receive_money'])
@section('title', 'NEO - Edit Receive Money')
@section('content')
<!-- Main content -->
<section class="content receive-money">
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
            <i class="fa fa-arrow-left text-white"></i> Back
        </button>
    </div>
        <hr>
    <div class="row">
        <form action="{{ route('admin.receive.money.update',['id'=>$received_money->id]) }}" name="edit-receive" method="post" class="needs-validation" enctype="multipart/form-data">
            @csrf
            <div class="row mt-2">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                        <input type="text" name="transaction_date" 
                            value="{{ old('transaction_date', isset($received_money->transaction_date) ? date('d-m-Y', strtotime($received_money->transaction_date)) : '') }}" 
                            id="transaction_date" class="form-select" />
                    </div>
                    @error('transaction_date')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
                </div>
        
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="from">From<span class="danger">*</span></label>
                        <input type="text" name="from" value="{{ old('from', $received_money->from ?? '') }}" placeholder="TYPE..." id="from" class="form-control" />
                    </div>
                    @error('from')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        
            <div class="row mt-2">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="detail">Details <span class="danger">*</span></label>
                        <textarea rows="4" name="detail" id="detail" class="form-control">{{ old('detail', $received_money->detail ?? '') }}</textarea>
                    </div>
                    @error('detail')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="value">Value (INC. GST) <span class="danger">*</span></label>
                        <input type="text" name="value" 
                            value="{{ old('value', $received_money->value ?? '') }}" 
                            id="value" class="form-control" 
                            onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                    </div>
                    @error('value')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="value_ex_gst">Value (EXC. GST) <span class="danger">*</span></label>
                        <input type="text" name="value_ex_gst" id="value_ex_gst" class="form-control" 
                            value="{{ old('value_ex_gst', $received_money->value_ex_gst ?? '') }}" 
                            onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                    </div>
                    @error('value_ex_gst')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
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
                                @if(isset($received_money->getCategoryData) && $received_money->getCategoryData && count($received_money->getCategoryData) > 0)
                                @foreach ($received_money->getCategoryData as $index => $val)
                                <tr>
                                    <td>
                                        <select name="receive[{{$index}}][category]" id="category_{{$index}}" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select receive_category required">
                                            <option value="">SELECT CATEGORY</option>
                                            @if($categories)
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}"{{ $val['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select name="receive[{{$index}}][item]" id="item_{{$index}}" class="form-select item required" disabled>
                                            <option value="">SELECT ITEM</option>
                                        </select>
                                        <input type="hidden" id="selected_item_{{$index}}" value="{{ $val['category_id'] }}">
                                    </td>
                                    <td>
                                        <input type="text" name="receive[{{$index}}][value]" id="value_{{$index}}"  class="form-control required receive_value" value="{{ $val['price']}}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                    </td>
                                    <td>
                                        <select name="receive[{{$index}}][code_to]" id="codeto_{{$index}}"  class="form-select receive_code required">
                                            <option value="">Select Code</option>
                                            @if ($code_list)
                                                @foreach ( $code_list as $code)
                                                    <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $val['code_name']== $code['code'] ? 'selected' : ''}}>{{ $code['code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select name="receive[{{$index}}][job_code]" id="jobcode_{{$index}}"  class="form-select receive_job required">
                                            <option value="">Select Cost Code</option>
                                            @if ($job_codes)
                                                @foreach ( $job_codes as $code)
                                                    <option data-projectid="{{ $code['project_id'] }}" {{ $val['job_id']== $code['job_id'] ? 'selected' : ''}} value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <select name="receive[{{ $index }}][tax_rate]" class="form-select select2">
                                            <option value="">Select Tax Rate</option>
                                            {{-- @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}" {{ old("receive.$index.tax_rate", $val['tax_rate'] ?? '') == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor --}}
                                            <option data-projectid="1" value="1" {{ old("receive.$index.tax_rate", $val['tax_rate'] ?? '') == 1 ? 'selected' : '' }}>GST Free Expenses</option>
                                            <option data-projectid="2" value="2" {{ old("receive.$index.tax_rate", $val['tax_rate'] ?? '') == 2 ? 'selected' : '' }}>GST Expenses</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        @if($index ==0)
                                            <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-receive-value"><i class="fa fa-plus-circle"></i> More</a>
                                        @else 
                                            <a href="javascript:void(0)" class="btn btn-danger remove-receive-value"><i class="fa fa-trash"></i></a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td>
                                        <select name="receive[0][category]" id="category_0" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select receive_category required">
                                            <option value="">SELECT CATEGORY</option>
                                            @if($categories)
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select name="receive[0][item]" id="item_0" class="form-select item required" disabled>
                                            <option value="">SELECT ITEM</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="receive[0][value]" id="value_0"  class="form-control required receive_value" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                    </td>
                                    <td>
                                        <select name="receive[0][code_to]" id="codeto_0"  class="form-select receive_code required">
                                            <option value="">Select Code</option>
                                            @if ($code_list)
                                                @foreach ( $code_list as $code)
                                                    <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}">{{ $code['code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select name="receive[0][job_code]" id="jobcode_0"  class="form-select receive_job required">
                                            <option value="">Select Cost Code</option>
                                            @if ($job_codes)
                                                @foreach ( $job_codes as $code)
                                                    <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <select name="receive[0][tax_rate]" class="form-select select2">
                                            <option value="">Select Tax Rate</option>
                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-receive-value"><i class="fa fa-plus-circle"></i> More</a>
                                    </td>
                                </tr>
                                @endif
                                <tr id="receive_total_row">
                                    <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="receive_total_val">{{'$'.$received_money->total_amount }}</td>
                                    <td>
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
                        <label for="notes">Notes <span class="danger">*</span></label>
                        <textarea rows="4" name="notes" id="notes" class="form-control">{{ old('notes', $received_money->notes ?? '') }}</textarea>
                    </div>
                    @error('notes')
                        <span class="text-danger error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="row support_document">
                    <div class="form-group">
                        <label for="upload_supporting_document">Supporting Document</label>
                        <input type="file" class="form-control" name="support_document" id="support_document" />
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
        
            <div class="row">
                <div class="form-group text-center">
                    <input type="submit" name="submit" class="btn btn-primary text-uppercase" value="Submit" />
                </div>
            </div>
        </form>
    </div>
    <!-- /.row -->
  </section>
<!-- /.content -->
@endsection
