@extends('layouts.admin.master.master', ['layout' => 'spend_money'])
@section('title', 'NEO - Edit Spend Money')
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
                    <div class="box-header">
                        <h4 class="box-title text-uppercase">Edit Spend Money</h4>
                    </div>
                    <div class="box-body">

                        <form action="{{ route('admin.spend.money.update', [$spend_money->id]) }}" name="edit-spend"
                            method="post" class="needs-validation" enctype="multipart/form-data">
                            @csrf
                            <div class="row mt-2">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="transaction_date">Transaction Date <span class="danger">*</span></label>
                                        <input type="text" name="transaction_date"
                                            value="{{ \Carbon\Carbon::parse($spend_money->transaction_date)->format('d/m/Y') }}"
                                            placeholder="dd-mm-yyyy" id="transaction_date" class="form-select" />
                                    </div>
                                    @if ($errors->has('transaction_date'))
                                        <span class="text-danger error">{{ $errors->first('transaction_date') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="supplier">Supplier <span class="danger">*</span></label>
                                        <select name="supplier" id="supplier" class="form-select">
                                            <option value="">Select Supplier</option>
                                            @if ($suppliers)
                                                @foreach ($suppliers as $supplier)
                                                    <option value="{{ $supplier['id'] }}"
                                                        @if ($spend_money->supplier == $supplier['id']) selected @endif>
                                                        {{ $supplier['supplier_name'] }}</option>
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
                                        <input type="text" name="payment_date" placeholder="dd-mm-yyyy" id="payment_date"
                                            value="{{ \Carbon\Carbon::parse($spend_money->payment_date)->format('d/m/Y') }}"
                                            class="form-select" />
                                    </div>
                                    @if ($errors->has('payment_date'))
                                        <span class="text-danger error">{{ $errors->first('payment_date') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="card_detail">Project <span class="danger">*</span></label>
                                        <select class="form-select" name="project_id" id="project_id">
                                            <option value="">SELECT</option>
                                            @if ($projects)
                                                @foreach ($projects as $project)
                                                    <option value="{{ $project['id'] }}"
                                                        {{ $spend_money->project_id == $project['id'] ? 'selected' : '' }}>
                                                        {{ $project['project_name'] }}</option>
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
                                            <textarea rows="4" name="detail" id="detail" class="form-control">{{ $spend_money->detail }}</textarea>
                                        </div>
                                        @if ($errors->has('detail'))
                                            <span class="text-danger error">{{ $errors->first('detail') }}</span>
                                        @endif
                                    </div>
                                </div>
                                {{-- <div class="row mt-2">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="recurring">Recurring <span class="danger">*</span></label>
                            <select name="recurring_type" id="recurring_type" class="form-select">
                                <option value="">Select Recurring</option>
                                @if ($suppliers)
                                    @foreach ($recurring_type as $type)
                                        <option value="{{ $type['id'] }}" @if ($type['id'] == $spend_money->recurring_type) selected @endif>{{ $type['name'] }}</option>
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
                            <input type="text" name="end_date" id="end_date" placeholder="dd-mm-yyyy" class="form-select" value="{{\Carbon\Carbon::parse($spend_money->end_date)->format('d/m/Y') }}" />
                        </div>
                        @if ($errors->has('end_date'))
                            <span class="text-danger error">{{ $errors->first('end_date') }}</span>
                        @endif
                    </div>
                </div> --}}

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="value">Value(INC. GST) <span class="danger">*</span></label>
                                            <input type="text" name="value" id="value" class="form-control"
                                                value="{{ $spend_money->value }}"
                                                onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                        </div>
                                        @if ($errors->has('value'))
                                            <span class="text-danger error">{{ $errors->first('value') }}</span>
                                        @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="value_ex_gst">value (EXC. GST) <span class="danger">*</span></label>
                                            <input type="text" name="value_ex_gst" id="value_ex_gst" class="form-control"
                                                value="{{ $spend_money->value_ex_gst }}"
                                                onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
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
                                                    @if (isset($spend_money->category_data) && $spend_money->category_data && count($spend_money->category_data) > 0)
                                                        @foreach ($spend_money->category_data as $index => $val)
                                                            <tr>
                                                                <td>
                                                                    <select name="spend[{{ $index }}][category]"
                                                                        id="category_{{ $index }}"
                                                                        data-route="{{ route('admin.spend.item.by.category.id') }}"
                                                                        class="form-select spend_category required">
                                                                        <option value="">SELECT CATEGORY</option>
                                                                        @if ($categories)
                                                                            @foreach ($categories as $category)
                                                                                <option value="{{ $category['id'] }}"
                                                                                    {{ $val['type'] == $category['id'] ? 'selected' : '' }}>
                                                                                    {{ $category['name'] }}</option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="spend[{{ $index }}][item]"
                                                                        id="item_{{ $index }}"
                                                                        class="form-select item required" disabled>
                                                                        <option value="">SELECT ITEM</option>

                                                                    </select>
                                                                    <input type="hidden"
                                                                        id="selected_item_{{ $index }}"
                                                                        value="{{ $val['category_id'] }}">
                                                                </td>
                                                                <td>
                                                                    <input type="text"
                                                                        name="spend[{{ $index }}][value]"
                                                                        id="value_{{ $index }}"
                                                                        class="form-control required spend_value"
                                                                        value="{{ $val['value'] }}"
                                                                        onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                                </td>
                                                                <td>
                                                                    <select name="spend[{{ $index }}][code_to]"
                                                                        id="codeto_{{ $index }}"
                                                                        class="form-select spend_code required">
                                                                        <option value="">Select Code</option>
                                                                        @if ($code_list)
                                                                            @foreach ($code_list as $code)
                                                                                <option data-type="{{ $code['type'] }}"
                                                                                    value="{{ $code['id'] }}"
                                                                                    {{ $val['code_name'] == $code['code'] ? 'selected' : '' }}>
                                                                                    {{ $code['code'] }}</option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="spend[{{ $index }}][job_code]"
                                                                        id="jobcode_{{ $index }}"
                                                                        class="form-select spend_job required">
                                                                        <option value="">Select Job</option>
                                                                        @if ($job_codes)
                                                                            @foreach ($job_codes as $code)
                                                                                <option
                                                                                    data-projectid="{{ $code['project_id'] }}"
                                                                                    value="{{ $code['job_id'] }}"
                                                                                    {{ $val['job_id'] == $code['job_id'] ? 'selected' : '' }}>
                                                                                    {{ $code['job_code'] }}</option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td class="text-center">
                                                                    @if ($loop->iteration > 1)
                                                                        <a href="javascript:void(0)"
                                                                            class="btn btn-danger remove-spend-value"><i
                                                                                class="fa fa-trash"></i></a>
                                                                    @else
                                                                        <a href="javascript:void(0)" data-mode="add"
                                                                            class="btn btn-primary add-more-spend-value"><i
                                                                                class="fa fa-plus-circle"></i> More</a>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td>
                                                                <select name="spend[0][category]" id="category_0"
                                                                    data-route="{{ route('admin.spend.item.by.category.id') }}"
                                                                    class="form-select spend_category required">
                                                                    <option value="">SELECT CATEGORY</option>
                                                                    @if ($categories)
                                                                        @foreach ($categories as $category)
                                                                            <option value="{{ $category['id'] }}">
                                                                                {{ $category['name'] }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="spend[0][item]" id="item_0"
                                                                    class="form-select item required" disabled>
                                                                    <option value="">SELECT ITEM</option>

                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="spend[0][value]"
                                                                    id="value_0"
                                                                    class="form-control required spend_value"
                                                                    value=""
                                                                    onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                            </td>
                                                            <td>
                                                                <select name="spend[0][code_to]" id="codeto_0"
                                                                    class="form-select spend_code required">
                                                                    <option value="">Select Code</option>
                                                                    @if ($code_list)
                                                                        @foreach ($code_list as $code)
                                                                            <option data-type="{{ $code['type'] }}"
                                                                                value="{{ $code['id'] }}">
                                                                                {{ $code['code'] }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="spend[0][job_code]" id="jobcode_0"
                                                                    class="form-select spend_job required">
                                                                    <option value="">Select Cost Code</option>
                                                                    @if ($job_codes)
                                                                        @foreach ($job_codes as $code)
                                                                            <option
                                                                                data-projectid="{{ $code['project_id'] }}"
                                                                                value="{{ $code['job_id'] }}">
                                                                                {{ $code['job_code'] }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </td>
                                                            <td class="text-center">
                                                                <a href="javascript:void(0)" data-mode="add"
                                                                    class="btn btn-primary add-more-spend-value"><i
                                                                        class="fa fa-plus-circle"></i> More</a>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    <tr id="spend_total_row">
                                                        <td colspan="2" class="text-center text-uppercase fw-bold">
                                                            Total Value</td>
                                                        <td id="spend_total_val">{{ '$' . $spend_money->total_amount }}
                                                        </td>
                                                        <td>
                                                            <div id="error-message"
                                                                style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <input type="hidden" name="total_spend_amount"
                                                        id="total_spend_amount"
                                                        value="{{ $spend_money->total_amount }}" />
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row support_document">
                                    <div class="form-group">
                                        <label for="upload_supporting_document">Supporting Document</label>
                                        <input type="file" class="form-control" name="support_document"
                                            id="support_document" />
                                    </div>
                                    @if ($spend_money->documents->isNotEmpty())
                                        @php
                                            $signature_url = '';
                                        @endphp
                                        @if (isset($spend_money->documents[0]['file_path']))
                                            @php
                                                $fileName =
                                                    'cashflow/spend_money/' . $spend_money->documents[0]['file_path'];
                                                $signature_url = Storage::url($fileName);
                                            @endphp
                                        @endif
                                        <div class="signature">
                                            <i class="fa fa-pdf"></i>
                                            <a href="{{ $signature_url }}" class="btn btn-sm btn-primary"
                                                target="_blank">{{ $spend_money->documents[0]['name'] }}</a>
                                        </div>
                                    @endif

                                    <div id="spend_notes_row"
                                        style="display: flex; justify-content: space-between; align-items: flex-start; 
    padding: 10px 15px; margin: 10px 0; 
    border: 1px solid #ddd; border-radius: 6px; 
    background-color: #f9f9f9; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">

                                        <div
                                            style="text-transform: uppercase; font-weight: bold; color: #333; flex: 0 0 75px;">
                                            Notes:
                                        </div>

                                        <textarea id="spend_notes_val"
                                            style="font-size: 15px; color: #444; text-align: left; flex: 1; 
        background: #fff; padding: 8px 10px; border: 1px solid #ccc; 
        border-radius: 4px; min-height: 35px; word-break: break-word; resize: vertical; 
        outline: none;"
                                            onfocus="this.style.borderColor='#007BFF';" onblur="this.style.borderColor='#ccc';" placeholder="Enter notes...">{{ $spend_money->notes ?? '' }}</textarea>
                                    </div>


                                </div>
                                {{-- <div class="row support_document"
                                    style="border: 1px solid #ddd; padding: 15px; border-radius: 6px; background-color: #fafafa; width: 100%; max-width: 100%; margin: 10px auto;">

                                    <div id="spend_notes_row"
                                        style="display: flex; flex-direction: column; margin-bottom: 10px;">

                                        <label for="notes_{{ $index }}"
                                            style="font-weight: bold; text-transform: uppercase; color: #333; margin-bottom: 6px;">
                                            Notes
                                        </label>

                                        <input type="text" name="spend[{{ $index }}][notes]"
                                            id="notes_{{ $index }}" class="form-control spend_notes"
                                            value="{{ old('spend.' . $index . '.notes', $val['notes'] ?? '') }}"
                                            placeholder="Enter notes here"
                                            style="width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; color: #333; background-color: #fff;" />
                                    </div>
                                </div> --}}



                                <div class="row">
                                    <div class="form-group text-center">
                                        <a href="{{ route('admin.show.spend.money.list') }}"
                                            class="btn btn-primary text-uppercase"> <i
                                                class="fa fa-arrow-left text-white"></i> Back</a>
                                        <input type="submit" name="submit" class ="btn btn-primary text-uppercase"
                                            value="submit">
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
