@extends('layouts.construction_manager.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - Edit Direct Debit')
@section('content')
<!-- Main content -->
<section class="content direct-debit">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title text-uppercase">Edit Direct Debit</h4>
        </div>
        <div class="box-body">

            <form action="{{ route('construction.manager.direct.debit.update',[$direct_debit->id]) }}" name="edit-debit" method="post" class="needs-validation" enctype="multipart/form-data">
                @csrf
                <div class="row mt-2">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="supplier">Supplier <span class="danger">*</span></label>
                            <select name="supplier" id="supplier" class="form-select">
                                <option value="">Select Supplier</option>
                                @if ($suppliers)
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier['id'] }}" @if($direct_debit->supplier == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>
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
                            <label for="payment_date">Payment Date <span class="danger">*</span></label>
                            <input type="text" name="payment_date" id="payment_date" value="{{ $direct_debit->payment_date }}" class="form-select" />
                        </div>
                        @if ($errors->has('payment_date'))
                            <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="detail">Detail <span class="danger">*</span></label>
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
                            <label for="end_date">End Date <span class="danger">*</span></label>
                            <input type="text" name="end_date" id="end_date" class="form-select" value="{{ $direct_debit->end_date }}" />
                        </div>
                        @if ($errors->has('end_date'))
                            <span class="text-danger error">{{ $errors->first('end_date') }}</span>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="value">Value <span class="danger">*</span></label>
                            <input type="text" name="value" id="value" class="form-control" value="{{ $direct_debit->value }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                        </div>
                        @if ($errors->has('value'))
                            <span class="text-danger error">{{ $errors->first('value') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="value_ex_gst">value ex. gst <span class="danger">*</span></label>
                            <input type="text" name="value_ex_gst" id="value_ex_gst" class="form-control" value="{{ $direct_debit->value_ex_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                        <th>Job Code</th>
                                    </tr>
                                </thead>
                                <tbody id="direct_debit_table_list">
                                    <tr>
                                        <td>
                                            <select name="debit[0][category]" id="category_0" data-route="{{ route('construction.manager.direct.item.by.category.id') }}" class="form-select debit_category required">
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
                                                <option value="">Select Job</option>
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
                                    <tr id="debit_total_row">
                                        <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td><td id="debit_total_val"></td>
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
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection
