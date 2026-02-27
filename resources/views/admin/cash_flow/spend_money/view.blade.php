@extends('layouts.admin.master.master',['layout'=>'spend_money'])
@section('title', 'NEO - View Spend Money')
@section('content')
<!-- Main content -->
<section class="content direct-debit">
  <div class="row">
    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-12">
      <div class="box">
        <!-- <div class="box-header">
          <h4 class="box-title text-uppercase">View Spend Money</h4>
        </div> -->
        <div class="box-header d-flex justify-content-between align-items-center">
            <h4 class="box-title text-uppercase mb-0">View Spend Money</h4>
            <a href="{{route('admin.show.spend.money.list')}}" class="btn btn-primary text-uppercase"> <i class="fa fa-arrow-left text-white"></i> Back</a>
        </div>
        <div class="box-body">
            <div class="row mt-2">
                <div class="col-lg-3">
                    <div class="form-group">
                        <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                        <input type="text" disabled value="{{\Carbon\Carbon::parse($spend_money->transaction_date)->format('d/m/Y') }}" placeholder="dd-mm-yyyy" id="transaction_date" class="form-select" />
                    </div>
                    @if ($errors->has('transaction_date'))
                        <span class="text-danger error">{{ $errors->first('transaction_date') }}</span>
                    @endif
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label for="supplier">Supplier <span class="danger">*</span></label>
                        <select disabled id="supplier" class="form-select">
                            <option value="">Select Supplier</option>
                            @if ($suppliers)
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier['id'] }}" @if($spend_money->supplier == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    @if ($errors->has('supplier'))
                        <span class="text-danger error">{{ $errors->first('supplier') }}</span>
                    @endif
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                        <label for="payment_date">Payment Date <span class="danger">*</span></label>
                        <input type="text" disabled placeholder="dd-mm-yyyy" id="payment_date" value="{{\Carbon\Carbon::parse($spend_money->payment_date)->format('d/m/Y') }}" class="form-select" />
                    </div>
                    @if ($errors->has('payment_date'))
                        <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                    @endif
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                    <label for="card_detail">Project <span class="danger">*</span></label>
                    <select class="form-select" disabled id="project_id">
                        <option value="">SELECT</option>
                        @if($projects)
                            @foreach ($projects as $project)
                                <option value="{{ $project['id'] }}" {{ $spend_money->project_id == $project['id'] ? 'selected' : '' }}>{{ $project['project_name'] }}</option>
                            @endforeach
                        @endif
                    </select>
                    @if ($errors->has('project_id'))
                        <span class="text-danger error">{{ $errors->first('project_id') }}</span>
                    @endif
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="detail">Detail <span class="danger">*</span></label>
                        <textarea rows="4" readonly id="detail" class="form-control">{{ $spend_money->detail }}</textarea>
                    </div>
                    @if ($errors->has('detail'))
                        <span class="text-danger error">{{ $errors->first('detail') }}</span>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="value">Value(INC. GST) <span class="danger">*</span></label>
                        <input type="text" readonly id="value" class="form-control" value="{{ $spend_money->value }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                    </div>
                    @if ($errors->has('value'))
                        <span class="text-danger error">{{ $errors->first('value') }}</span>
                    @endif
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                        <input type="text" readonly id="value_ex_gst" class="form-control" value="{{ $spend_money->value_ex_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                    </div>
                    @if ($errors->has('value_ex_gst'))
                        <span class="text-danger error">{{ $errors->first('value_ex_gst') }}</span>
                    @endif
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="spend_money_table_list">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Category Item</th>
                                    <th>Value</th>
                                    <th>Coded To</th>
                                    <th>Job Code</th>
                                </tr>
                            </thead>
                            <tbody id="spend_money_table_list">
                                @if(isset($spend_money->category_data) && $spend_money->category_data && count($spend_money->category_data)>0)
                                @foreach ($spend_money->category_data as $index => $val)
                                <tr>
                                    <td>
                                        <select disabled id="category_{{$index}}" data-route="{{ route('admin.spend.item.by.category.id') }}" class="form-select spend_category required">
                                            <option value="">SELECT CATEGORY</option>
                                            @if($categories)
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}" {{ $val['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select disabled id="item_{{$index}}" class="form-select item required" disabled>
                                            <option value="">SELECT ITEM</option>
                                        </select>
                                        <input type="hidden" id="selected_item_{{$index}}" value="{{ $val['category_id'] }}">
                                    </td>
                                    <td>
                                        <input type="text" readonly id="value_{{$index}}"  class="form-control required spend_value" value="{{ $val['value']}}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                    </td>
                                    <td>
                                        <select disabled id="codeto_{{$index}}"  class="form-select spend_code required">
                                            <option value="">Select Code</option>
                                            @if ($code_list)
                                                @foreach ( $code_list as $code)
                                                    <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $val['code_name']== $code['code'] ? 'selected' : ''}}>{{ $code['code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td>
                                        <select disabled id="jobcode_{{$index}}"  class="form-select spend_job required">
                                            <option value="">Select Job</option>
                                            @if ($job_codes)
                                                @foreach ( $job_codes as $code)
                                                    <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}" {{ $val['job_id']== $code['job_id'] ? 'selected' : ''}}>{{ $code['job_code'] }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                                <tr id="spend_total_row">
                                    <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td>
                                    <td id="spend_total_val">{{ '$'.$spend_money->total_amount }}</td>
                                    <td>
                                        <div id="error-message" style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;"></div>
                                    </td>
                                </tr>
                                <input type="hidden" name="total_spend_amount" id="total_spend_amount" value="{{ $spend_money->total_amount }}"/>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row support_document">
                <div class="form-group">
                    <label for="upload_supporting_document">Supporting Document</label>
                </div>
                    @if ($spend_money->documents->isNotEmpty())
                    @php
                        $signature_url = '';
                    @endphp
                    @if(isset($spend_money->documents[0]['file_path']))
                        @php
                            $fileName = 'cashflow/spend_money/'.$spend_money->documents[0]['file_path'];
                            $signature_url = Storage::url($fileName);
                        @endphp
                    @endif
                    <div class="signature"> 
                        <i class="fa fa-pdf"></i>
                        <a href="{{ $signature_url }}" class="btn btn-sm btn-primary" target="_blank">{{$spend_money->documents[0]['name']}}</a>
                    </div>
                @endif
            </div>
            <!-- <div class="row">
                <div class="form-group text-center">
                    <a href="{{route('admin.show.spend.money.list')}}" class="btn btn-primary text-uppercase"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                </div>
            </div> -->
        </div>
      </div>
    </div>
</div>
</section>
<!-- /.content -->
@endsection
