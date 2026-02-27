@extends('layouts.admin.master.master', ['layout' => 'invoice_listing'])
@section('title', 'NEO View Invoice')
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
            <h3 class="page-title">View Invoice</h3>
            <div class="d-inline-block align-items-center">
            </div>
        </div>
    </div>
</div>
<section class="content">
    <div id="toastMessage"></div>
    <div class="row">
        <div class="col-xl-12 col-12">
            <div class="row align-items-start">
                <div class="col-12">
                    <div class="box">
                        <div class="box-body d-flex px-0">
                            <div class="box-body wizard-content">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <button type="button" class="btn btn-primary mt-2" id="toggle-invoice-preview">
                                            Show Invoice
                                        </button>
                                        <button type="button" class="btn btn-primary mt-2"
                                            onclick="window.history.back();"> <i
                                                class="fa fa-arrow-left text-white"></i> Back
                                        </button>
                                        <div id="invoice-preview" class="mt-3" style="display: none;">
                                            <label><strong>Preview:</strong></label>
                                            <div id="invoice-preview-content"
                                                style="border: 1px solid #ccc; padding: 10px;">
                                                @if ($invoice->invoice_path)
                                                @php
                                                $extension = pathinfo(
                                                $invoice->invoice_path,
                                                PATHINFO_EXTENSION,
                                                );
                                                @endphp
                                                @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ asset('storage/' . $invoice->invoice_path) }}"
                                                    alt="Invoice Image" class="img-fluid"
                                                    style="max-height: 300px;">
                                                @elseif($extension === 'pdf')
                                                <embed src="{{ asset('storage/' . $invoice->invoice_path) }}"
                                                    type="application/pdf" width="100%" height="400px" />
                                                @else
                                                <p>No preview available for this file type.</p>
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="date_entered">Date Entered <span class="danger">*</span></label>
                                        <input type="text" class="form-select" disabled id="date_entered"
                                            value="{{ old('date_entered', \Carbon\Carbon::parse($invoice->date_entered)->format('d-m-Y')) }}" />
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="entered_by">Entered By <span class="danger">*</span></label>
                                        <input type="text" disabled class="form-control" id="entered_by"
                                            value="{{ $invoice->entered_by }}" />
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-md-2">
                                            <label class="received-via-label">RECEIVED VIA <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-4">
                                            <div id="custom-received-box" class="received-via-box"
                                                style="border: 2px dashed #ccc; padding: 20px; cursor: pointer; min-height: 120px;">
                                                <i class="fas fa-link" style="font-size: 24px; color: green;"></i>
                                                <div>CORRESPONDENCE</div>

                                                <div class="file-preview" disabled id="file-preview"
                                                    style="margin-top: 10px;">
                                                    @if (!empty($invoice->received_via))
                                                    @php $ext = strtolower(pathinfo($invoice->received_via, PATHINFO_EXTENSION)); @endphp
                                                    @if (in_array($ext, [
                                                    'jpg',
                                                    'jpeg',
                                                    'png',
                                                    'webp',
                                                    'gif',
                                                    'bmp',
                                                    'tiff',
                                                    'svg',
                                                    'ai',
                                                    'eps',
                                                    'psd',
                                                    'raw',
                                                    'cr2',
                                                    'nef',
                                                    'orf',
                                                    'arw',
                                                    ]))
                                                    <img src="{{ asset('storage/' . $invoice->received_via) }}"
                                                        alt="Received File" class="img-fluid"
                                                        style="max-width: 100%; height: auto;" />
                                                    @elseif ($ext == 'pdf')
                                                    <embed
                                                        src="{{ asset('storage/' . $invoice->received_via) }}"
                                                        type="application/pdf" width="100%" height="100px" />
                                                    @elseif (in_array($ext, ['doc', 'docx']))
                                                    <iframe
                                                        src="https://docs.google.com/gview?url={{ urlencode(asset('storage/' . $invoice->received_via)) }}&embedded=true"
                                                        style="width:100%; height:100px;"
                                                        frameborder="0"></iframe>
                                                    @else
                                                    <p>File uploaded:
                                                        <strong>{{ $invoice->received_via }}</strong>
                                                    </p>
                                                    @endif
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="file" id="received_via" style="display: none;" />
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="invoice_date">Invoice Date <span class="danger">*</span></label>
                                        <input type="text" disabled id="invoice_date" autocomplete="off"
                                            class="form-select"
                                            value="{{ old('invoice_date', \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y')) }}" />
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="supplier_name">Supplier Name <span class="danger">*</span></label>
                                        <select id="supplier_name" disabled class="form-select">
                                            <option value="">SELECT</option>
                                            @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                {{ $invoice->supplier_name == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->supplier_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="invoice_number">Invoice Number<span class="danger">*</span></label>
                                        <input type="text" class="form-control" disabled id="invoice_number"
                                            value="{{ old('invoice_number', $invoice->invoice_number) }}" />
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="invoice_value">Invoice Value (INC. GST) <span
                                                class="danger">*</span></label>
                                        <input type="text" id="invoice_value" class="form-control" disabled
                                            value="{{ old('invoice_value', $invoice->invoice_value) }}"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}).*$/, '$1').replace(/(\..*)\./g, '$1');" />
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="invoice_ex_gst">Invoice Value (EXC. GST) <span
                                                class="danger">*</span></label>
                                        <input type="text" disabled id="invoice_ex_gst" class="form-control"
                                            value="{{ old('invoice_ex_gst', $invoice->invoice_ex_gst) }}" />
                                    </div>

                                    <div class="{{ $invoice->term == 8 ? 'col-lg-3' : 'col-lg-6' }}">
                                        <label for="term">Terms <span class="danger">*</span></label>
                                        <select id="term" disabled class="form-select">
                                            <option value="">SELECT</option>
                                            @foreach ($terms as $term)
                                            <option value="{{ $term['id'] }}"
                                                {{ $invoice->term == $term['id'] ? 'selected' : '' }}>
                                                {{ $term['value'] }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-3 {{ $invoice->term == 8 ? '' : 'd-none' }} other_term">
                                        <label for="other_term">Other Term</label>
                                        <input type="text" disabled id="other_term" class="form-control"
                                            value="{{ old('other_term', $invoice->other_term) }}" />
                                    </div>
                                    <div class="col-lg-3">
                                        <label for="assigned_to">Assigned To <span class="danger">*</span></label>
                                        <select disabled id="assigned_to" class="form-select">
                                            <option value="">SELECT</option>
                                            @foreach ($project_managers as $manager)
                                            <option value="{{ $manager->id }}"
                                                {{ $invoice->assigned_to == $manager->id ? 'selected' : '' }}>
                                                {{ $manager->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="col-lg-12 mt-4">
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
                                                    </tr>
                                                </thead>
                                                <tbody id="invoice_table_list">
                                                    @if (!empty($invoice_category))
                                                    @foreach ($invoice_category as $index => $row)
                                                    <tr>
                                                        <td>
                                                            <select name="lines[{{ $index + 1 }}][category]" id="category_{{ $index + 1 }}" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select invoice_category required">
                                                                <option value="">SELECT CATEGORY</option>
                                                                @foreach ($categories as $category)
                                                                <option value="{{ $category['id'] }}" {{ $row['type'] == $category['id'] ? 'selected' : '' }}>{{ $category['name'] }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="lines[{{ $index + 1 }}][item]" id="item_{{ $index + 1 }}" class="form-select item required" {{ $row['category_id'] ? '' : 'disabled' }}>
                                                                <option value="">SELECT ITEM</option>
                                                                {{-- Load items via JS on category change --}}
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="lines[{{ $index + 1 }}][value]" id="value_{{ $index + 1 }}" class="form-control required invoice_value" value="{{ $row['price'] }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                        </td>
                                                        <td>
                                                            <select name="lines[{{ $index + 1 }}][code_to]" id="codeto_{{ $index + 1 }}" class="form-select invoice_code required">
                                                                <option value="">Select Code</option>
                                                                @foreach ($code_list as $code)
                                                                <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}" {{ $row['code_id'] == $code['id'] ? 'selected' : '' }}>{{ $code['code'] }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="lines[{{ $index + 1 }}][job_code]" id="jobcode_{{ $index + 1 }}" class="form-select invoice_job required">
                                                                <option value="">Select Cost Code</option>
                                                                @foreach ($job_codes as $code)
                                                                <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}" {{ $row['job_id'] == $code['job_id'] ? 'selected' : '' }}>{{ $code['job_code'] }}</option>
                                                                @endforeach
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="lines[{{ $index + 1 }}][tax_rate]" id="tax_rate_{{ $index + 1 }}" class="form-select tax_rate required">
                                                                <option value="">Select Tax Rate</option>
                                                                <option value="gst_on" {{ $row['type'] == 'gst_on' ? 'selected' : '' }}>GST ON EXPENSES</option>
                                                                <option value="gst_free" {{ $row['type'] == 'gst_free' ? 'selected' : '' }}>GST FREE EXPENSES</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @endif
                                                    <tr id="invoice_total_row">
                                                        <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td>
                                                        <td id="invoice_total_val"><b>$</b><b>{{ array_sum(array_column($invoice_category ?? [], 'price')) }}</b></td>
                                                    </tr>
                                                    <input type="hidden" name="total_invoice_amount" id="total_invoice_amount" value="{{ array_sum(array_column($invoice_category ?? [], 'price')) }}" />
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>


                                    @if (isset($invoice->credit_value) && $invoice->credit_value)
                                    <div class="col-lg-3">
                                        <label for="credit_value">Credit Value</label>
                                        <input type="text" disabled id="credit_value" class="form-control"
                                            value="{{ isset($invoice->credit_value) && $invoice->credit_value ? $invoice->credit_value : '' }}" />
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-check mt-4">
                                            <input class="form-check-input" type="checkbox" value="1"
                                                id="approve_credit_amount" name="approve_credit_amount"
                                                {{ isset($invoice->approve_credit_amount) && $invoice->approve_credit_amount == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="approve_credit_amount">
                                                Approve Credit Amount
                                            </label>
                                        </div>
                                    </div>
                                    @if (isset($invoice) && $invoice->e_signature_credit && file_exists(public_path($invoice->e_signature_credit)))
                                    <div class="col-lg-3" id="e_signature_credit">
                                        <p class="mb-1">Credit E-Signature Preview:</p>
                                        <img id="invoice_img_preview"
                                            src="{{ isset($invoice->e_signature_credit) ? asset('storage/invoice_signatures/' . basename($invoice->e_signature_credit)) : '#' }}"
                                            style="max-width: 200px; max-height: 200px; {{ isset($invoice->e_signature_credit) ? '' : 'display:none;' }}"
                                            class="img-fluid" />
                                    </div>
                                    @endif
                                    @endif
                                    <div class="row mt-4 text-center justify-content-center">
                                        <div class="col-md-3 mb-4">
                                            <div id="docket_preview" class="mt-2">
                                                @if ($invoice->docket_upload)
                                                <label for="">DOCKET FILE</label>
                                                @php
                                                $filePath = storage_path(
                                                'app/public/' . $invoice->docket_upload,
                                                );
                                                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                                                @endphp
                                                @if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ asset('storage/' . $invoice->docket_upload) }}"
                                                    alt="Docket Preview"
                                                    style="max-width: 100%; max-height: 200px;">
                                                @elseif (strtolower($fileExtension) === 'pdf')
                                                <object
                                                    data="{{ asset('storage/' . $invoice->docket_upload) }}"
                                                    type="application/pdf" width="100%" height="200px">
                                                    <p>Sorry, your browser does not support PDFs. <a
                                                            href="{{ asset('storage/' . $invoice->docket_upload) }}">Download
                                                            the PDF</a>.</p>
                                                </object>
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <div id="diary_preview" class="mt-2">
                                                @if ($invoice->diary_upload)
                                                <label for="">DIARY ENTRY FILE</label>
                                                @php
                                                $filePath = storage_path(
                                                'app/public/' . $invoice->diary_upload,
                                                );
                                                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                                                @endphp
                                                @if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ asset('storage/' . $invoice->diary_upload) }}"
                                                    alt="Diary Entry Preview"
                                                    style="max-width: 100%; max-height: 200px;">
                                                @elseif (strtolower($fileExtension) === 'pdf')
                                                <object
                                                    data="{{ asset('storage/' . $invoice->diary_upload) }}"
                                                    type="application/pdf" width="100%" height="200px">
                                                    <p>Sorry, your browser does not support PDFs. <a
                                                            href="{{ asset('storage/' . $invoice->diary_upload) }}">Download
                                                            the PDF</a>.</p>
                                                </object>
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-4">
                                            <div id="purchase_order_preview" class="mt-2">
                                                @if ($invoice->purchase_order_upload)
                                                <label for="">PURCHASE ORDER FILE</label>
                                                @php
                                                $filePath = storage_path(
                                                'app/public/' . $invoice->purchase_order_upload,
                                                );
                                                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                                                @endphp
                                                @if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']))
                                                <img src="{{ asset('storage/' . $invoice->purchase_order_upload) }}"
                                                    alt="Purchase Order Preview"
                                                    style="max-width: 100%; max-height: 200px;">
                                                @elseif (strtolower($fileExtension) === 'pdf')
                                                <object
                                                    data="{{ asset('storage/' . $invoice->purchase_order_upload) }}"
                                                    type="application/pdf" width="100%" height="200px">
                                                    <p>Sorry, your browser does not support PDFs. <a
                                                            href="{{ asset('storage/' . $invoice->purchase_order_upload) }}">Download
                                                            the PDF</a>.</p>
                                                </object>
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <section id="toggle-section">
                                        <div class="row">
                                            @if (isset($invoice->approved_status) && $invoice->approved_status)
                                            <div class="col-lg-6 mb-3">
                                                <div class="form-group">
                                                    <label for="approved_status">Approval Status <span
                                                            class="danger">*</span></label>

                                                    <select name="approved_status" disabled id="approved_status"
                                                        class="form-select required">
                                                        <option value="">SELECT</option>
                                                        <option value="approved"
                                                            {{ isset($invoice) && $invoice->approved_status == 'approved' ? 'selected' : '' }}>
                                                            Approved</option>
                                                        <option value="disputed"
                                                            {{ isset($invoice) && $invoice->approved_status == 'disputed' ? 'selected' : '' }}>
                                                            Disputed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="col-lg-6 mb-3">
                                                @if (!empty($uploadedDocs))
                                                <div class="mt-2">
                                                    <label>Previously Uploaded Files:</label>
                                                    <div id="existing-files" class="d-flex flex-wrap gap-2">
                                                        @foreach ($uploadedDocs as $file)
                                                        @php
                                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                                        $fileUrl = asset('storage/' . $file);
                                                        @endphp
                                                        <div class="text-center">
                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ $fileUrl }}"
                                                                style="height:100px; width:100px; object-fit:cover;"
                                                                class="img-thumbnail" />
                                                            @elseif($ext === 'pdf')
                                                            <embed src="{{ $fileUrl }}"
                                                                type="application/pdf" width="100"
                                                                height="100" />
                                                            @elseif(in_array($ext, ['doc', 'docx']))
                                                            <a href="{{ $fileUrl }}"
                                                                target="_blank">
                                                                <i class="fa fa-file-word text-primary"
                                                                    style="font-size: 40px;"></i>
                                                            </a>
                                                            @else
                                                            <a href="{{ $fileUrl }}"
                                                                target="_blank">Download</a>
                                                            @endif
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @endif
                                                <div id="file-preview-area" class="mt-3"></div>
                                            </div>
                                            @if (isset($invoice->project_number) && $invoice->project_number)
                                            <div class="col-lg-6 mb-3">
                                                <div class="form-group">
                                                    <label for="project_number">Project Number<span
                                                            class="danger">*</span></label>
                                                    <select name="project_number" disabled
                                                        class="form-select required">
                                                        <option value="">SELECT</option>
                                                        @if (isset($projects) && $projects)
                                                        @foreach ($projects as $project)
                                                        <option value="{{ $project['id'] }}"
                                                            {{ isset($invoice->project_number) && $project->id == $invoice->project_number ? 'selected' : '' }}>
                                                            {{ $project['project_number'] }}
                                                        </option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            @endif
                                            @if (isset($invoice) && $invoice && $invoice->invoice_e_signature)
                                            @php
                                            $signatureFile = $invoice->invoice_e_signature;
                                            $ext = strtolower(pathinfo($signatureFile, PATHINFO_EXTENSION));
                                            $fileUrl = asset(
                                            'storage/invoice_signatures/' . basename($signatureFile),
                                            );
                                            @endphp

                                            <div class="col-lg-6 mb-3" id="e_signature_fields"
                                                style="display: block;">
                                                <label for="invoice_e_signature">E-Signature<span
                                                        class="danger">*</span></label>
                                                <p class="mb-1">Preview:</p>
                                                <div id="invoice_preview">
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                    <img src="{{ $fileUrl }}" id="invoice_img"
                                                        style="max-width: 200px; max-height: 100px;"
                                                        class="img-fluid">
                                                    @elseif($ext === 'pdf')
                                                    <embed src="{{ $fileUrl }}" type="application/pdf"
                                                        width="200px" height="100px"
                                                        style="border: 1px solid #ccc;" />
                                                    @else
                                                    <a href="{{ $fileUrl }}"
                                                        class="btn btn-outline-primary"
                                                        target="_blank">Download File</a>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                            @if (isset($invoice) && $invoice->dispute_files)
                                            <div class="col-lg-6 mb-3" id="dispute_fields">
                                                <label for="dispute_files">Disputed Correspondence</label>
                                                <p class="mb-1">Preview:</p>
                                                <div id="dispute_preview">
                                                    @php
                                                    $signatureFile = $invoice->dispute_files;
                                                    $ext = strtolower(
                                                    pathinfo($signatureFile, PATHINFO_EXTENSION),
                                                    );
                                                    $fileDisputeUrl = asset(
                                                    'storage/invoice_signatures/' .
                                                    basename($signatureFile),
                                                    );
                                                    @endphp
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                    <img src="{{ $fileDisputeUrl }}" id="invoice_img"
                                                        style="max-width: 200px; max-height: 100px;"
                                                        class="img-fluid">
                                                    @elseif($ext === 'pdf')
                                                    <embed src="{{ $fileDisputeUrl }}" type="application/pdf"
                                                        width="200px" height="100px"
                                                        style="border: 1px solid #ccc;" />
                                                    @else
                                                    <a href="{{ $fileDisputeUrl }}"
                                                        class="btn btn-outline-primary"
                                                        target="_blank">Download File</a>
                                                    @endif
                                                </div>
                                            </div>
                                            @endif
                                            @if (isset($invoice) && $invoice->comment)
                                            <div class="col-lg-6 mb-3">
                                                <div class="form-group">
                                                    <label for="comment">Comment</label>
                                                    <textarea name="comment" disabled id="comment" class="form-control" rows="4"
                                                        placeholder="Enter your comment">{{ isset($invoice) ? $invoice->comment : '' }}</textarea>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="row" id="dispute_payment_type_update"
                                            style="{{ isset($invoice->approved_status) && $invoice->approved_status === 'disputed' ? '' : 'display:none' }}">
                                            <div class="col-lg-12 mb-3">
                                                <div class="form-group">
                                                    <label for="payment_type">Status<span
                                                            class="text-danger">*</span></label>
                                                    <select name="dispute_payment_type" disabled id="payment_type"
                                                        class="form-select">
                                                        <option value="">SELECT</option>
                                                        <option value="approved_for_part_payment"
                                                            data-invoice-id="{{ isset($invoice->id) && $invoice->id ? $invoice->id : '' }}"
                                                            data-value="{{ isset($invoice->invoice_value) && $invoice->invoice_value ? $invoice->invoice_value : 0 }}"
                                                            {{ isset($invoice) && $invoice->dispute_payment_type == 'approved_for_part_payment' ? 'selected' : '' }}>
                                                            Awaiting Credit</option>
                                                        <option value="approved_for_void"
                                                            {{ isset($invoice) && $invoice->dispute_payment_type == 'approved_for_void' ? 'selected' : '' }}>
                                                            Void</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 mb-3" id="approved_value_group"
                                                style="{{ isset($invoice->approved_status) && ($invoice->approved_status === 'disputed' || $invoice->approved_status === 'approved_for_part_payment') ? '' : 'display:none' }}">
                                                <div class="form-group">
                                                    <label for="approved_value">Approved Amount <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="approved_value" disabled
                                                        value="{{ isset($invoice) ? $invoice->approved_value : '' }}"
                                                        name="approved_value" class="form-control required"
                                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}).*$/, '$1').replace(/(\..*)\./g, '$1');"
                                                        required />
                                                </div>
                                            </div>

                                            <div class="col-lg-6 mb-3" id="due_value_group"
                                                style="{{ isset($invoice->approved_status) && ($invoice->approved_status === 'disputed' || $invoice->approved_status === 'approved_for_part_payment') ? '' : 'display:none' }}">
                                                <div class="form-group">
                                                    <label for="due_value">Due Amount <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" id="due_value" disabled
                                                        value="{{ isset($invoice) ? $invoice->due_value : '' }}"
                                                        name="due_value" readonly class="form-control required"
                                                        required />
                                                </div>
                                            </div>
                                            @if (isset($invoice) && $invoice->approved_e_signature && file_exists(public_path($invoice->approved_e_signature)))
                                            <div class="col-lg-6 mb-3" id="approved_e_signature_group"
                                                style="{{ isset($invoice->approved_status) && ($invoice->approved_status === 'disputed' || $invoice->approved_status === 'approved_for_void') ? '' : 'display:none' }}">
                                                <div class="form-group">
                                                    <label for="approved_e_signature">Approved E-Signature</label>
                                                    <p class="mb-1">Preview:</p>
                                                    <div id="approved_preview">
                                                        <img src="{{ asset('storage/invoice_signatures/' . basename($invoice->approved_e_signature)) }}"
                                                            id="invoice_img"
                                                            style="max-width: 200px; max-height: 200px;"
                                                            class="img-fluid">
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="col-lg-6 mb-3" id="part_payment_note_group">
                                                @if (isset($invoice->new_claim_value) && $invoice->new_claim_value > 0)
                                                <div class="form-group form-check">
                                                    <label class="form-check-label" for="new_caim_value_approved"
                                                        id="new_claim_label">
                                                        {{ isset($invoice) ? $invoice->new_claim_value : '' }}
                                                    </label>
                                                    <input type="checkbox" id="new_caim_value_approved"
                                                        name="new_caim_value_approved" class="form-check-input" />
                                                    <label class="form-check-label" for="new_caim_value_approved">
                                                        Approve New Claim Value
                                                    </label>
                                                    <input type="hidden" name="new_claim_value"
                                                        id="new_claim_value" value="">
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </section>
                                </div>
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let rowIndex = {
                {
                    count($invoice_category ?? []) + 1
                }
            }; // Next index after existing

            // Parse numeric (from create)
            function parseNumeric(val) {
                /* existing code */
            }

            // Build JSON (from create, enhanced for edit)
            function buildMaterialList() {
                var materialList = [];
                $('#invoice_table_list > tr').not('#invoice_total_row').each(function(index) {
                    var $row = $(this);
                    var category = $row.find('[name*="[category]"]').val() || '';
                    var item = $row.find('[name*="[item]"]').val() || '';
                    var value = $row.find('[name*="[value]"]').val() || '';
                    var code_to = $row.find('[name*="[code_to]"]').val() || '';
                    var job_code = $row.find('[name*="[job_code]"]').val() || '';
                    var tax_rate = $row.find('[name*="[tax_rate]"]').val() || '';
                    if (category || item || value || code_to || job_code || tax_rate) {
                        materialList.push({
                            category: String(category),
                            item: String(item),
                            value: parseNumeric(value),
                            code_to: String(code_to),
                            job_code: String(job_code),
                            tax_rate: String(tax_rate)
                        });
                    }
                });
                $('#material_list').val(JSON.stringify(materialList));
                return materialList;
            }

            // Update totals
            $(document).on('input change', '.invoice_value', function() {
                let total = 0;
                $('.invoice_value').each(function() {
                    total += parseNumeric($(this).val());
                });
                $('#invoice_total_val').text(total.toFixed(2));
                $('#total_invoice_amount').val(total.toFixed(2));
                buildMaterialList();
            });

            // Add row (from previous fix)
            $(document).on('click', '[data-mode="add"]', function(e) {
                e.preventDefault();
                // Clone logic (from previous)
                let $newRow = /* clone first row, update indices to rowIndex, reset values */ ;
                $('#invoice_table_list').before($newRow);
                rowIndex++;
                buildMaterialList();
            });

            // Remove row
            $(document).on('click', '.remove-row', function(e) {
                e.preventDefault();
                if ($('#invoice_table_list tr:not(#invoice_total_row)').length > 1) {
                    $(this).closest('tr').remove();
                    $('.invoice_value').trigger('input');
                }
            });

            // Category change: Load items (AJAX)
            $(document).on('change', '.invoice_category', function() {
                let categoryId = $(this).val();
                let rowId = $(this).attr('id').replace('category_', '');
                let $itemSelect = $('#item_' + rowId);
                $itemSelect.prop('disabled', true).empty().append('<option value="">Loading...</option>');
                if (categoryId) {
                    $.get($(this).data('route') + '/' + categoryId, function(data) {
                        $itemSelect.empty().append('<option value="">SELECT ITEM</option>');
                        data.forEach(function(item) {
                            $itemSelect.append(`<option value="${item.id}">${item.name}</option>`);
                        });
                        $itemSelect.prop('disabled', false);
                        // Pre-select if existing row has item
                        let existingItem = /* from data attr or hidden if needed */ ;
                        if (existingItem) $itemSelect.val(existingItem);
                    });
                } else {
                    $itemSelect.prop('disabled', true);
                }
                buildMaterialList();
            });

            // Submit: Validate and build
            $('form').on('submit', function(e) {
                buildMaterialList();
                let list = JSON.parse($('#material_list').val() || '[]');
                if (list.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one material line.');
                    return false;
                }
            });

            // Initial load: Trigger changes for existing rows
            $('.invoice_category').trigger('change');
            $('.invoice_value').trigger('input');
        });
    </script>

</section>
@endsection