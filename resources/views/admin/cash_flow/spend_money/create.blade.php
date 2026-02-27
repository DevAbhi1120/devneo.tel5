@extends('layouts.admin.master.master',['layout'=>'spend_money'])
@section('title', 'NEO - Add Spend Money')
@section('content')
<!-- Main content -->
<style>
    .invalid-feedback {
        font-size: 1rem !important;
        font-weight: 400 !important;
        color: red !important;
        /* Do NOT add display: block here - let Bootstrap handle visibility */
    }
    #error-message {
        /*color: #ff562f;*/
        font-size: 14px;
        margin-top: 10px;
        display: none; /* Starts hidden */
    }
    .invalid-feedbackk{
        display:none;
    }
</style>
<section class="content spend-money">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header d-flex justify-content-between align-items-center">
                    <h4 class="box-title text-uppercase mb-0">Add Spend Money</h4>
                    <a href="{{ route('admin.show.spend.money.list') }}" class="btn btn-primary text-uppercase">
                        <i class="fa fa-arrow-left text-white"></i> Back
                    </a>
                </div>
                <div class="box-body">
                    <form action="{{ route('admin.spend.money.store') }}" name="add-spend" method="post" class="needs-validation" enctype="multipart/form-data" novalidate>
                        @csrf
                        <div class="row mt-2">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                                    <input type="text" name="transaction_date" value="{{ old('transaction_date') }}" id="transaction_date" class="form-control" required>
                                    <div class="invalid-feedbackk">Please provide a transaction date.</div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="supplier">Supplier <span class="danger">*</span></label>
                                    <select name="supplier" id="supplier" class="form-select" required>
                                        <option value="">Select Supplier</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier['id'] }}" {{ old('supplier') == $supplier['id'] ? 'selected' : '' }}>{{ $supplier['supplier_name'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedbackk">Please select a supplier.</div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="payment_date">Payment Date <span class="danger">*</span></label>
                                    <input type="text" name="payment_date" value="{{ old('payment_date') }}" id="payment_date" class="form-control" required>
                                    <div class="invalid-feedbackk">Please provide a payment date.</div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="project_id">Project <span class="danger">*</span></label>
                                    <select name="project_id" id="project_id" class="form-select" required>
                                        <option value="">SELECT</option>
                                        @foreach ($projects as $project)
                                            <option value="{{ $project['id'] }}" {{ old('project_id') == $project['id'] ? 'selected' : '' }}>{{ $project['project_name'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedbackk">Please select a project.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="detail">Details <span class="danger">*</span></label>
                                    <textarea rows="4" name="detail" id="detail" class="form-control" required>{{ old('detail') }}</textarea>
                                    <div class="invalid-feedbackk">Please provide details.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="value">Value (INC. GST) <span class="danger">*</span></label>
                                    <input type="text" name="value" value="{{ old('value') }}" id="value" class="form-control" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46" required>
                                    <div class="invalid-feedbackk">Please provide a value (Inc. GST).</div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="value_ex_gst">Value (EXC. GST)</label>
                                    <input type="text" name="value_ex_gst" value="{{ old('value_ex_gst') }}" id="value_ex_gst" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="spend_money_table_list">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Category <span class="danger">*</span></th>
                                                <th>Item <span class="danger">*</span></th>
                                                <th>Value <span class="danger">*</span></th>
                                                <th>Coded To <span class="danger">*</span></th>
                                                <th>Cost Code <span class="danger">*</span></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="spend_money_table_list">
                                            <tr>
                                                <td>
                                                    <select name="spend[0][category]" id="category_0" data-route="{{ route('admin.spend.item.by.category.id') }}" class="form-select spend_category" required>
                                                        <option value="">SELECT CATEGORY</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category['id'] }}" {{ old('spend.0.category') == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="invalid-feedbackk">Please select a category.</div>
                                                </td>
                                                <td>
                                                    <select name="spend[0][item]" id="item_0" class="form-select item" disabled required>
                                                        <option value="">SELECT ITEM</option>
                                                    </select>
                                                    <div class="invalid-feedbackk">Please select an item.</div>
                                                </td>
                                                <td>
                                                    <input type="text" name="spend[0][value]" id="value_0" class="form-control spend_value" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode == 46" required>
                                                    <div class="invalid-feedbackk">Please provide a value.</div>
                                                </td>
                                                <td>
                                                    <select name="spend[0][code_to]" id="codeto_0" class="form-select spend_code" required>
                                                        <option value="">Select Code</option>
                                                        @foreach ($code_list as $code)
                                                            <option value="{{ $code['id'] }}" {{ old('spend.0.code_to') == $code['id'] ? 'selected' : '' }}>{{ $code['code'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="invalid-feedbackk">Please select a code.</div>
                                                </td>
                                                <td>
                                                    <select name="spend[0][job_code]" id="jobcode_0" class="form-select spend_job" required>
                                                        <option value="">Select Cost Code</option>
                                                        @foreach ($job_codes as $code)
                                                            <option value="{{ $code['job_id'] }}" {{ old('spend.0.job_code') == $code['job_id'] ? 'selected' : '' }}>{{ $code['job_code'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="invalid-feedbackk">Please select a cost code.</div>
                                                </td>
                                                <td class="text-center">
                                                    <a href="javascript:void(0)" class="btn btn-primary add-more-spend-value"><i class="fa fa-plus-circle"></i> More</a>
                                                </td>
                                            </tr>
                                            <tr id="spend_total_row">
                                                <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td>
                                                <td id="spend_total_val"></td>
                                                <td colspan="3">
                                                    <div id="error-message" style="display:none;"></div>
                                                </td>
                                            </tr>
                                            <input type="hidden" name="total_spend_amount" id="total_spend_amount" value="">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="support_document">Supporting Document</label>
                                    <input type="file" name="support_document" id="support_document" class="form-control">
                                    <div class="invalid-feedbackk">Please select a document.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea rows="4" name="notes" id="notes" class="form-control">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        

                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary text-uppercase">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection