@extends('layouts.account_admin.master.master', ['layout' => 'invoice'])
@section('title', 'NEO Upload New Invoice')
@section('content')
    <style>
        .received-via-box {
            border: 2px solid #666;
            padding: 20px;
            text-align: center;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s ease;
            width: 220px;
            position: relative;
        }

        .received-via-box:hover {
            border-color: #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.3);
        }

        .file-preview {
            font-size: 13px;
            color: #444;
            margin-top: 10px;
            word-wrap: break-word;
        }

        .remove-file {
            color: red;
            cursor: pointer;
            margin-left: 8px;
        }

        .remove-file:hover {
            text-decoration: underline;
        }

        .preview-image {
            margin-top: 10px;
            max-height: 100px;
        }

        iframe.preview-pdf {
            width: 100%;
            height: 150px;
            margin-top: 10px;
            border: none;
        }

        .preview-box iframe,
        .preview-box img {
            max-width: 100%;
            height: 200px;
            border: 1px solid #ccc;
            margin-top: 10px;
        }
    </style>
    <div class="content-header create invoice">
        <div class="d-block">
            <div class="float-start pb-2">
                <h3 class="page-title">Upload New Invoice</h3>
                <div class="d-inline-block align-items-center">
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div id="toastMessage"></div>
        <div class="row" style="width: 100%;">
            <div class="col-xl-12 col-12">
                <div class="row align-items-start">
                    <div class="col-12">
                        <div class="box">
                            <div class="box-body d-flex px-0">
                                <div class="box-body wizard-content">
                                    <!-- <form method="POST" class="upload-invoice tab-wizard vertical wizard-circle" action="{{ route('manager.invoice.store.upload') }}" enctype="multipart/form-data"> -->
                                    <form method="post" class="upload-invoice tab-wizard vertical wizard-circle"
                                        action="{{ route('account.admin.invoice.store.upload') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="upload_invoice">Upload Invoice <span
                                                            class="danger">*</span></label>
                                                    <input type="file" name="upload_invoice" id="upload_invoice"
                                                        class="form-control dropify" />
                                                    @error('upload_invoice')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <label id="upload_invoice-error" class="text-danger"
                                                    for="upload_invoice"></label>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="invoice-preview" class="mt-3" style="display: none;">
                                                    <label><strong>Preview:</strong></label>
                                                    <div id="invoice-preview-content"
                                                        style="border: 1px solid #ccc; padding: 10px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-4 col-md-4 col-sm-12 ol-12">
                                                <div class="invoice-title mb-3">
                                                    <p class="text-uppercase">Version History</p>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="date_entered">Date Entered <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" class="form-select" name="date_entered"
                                                                id="date_entered" value="" placeholder="SELECT" />
                                                        </div>
                                                    </div>
                                                    {{-- <button onclick="loadFiles()">Load Files</button>
								<select id="file-list" class="form-select mt-2">
									<option value="">Select a file</option>
								</select> --}}
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="entered_by">Entered By <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" class="form-control" readonly
                                                                name="entered_by" id="entered_by"
                                                                value="{{ empty($invoice->entered_by) ? Auth::user()->name : $invoice->entered_by }}"
                                                                placeholder="TYPE.." />
                                                        </div>
                                                    </div>
        <!--                                            {{-- <div class="row align-items-center">-->
								<!--	<div class="col-md-2">-->
								<!--		<label for="received_via" class="received-via-label">RECEIVED VIA <span class="text-danger">*</span></label>-->
								<!--	</div>-->
								<!--	<div class="col-md-4">-->
								<!--		<div class="received-via-box" id="custom-received-box">-->
								<!--			<i class="fas fa-link" style="font-size: 24px; color: green;"></i>-->
								<!--			<div>CORRESPONDENCE</div>-->
								<!--			<div class="file-preview" id="file-preview" style="display: none;"></div>-->
								<!--		</div>-->
								<!--		<input type="file" name="received_via" id="received_via" style="display: none;" accept="application/pdf,image/jpeg,image/png" />-->
								<!--	</div>-->
								<!--</div> --}}-->
								
								<!--below one is the main one-->
								
                                                    <!--<div class="row align-items-center">-->
                                                    <!--    <div class="col-md-2">-->
                                                    <!--        <label class="received-via-label">RECEIVED VIA <span-->
                                                    <!--                class="text-danger">*</span></label>-->
                                                    <!--    </div>-->
                                                    <!--    <div class="col-md-4">-->
                                                    <!--        <div class="received-via-box" id="custom-received-box"-->
                                                    <!--            style="border: 2px dashed #ccc; padding: 20px; cursor: pointer;">-->
                                                    <!--            <i class="fas fa-link"-->
                                                    <!--                style="font-size: 24px; color: green;"></i>-->
                                                    <!--            <div>CORRESPONDENCE</div>-->
                                                    <!--            <div class="file-preview" id="file-preview"-->
                                                    <!--                style="display: none; margin-top: 10px;"></div>-->
                                                    <!--        </div>-->
                                                    <!--        <input type="file" name="received_via" id="received_via"-->
                                                    <!--            style="display: none;" />-->
                                                    <!--    </div>-->
                                                    <!--</div>-->
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="invoice_date">Invoice Date <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" class="form-select"
                                                                value="{{ old('invoice_date') }}" name="invoice_date"
                                                                id="invoice_date" autocomplete="off" placeholder="SELECT" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="supplier_name">Supplier Name <span
                                                                    class="danger">*</span></label>
                                                            <select name="supplier_name" id="supplier_name"
                                                                class="form-select" required>
                                                                <option value="">SELECT</option>
                                                                @if (isset($suppliers) && $suppliers)
                                                                    @foreach ($suppliers as $supplier)
                                                                        <option value="{{ $supplier['id'] }}"
                                                                            {{ old('supplier_name') == $supplier['id'] ? 'selected' : '' }}>
                                                                            {{ isset($supplier['supplier_name']) ? $supplier['supplier_name'] : '' }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="invoice_number">Invoice Number<span
                                                                    class="danger">*</span></label>
                                                            <input type="text" class="form-control"
                                                                name="invoice_number" id="invoice_number"
                                                                value="{{ old('invoice_number') }}"
                                                                placeholder="TYPE.." required />
                                                            @error('invoice_number')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="invoice_value">Invoice Value Inc. Gst <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" name="invoice_value" required id="invoice_value"
                                                                class="form-control invoice_inc_gst"
                                                                value="{{ old('invoice_value') }}" placeholder="TYPE.."
                                                                inputmode="decimal"
                                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}).*$/, '$1').replace(/(\..*)\./g, '$1');" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="invoice_ex_gst">Invoice Value Exc. Gst <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" required readonly
                                                                class="form-control invoice_exc_gst" name="invoice_ex_gst"
                                                                id="invoice_ex_gst" value="{{ old('invoice_ex_gst') }}"
                                                                placeholder="TYPE.." />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="terms">Terms <span
                                                                    class="danger">*</span></label>
                                                            <select name="term" id="term" class="form-select " required>
                                                                <option value="">SELECT</option>
                                                                @if (isset($terms) && count($terms) > 0)
                                                                    @foreach ($terms as $term)
                                                                        <option value="{{ $term['id'] }}"
                                                                            {{ old('term') == $term['id'] ? 'selected' : '' }}>
                                                                            {{ $term['value'] }}
                                                                        </option>
                                                                    @endforeach
                                                                @else
                                                                    <option disabled>No terms available</option>
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 d-none other_term">
                                                        <div class="form-group">
                                                            <label for="other_term">Other Term <span
                                                                    class="danger">*</span></label>
                                                            <input type="text" name="other_term"
                                                                value="{{ old('other_term') }}" id="other_term"
                                                                class="form-control" placeholder="Other Term" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="assigned_to">Assigned To <span
                                                                    class="danger">*</span></label>
                                                            <select name="assigned_to" id="assigned_to"
                                                                class="form-select " required>
                                                                <option value="">SELECT</option>
                                                                @if (isset($project_managers) && count($project_managers) > 0)
                                                                    @foreach ($project_managers as $manager)
                                                                        <option value="{{ $manager['id'] }}"
                                                                            {{ old('assigned_to') == $manager['id'] ? 'selected' : '' }}>
                                                                            {{ $manager['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                @else
                                                                    <option disabled>No project managers available</option>
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                   


                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="notes">Notes</label>
                                                            <textarea name="notes" id="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
                                                        </div>
                                                    </div>



                                                    <input type="hidden" name="material_list" id="material_list" />

                                                    <div class="col-lg-12">
                                                        <div class="invoice_table_list">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Category</th>
                                                                        <th>Item</th>
                                                                        <th>Value</th>
                                                                        <th>Coded To</th>
                                                                        <th>Cost Code</th>
                                                                        <th>Tax Rate</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="invoice_table_list">
                                                                    <tr>
                                                                        <td>
                                                                            <select name="lines[0][category]"
                                                                                id="category_0"
                                                                                data-route="{{ route('admin.direct.item.by.category.id') }}"
                                                                                class="form-select invoice_category required">
                                                                                <option value="">SELECT CATEGORY
                                                                                </option>
                                                                                @if (isset($categories) && $categories)
                                                                                    @foreach ($categories as $category)
                                                                                        <option
                                                                                            value="{{ $category['id'] }}"
                                                                                            {{ old('lines.0.category') == $category['id'] ? 'selected' : '' }}>
                                                                                            {{ $category['name'] }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <select name="lines[0][item]" id="item_0"
                                                                                class="form-select item required" disabled>
                                                                                <option value="">SELECT ITEM</option>
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <input type="text" name="lines[0][value]"
                                                                                value="{{ old('lines.0.value') }}"
                                                                                id="value_0"
                                                                                class="form-control required invoice_value"
                                                                                value=""
                                                                                onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                                        </td>
                                                                        <td>
                                                                            <select name="lines[0][code_to]"
                                                                                id="codeto_0"
                                                                                class="form-select invoice_code required">
                                                                                <option value="">Select Code</option>
                                                                                @if (isset($code_list) && $code_list)
                                                                                    @foreach ($code_list as $code)
                                                                                        <option
                                                                                            data-type="{{ $code['type'] }}"
                                                                                            value="{{ $code['id'] }}"
                                                                                            {{ old('lines.0.code_to') == $code['id'] ? 'selected' : '' }}>
                                                                                            {{ $code['code'] }}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <select name="lines[0][job_code]"
                                                                                id="jobcode_0"
                                                                                class="form-select invoice_job required">
                                                                                <option value="">Select Cost Code
                                                                                </option>
                                                                                @if (isset($job_codes) && $job_codes)
                                                                                    @foreach ($job_codes as $code)
                                                                                        <option
                                                                                            data-projectid="{{ $code['project_id'] }}"
                                                                                            value="{{ $code['job_id'] }}"
                                                                                            {{ old('lines.0.job_code') == $code['job_id'] ? 'selected' : '' }}>
                                                                                            {{ $code['job_code'] }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                        </td>
                                                                        <td>
                                                                            <select name="lines[0][tax_rate]"
                                                                                id="tax_rate_0"
                                                                                class="form-select tax_rate required">
                                                                                <option value="">Select Tax Rate
                                                                                </option>
                                                                                <option value="gst_on"
                                                                                    {{ old('lines.0.tax_rate') == 'gst_on' ? 'selected' : '' }}>
                                                                                    GST ON EXPENSES</option>
                                                                                <option value="gst_free"
                                                                                    {{ old('lines.0.tax_rate') == 'gst_free' ? 'selected' : '' }}>
                                                                                    GST FREE EXPENSES</option>
                                                                            </select>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <a href="javascript:void(0)" data-mode="add"
                                                                                class="btn btn-primary add-more-invoice-value"><i
                                                                                    class="fa fa-plus-circle"></i></a>
                                                                        </td>
                                                                    </tr>
                                                                    <tr id="invoice_total_row">
                                                                        <td colspan="2"
                                                                            class="text-center text-uppercase fw-bold">
                                                                            Total Value</td>
                                                                        <td id="invoice_total_val"></td>
                                                                        {{-- <td>
                                                                            <div id="error-message"
                                                                                style="display:none; color: #ff562f; font-size: 14px; margin-top: 10px;">
                                                                            </div>
                                                                        </td>
                                                                        <td></td> --}}
                                                                    </tr>
                                                                    <input type="hidden" name="total_invoice_amount"
                                                                        id="total_invoice_amount" value="" />
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-4 text-center justify-content-center">
                                                        <div class="col-md-3 mb-4">
                                                            <input type="file" id="docket_upload" name="docket_upload"
                                                                class="d-none" accept="application/pdf,image/*" />
                                                            <button type="button" class="btn btn-success"
                                                                style="background-color: #7BAA3C;"
                                                                onclick="$('#docket_upload').click();">
                                                                <i class="fas fa-plus-circle me-1"></i> ADD DOCKET
                                                            </button>
                                                            <div id="docket_preview" class="mt-2"></div>
                                                        </div>
                                                        <div class="col-md-3 mb-4">
                                                            <input type="file" id="diary_upload" name="diary_upload"
                                                                class="d-none" accept="application/pdf,image/*" />
                                                            <button type="button" class="btn btn-success"
                                                                style="background-color: #7BAA3C;"
                                                                onclick="$('#diary_upload').click();">
                                                                <i class="fas fa-plus-circle me-1"></i> ADD DIARY ENTRY
                                                            </button>
                                                            <div id="diary_preview" class="mt-2"></div>
                                                        </div>
                                                        <div class="col-md-3 mb-4">
                                                            <input type="file" id="purchase_order_upload"
                                                                name="purchase_order_upload" class="d-none"
                                                                accept="application/pdf,image/*" />
                                                            <button type="button" class="btn btn-success"
                                                                style="background-color: #7BAA3C;"
                                                                onclick="$('#purchase_order_upload').click();">
                                                                <i class="fas fa-plus-circle me-1"></i> ADD PURCHASE ORDER
                                                            </button>
                                                            <div id="purchase_order_preview" class="mt-2"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col text-center">
                                                <input type="submit" name="submit" value="SUBMIT FOR APPROVAL"
                                                    class="btn btn-success px-4" style="background-color: #7BAA3C;" />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            function parseNumeric(val) {
                if (!val) return 0;
                val = String(val).replace(/,/g, '').replace(/[^0-9.\-]/g, '');
                var f = parseFloat(val);
                return isNaN(f) ? 0 : f;
            }

            function buildMaterialList() {
                var rows = $('#invoice_table_list > tr').not('#invoice_total_row');
                var materialList = [];
                rows.each(function() {
                    var $row = $(this);
                    if ($row.find('select, input').length === 0) return;
                    var category = $row.find('[name*="[category]"]').val() || '';
                    var item = $row.find('[name*="[item]"]').val() || '';
                    var value = $row.find('[name*="[value]"]').val() || '';
                    var code_to = $row.find('[name*="[code_to]"]').val() || '';
                    var job_code = $row.find('[name*="[job_code]"]').val() || '';
                    var tax_rate = $row.find('[name*="[tax_rate]"]').val() ||
                        '';
                    if (!category && !item && !value && !code_to && !job_code && !tax_rate) {
                        return;
                    }
                    materialList.push({
                        category: category,
                        item: item,
                        value: parseNumeric(value),
                        code_to: code_to,
                        job_code: job_code,
                        tax_rate: tax_rate
                    });

                });

                $('#material_list').val(JSON.stringify(materialList));
                return materialList;
            }
            $(document).on('input change', '#invoice_table_list select, #invoice_table_list input', function() {
                buildMaterialList();
            });
            $('.upload-invoice').on('submit', function(e) {
                var list = buildMaterialList();
                if (!list || list.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one material line.');
                    return false;
                }
                return true;
            });
        });
    </script>


@endsection
