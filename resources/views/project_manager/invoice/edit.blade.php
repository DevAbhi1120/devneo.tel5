@extends('layouts.project_manager.master.master', ['layout' => 'invoice'])
@section('title', 'NEO Update Invoice')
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

    .box-body.d-flex.px-0 {
        flex-direction: column;
    }
</style>
<div class="content-header create invoice">
    <div class="d-block">
        <div class="float-start pb-2">
            <h3 class="page-title">Update Invoice</h3>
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
                                <form method="POST" class="update-upload-invoice tab-wizard vertical wizard-circle"
                                    action="{{ route('project.manager.invoice.update', $invoice->id) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <button type="button" class="btn btn-primary mt-2"
                                                id="toggle-invoice-preview">
                                                Show Invoice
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
                                                    <embed
                                                        src="{{ asset('storage/' . $invoice->invoice_path) }}"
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
                                                <div class="received-via-box"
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
                                                            type="application/pdf" width="100%"
                                                            height="100px" />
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
                                            <label for="supplier_name">Supplier Name <span
                                                    class="danger">*</span></label>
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
                                            <label for="invoice_number">Invoice Number<span
                                                    class="danger">*</span></label>
                                            <input type="text" class="form-control" disabled id="invoice_number"
                                                value="{{ old('invoice_number', $invoice->invoice_number) }}" />
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="invoice_value">Invoice Value Inc. GST <span
                                                    class="danger">*</span></label>
                                            <input type="text" id="invoice_value" class="form-control" disabled
                                                value="{{ old('invoice_value', $invoice->invoice_value) }}"
                                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}).*$/, '$1').replace(/(\..*)\./g, '$1');" />
                                        </div>

                                        <div class="col-lg-6">
                                            <label for="invoice_ex_gst">Invoice Value Ex. GST <span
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
                                            <input type="text" disabled id="other_term" disabled
                                                class="form-control"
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
                                        <div class="col-lg-3" id="e_signature_credit_wrapper">
                                            <label for="e_signature_credit">Credit E-Signature<span
                                                    class="danger">*</span></label>
                                            <input type="file" name="e_signature_credit"
                                                accept=".png,.jpg,.jpeg,.pdf" id="e_signature_credit"
                                                class="form-control dropify" />
                                            <p class="mb-1">Preview:</p>
                                            @php
                                            $signature = $invoice->e_signature_credit ?? null;
                                            $ext = $signature
                                            ? pathinfo($signature, PATHINFO_EXTENSION)
                                            : null;
                                            $fileUrl = $signature
                                            ? asset(
                                            'storage/invoice_signatures/' . basename($signature),
                                            )
                                            : null;
                                            @endphp

                                            @if ($signature && $ext)
                                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                            <img id="invoice_img_preview" src="{{ $fileUrl }}"
                                                style="max-width: 200px; max-height: 100px;"
                                                class="img-fluid" />
                                            @elseif(strtolower($ext) === 'pdf')
                                            <embed id="invoice_pdf_preview" src="{{ $fileUrl }}"
                                                type="application/pdf" width="200" height="100"
                                                style="border: 1px solid #ccc;" />
                                            @else
                                            <a href="{{ $fileUrl }}" target="_blank">Download
                                                File</a>
                                            @endif
                                            @else
                                            <img id="invoice_img_preview" src="#"
                                                style="display: none; max-width: 100px; max-height: 100px;"
                                                class="img-fluid" />
                                            @endif
                                        </div>
                                        @endif
                                        <div class="row mt-4 text-center justify-content-center">
                                            <div class="col-md-3 mb-4">
                                                <input type="file" id="docket_upload" name="docket_upload"
                                                    class="d-none" accept="application/pdf,image/*" />
                                                <button type="button" disabled class="btn btn-success"
                                                    style="background-color: #7BAA3C;"
                                                    onclick="$('#docket_upload').click();">
                                                    <i class="fas fa-plus-circle me-1"></i> ADD DOCKET
                                                </button>
                                                <div id="docket_preview" class="mt-2">
                                                    @if ($invoice->docket_upload)
                                                    @php
                                                    $filePath = storage_path(
                                                    'app/public/' . $invoice->docket_upload,
                                                    );
                                                    $fileExtension = pathinfo(
                                                    $filePath,
                                                    PATHINFO_EXTENSION,
                                                    );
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
                                                <input type="file" id="diary_upload" name="diary_upload"
                                                    class="d-none" accept="application/pdf,image/*" />
                                                <button type="button" disabled class="btn btn-success"
                                                    style="background-color: #7BAA3C;"
                                                    onclick="$('#diary_upload').click();">
                                                    <i class="fas fa-plus-circle me-1"></i> ADD DIARY ENTRY </button>
                                                <div id="diary_preview" class="mt-2">
                                                    @if ($invoice->diary_upload)
                                                    @php
                                                    $filePath = storage_path(
                                                    'app/public/' . $invoice->diary_upload,
                                                    );
                                                    $fileExtension = pathinfo(
                                                    $filePath,
                                                    PATHINFO_EXTENSION,
                                                    );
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
                                                <input type="file" id="purchase_order_upload"
                                                    name="purchase_order_upload" class="d-none"
                                                    accept="application/pdf,image/*" />
                                                <button type="button" disabled class="btn btn-success"
                                                    style="background-color: #7BAA3C;"
                                                    onclick="$('#purchase_order_upload').click();">
                                                    <i class="fas fa-plus-circle me-1"></i> ADD PURCHASE ORDER
                                                </button>
                                                <div id="purchase_order_preview" class="mt-2">
                                                    @if ($invoice->purchase_order_upload)
                                                    @php
                                                    $filePath = storage_path(
                                                    'app/public/' . $invoice->purchase_order_upload,
                                                    );
                                                    $fileExtension = pathinfo(
                                                    $filePath,
                                                    PATHINFO_EXTENSION,
                                                    );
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
                                        @if (
                                        (isset($invoice) && $invoice->status != 0) ||
                                        ($invoice->dispute_payment_type == 'approved_for_part_payment' && $invoice->status == 0))
                                        <div class="mb-3 text-end">
                                            <button type="button" id="toggleSectionBtn" class="btn btn-primary">
                                                Show Details
                                            </button>
                                        </div>
                                        @endif
                                        <section id="toggle-section"
                                            style="{{ (isset($invoice) && $invoice->status != 0) || ($invoice->dispute_payment_type == 'approved_for_part_payment' && $invoice->status == 0) ? 'display: none;' : '' }}">
                                            <div class="row">
                                                <div class="col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="approved_status">Approval Status <span
                                                                class="danger">*</span></label>
                                                        <select name="approved_status"
                                                            {{ (isset($invoice->credit_value) && $invoice->credit_value) || $invoice->approved_status === 'approved' ? 'disabled' : '' }}
                                                            id="approved_status" class="form-select required">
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
                                                <div class="col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="upload_relevant_documents">Upload Relevant
                                                            Documents</label>
                                                        <input type="file" name="upload_relevant_documents[]"
                                                            id="upload_relevant_documents"
                                                            {{ (isset($invoice->credit_value) && $invoice->credit_value) || $invoice->approved_status === 'approved' ? 'disabled' : '' }}
                                                            class="form-control" multiple />
                                                    </div>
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
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="project_number">Project Number<span
                                                                class="danger">*</span></label>
                                                        <select name="project_number"
                                                            {{ (isset($invoice->credit_value) && $invoice->credit_value) || $invoice->approved_status === 'approved' ? 'disabled' : '' }}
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
                                                @if (isset($invoice->invoice_e_signature) && $invoice->invoice_e_signature)
                                                <div class="col-lg-6 mb-3" id="e_signature_fields"
                                                    style="display: block;">
                                                    <label for="invoice_e_signature">E-Signature<span
                                                            class="danger">*</span></label>
                                                    <input type="file" id="invoice_e_signature"
                                                        class="form-control" name="invoice_e_signature"
                                                        {{ (isset($invoice->credit_value) && $invoice->credit_value) || $invoice->approved_status === 'approved' ? 'disabled' : '' }}
                                                        accept=".png,.jpg,.jpeg,.pdf" />
                                                    <small class="text-muted">Drag & drop or click to upload
                                                        related documents</small>
                                                    <p class="mb-1">Preview:</p>
                                                    <div id="invoice_preview">
                                                        @php
                                                        $signature = $invoice->invoice_e_signature ?? null;
                                                        $ext = $signature
                                                        ? strtolower(
                                                        pathinfo($signature, PATHINFO_EXTENSION),
                                                        )
                                                        : null;
                                                        $fileUrl = $signature
                                                        ? asset(
                                                        'storage/invoice_signatures/' .
                                                        basename($signature),
                                                        )
                                                        : null;
                                                        @endphp

                                                        @if ($signature && $fileUrl)
                                                        @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                        <img src="{{ $fileUrl }}" id="invoice_img"
                                                            style="max-width: 200px; max-height: 100px;"
                                                            class="img-fluid">
                                                        @elseif($ext === 'pdf')
                                                        <embed src="{{ $fileUrl }}"
                                                            type="application/pdf" width="200"
                                                            height="100"
                                                            style="border: 1px solid #ccc;" />
                                                        @else
                                                        <a href="{{ $fileUrl }}"
                                                            target="_blank">Download File</a>
                                                        @endif
                                                        @endif
                                                    </div>
                                                </div>
                                                @endif
                                                <div class="col-lg-6 mb-3" id="dispute_fields"
                                                    style="display: none;">
                                                    <label for="dispute_files">Disputed Correspondence</label>
                                                    <input type="file" name="dispute_files"
                                                        {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }}
                                                        id="dispute_files" class="form-control"
                                                        accept=".png,.jpg,.jpeg,.gif,.bmp,.pdf,.doc,.docx" />
                                                    <small class="text-muted">Drag & drop or click to upload related
                                                        documents</small>
                                                    @error('dispute_files')
                                                    <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                    <p class="mb-1">Preview:</p>
                                                    <div id="dispute_preview">
                                                        @php
                                                        $disputeFile = $invoice->dispute_files ?? null;
                                                        $ext = $disputeFile
                                                        ? strtolower(
                                                        pathinfo($disputeFile, PATHINFO_EXTENSION),
                                                        )
                                                        : null;
                                                        $fileUrl = $disputeFile
                                                        ? asset(
                                                        'storage/invoice_signatures/' .
                                                        basename($disputeFile),
                                                        )
                                                        : null;
                                                        @endphp

                                                        @if ($disputeFile && $fileUrl)
                                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                        <img src="{{ $fileUrl }}" id="invoice_img"
                                                            style="max-width: 200px; max-height: 100px;"
                                                            class="img-fluid">
                                                        @elseif($ext === 'pdf')
                                                        <embed src="{{ $fileUrl }}"
                                                            type="application/pdf" width="200px"
                                                            height="100px" style="border: 1px solid #ccc;" />
                                                        @else
                                                        <a href="{{ $fileUrl }}" target="_blank"
                                                            class="btn btn-outline-primary">Download File</a>
                                                        @endif
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="comment">Comment</label>
                                                        <textarea name="comment"
                                                            {{ (isset($invoice->credit_value) && $invoice->credit_value) || $invoice->approved_status === 'approved' ? 'disabled' : '' }}
                                                            id="comment" class="form-control" rows="4" placeholder="Enter your comment">{{ isset($invoice) ? $invoice->comment : '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-lg-6">
                                                <label for="work_purchase_no">Work Purchase No.<span
                                                        class="danger">*</span></label>
                                                <input type="text" id="work_purchase_no"
                                                    autocomplete="off" disabled class="form-select"
                                                    value="{{ old('work_purchase_no', $invoice->work_purchase_no) }}" />
                                            </div>
                                            <div class="col-lg-6">
                                                <label for="notes">Notes</label>
                                                <input type="text" id="notes" autocomplete="off"
                                                    disabled class="form-select"
                                                    value="{{ old('notes', $invoice->notes) }}" />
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
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="invoice_table_list">
                                                            {{-- Initial empty row for adding new --}}
                                                            <tr>
                                                                <td>
                                                                    <select name="lines[0][category]" id="category_0" data-route="{{ route('admin.direct.item.by.category.id') }}" class="form-select invoice_category required">
                                                                        <option value="">SELECT CATEGORY</option>
                                                                        @foreach ($categories as $category)
                                                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="lines[0][item]" id="item_0" class="form-select item required" disabled>
                                                                        <option value="">SELECT ITEM</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="lines[0][value]" id="value_0" class="form-control required invoice_value" value="" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
                                                                </td>
                                                                <td>
                                                                    <select name="lines[0][code_to]" id="codeto_0" class="form-select invoice_code required">
                                                                        <option value="">Select Code</option>
                                                                        @foreach ($code_list as $code)
                                                                        <option data-type="{{ $code['type'] }}" value="{{ $code['id'] }}">{{ $code['code'] }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="lines[0][job_code]" id="jobcode_0" class="form-select invoice_job required">
                                                                        <option value="">Select Cost Code</option>
                                                                        @foreach ($job_codes as $code)
                                                                        <option data-projectid="{{ $code['project_id'] }}" value="{{ $code['job_id'] }}">{{ $code['job_code'] }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="lines[0][tax_rate]" id="tax_rate_0" class="form-select tax_rate required">
                                                                        <option value="">Select Tax Rate</option>
                                                                        <option value="gst_on">GST ON EXPENSES</option>
                                                                        <option value="gst_free">GST FREE EXPENSES</option>
                                                                    </select>
                                                                </td>
                                                                <td class="text-center">
                                                                    <a href="javascript:void(0)" data-mode="add" class="btn btn-primary add-more-invoice-value"><i class="fa fa-plus-circle"></i></a>
                                                                </td>
                                                            </tr>
                                                            {{-- Populate existing rows from $invoice_category --}}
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
                                                                <td class="text-center">
                                                                    <a href="javascript:void(0)" data-mode="remove" class="btn btn-danger remove-row"><i class="fa fa-minus-circle"></i></a>
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                            @endif
                                                            <tr id="invoice_total_row">
                                                                <td colspan="2" class="text-center text-uppercase fw-bold">Total Value</td>
                                                                <td id="invoice_total_val">{{ array_sum(array_column($invoice_category ?? [], 'price')) }}</td>
                                                            </tr>
                                                            <input type="hidden" name="total_invoice_amount" id="total_invoice_amount" value="{{ array_sum(array_column($invoice_category ?? [], 'price')) }}" />
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <input type="hidden" name="material_list" id="material_list" />


                                            {{-- Manager Signature (upload + preview) --}}
                                            <div class="col-lg-6 mb-3">
                                                <label for="manager_signature">Manager Signature</label>
                                                <input type="file" id="manager_signature" class="form-control"
                                                    name="manager_signature" accept=".png,.jpg,.jpeg,.pdf"
                                                    {{ (isset($invoice->credit_value) && $invoice->credit_value) || (isset($invoice->approved_status) && $invoice->approved_status === 'approved') ? 'disabled' : '' }} />
                                                <small class="text-muted d-block mb-2">Drag & drop or click to upload
                                                    (png/jpg/pdf)</small>

                                                <div class="card p-2" id="manager_signature_wrapper"
                                                    style="max-width:320px;">
                                                    <div class="card-body p-2">
                                                        <strong class="d-block mb-1">Preview</strong>
                                                        <div id="manager_signature_preview">
                                                            @php
                                                            $mgr = $invoice->manager_signature ?? null;
                                                            $mgrExt = $mgr
                                                            ? strtolower(pathinfo($mgr, PATHINFO_EXTENSION))
                                                            : null;
                                                            $mgrUrl = $mgr
                                                            ? asset('storage/' . ltrim($mgr, '/'))
                                                            : null;
                                                            @endphp

                                                            @if ($mgr && $mgrUrl)
                                                            @if (in_array($mgrExt, ['jpg', 'jpeg', 'png', 'gif', 'bmp']))
                                                            <img src="{{ $mgrUrl }}"
                                                                alt="Manager signature"
                                                                style="max-width:100%; height:auto; max-height:140px;" />
                                                            @elseif($mgrExt === 'pdf')
                                                            <embed src="{{ $mgrUrl }}"
                                                                type="application/pdf" width="100%"
                                                                height="160"
                                                                style="border:1px solid #e2e8f0;" />
                                                            @else
                                                            <a href="{{ $mgrUrl }}" target="_blank"
                                                                class="btn btn-outline-primary btn-sm">Download</a>
                                                            @endif
                                                            @else
                                                            <p class="text-muted mb-0">No manager signature
                                                                uploaded</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Client-side preview script (put once on page, after the form) --}}
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const input = document.getElementById('manager_signature');
                                                    const preview = document.getElementById('manager_signature_preview');

                                                    if (!input || !preview) return;

                                                    input.addEventListener('change', function(e) {
                                                        const file = e.target.files && e.target.files[0];
                                                        if (!file) return;

                                                        const ext = (file.name.split('.').pop() || '').toLowerCase();
                                                        const url = URL.createObjectURL(file);

                                                        // clear preview
                                                        preview.innerHTML = '';

                                                        if (['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(ext)) {
                                                            const img = document.createElement('img');
                                                            img.src = url;
                                                            img.style.maxWidth = '100%';
                                                            img.style.maxHeight = '140px';
                                                            img.style.height = 'auto';
                                                            preview.appendChild(img);
                                                        } else if (ext === 'pdf') {
                                                            const embed = document.createElement('embed');
                                                            embed.src = url;
                                                            embed.type = 'application/pdf';
                                                            embed.width = '100%';
                                                            embed.height = '160';
                                                            embed.style.border = '1px solid #e2e8f0';
                                                            preview.appendChild(embed);
                                                        } else {
                                                            const a = document.createElement('a');
                                                            a.href = url;
                                                            a.download = file.name;
                                                            a.textContent = 'Download';
                                                            preview.appendChild(a);
                                                        }

                                                        // release object URL when page unloads or when new file selected
                                                        input.addEventListener('change', function() {
                                                            try {
                                                                URL.revokeObjectURL(url);
                                                            } catch (err) {
                                                                /* ignore */
                                                            }
                                                        }, {
                                                            once: true
                                                        });
                                                    });
                                                });
                                            </script>



                                            <div class="row" id="dispute_payment_type_update">
                                                <div class="col-lg-12 mb-3">
                                                    <div class="form-group">
                                                        <label for="payment_type">Status<span
                                                                class="text-danger">*</span></label>
                                                        <select name="dispute_payment_type"
                                                            {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }}
                                                            id="payment_type" class="form-select">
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
                                                    style="display: none;">
                                                    <div class="form-group">
                                                        <label for="approved_value">Approved Amount <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="approved_value"
                                                            {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }}
                                                            value="{{ isset($invoice) ? $invoice->approved_value : '' }}"
                                                            name="approved_value" class="form-control required"
                                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}).*$/, '$1').replace(/(\..*)\./g, '$1');"
                                                            required />
                                                    </div>
                                                </div>

                                                <div class="col-lg-6 mb-3" id="due_value_group"
                                                    style="display: none;">
                                                    <div class="form-group">
                                                        <label for="due_value">Due Amount <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" id="due_value"
                                                            {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }}
                                                            value="{{ isset($invoice) ? $invoice->due_value : '' }}"
                                                            name="due_value" readonly class="form-control required"
                                                            required />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 mb-3" id="approved_e_signature_group"
                                                    style="display: none;">
                                                    <div class="form-group">
                                                        <label for="approved_e_signature">Approved E-Signature<span
                                                                class="text-danger">*</span></label>
                                                        <input type="file" id="approved_e_signature"
                                                            name="approved_e_signature"
                                                            {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }}
                                                            class="form-control" accept=".png,.jpg,.jpeg,.pdf" />
                                                        <p class="mb-1">Preview:</p>
                                                        <div id="approved_preview">
                                                            @php
                                                            $approvedFile =
                                                            $invoice->approved_e_signature ?? null;
                                                            $ext = $approvedFile
                                                            ? strtolower(
                                                            pathinfo($approvedFile, PATHINFO_EXTENSION),
                                                            )
                                                            : null;
                                                            $fileUrl = $approvedFile
                                                            ? asset(
                                                            'storage/invoice_signatures/' .
                                                            basename($approvedFile),
                                                            )
                                                            : null;
                                                            @endphp

                                                            @if ($approvedFile && $fileUrl)
                                                            @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ $fileUrl }}" id="invoice_img"
                                                                style="max-width: 200px; max-height: 100px;"
                                                                class="img-fluid">
                                                            @elseif($ext === 'pdf')
                                                            <embed src="{{ $fileUrl }}"
                                                                type="application/pdf" width="200px"
                                                                height="100px"
                                                                style="border: 1px solid #ccc;" />
                                                            @else
                                                            <a href="{{ $fileUrl }}"
                                                                class="btn btn-outline-primary"
                                                                target="_blank">Download File</a>
                                                            @endif
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 mb-3" id="part_payment_note_group"
                                                    style="display: none;">
                                                    @if (isset($invoice->new_claim_value) && $invoice->new_claim_value > 0)
                                                    <div class="form-group form-check">
                                                        <label class="form-check-label"
                                                            for="new_caim_value_approved" id="new_claim_label">
                                                            {{ isset($invoice) ? $invoice->new_claim_value : '' }}
                                                        </label>
                                                        <input type="checkbox" id="new_caim_value_approved"
                                                            name="new_caim_value_approved"
                                                            class="form-check-input"
                                                            {{ isset($invoice->credit_value) && $invoice->credit_value ? 'disabled' : '' }} />
                                                        <label class="form-check-label"
                                                            for="new_caim_value_approved">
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
                                    <hr>
                                    <div class="row mt-4 text-center">
                                        <div class="col">
                                            @if (isset($invoice->credit_value) && $invoice->credit_value)
                                            <input type="submit" id="submitBtn" name="submit"
                                                value="APPROVED FOR PAYMENT" class="btn btn-success px-4" />
                                            @else
                                            <input type="submit" id="submitBtn" name="submit"
                                                value="UPDATE INVOICE" class="btn btn-success px-4" />
                                            @endif
                                        </div>
                                    </div>
                                </form>
                                </script>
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
        let rowIndex = {
            {
                count($invoice_category ?? []) + 1
            }
        };


        function parseNumeric(val) {

        }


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


        $(document).on('input change', '.invoice_value', function() {
            let total = 0;
            $('.invoice_value').each(function() {
                total += parseNumeric($(this).val());
            });
            $('#invoice_total_val').text(total.toFixed(2));
            $('#total_invoice_amount').val(total.toFixed(2));
            buildMaterialList();
        });


        $(document).on('click', '[data-mode="add"]', function(e) {
            e.preventDefault();

            let $newRow =
                $('#invoice_table_list').before($newRow);
            rowIndex++;
            buildMaterialList();
        });


        $(document).on('click', '.remove-row', function(e) {
            e.preventDefault();
            if ($('#invoice_table_list tr:not(#invoice_total_row)').length > 1) {
                $(this).closest('tr').remove();
                $('.invoice_value').trigger('input');
            }
        });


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

                    let existingItem
                    if (existingItem) $itemSelect.val(existingItem);
                });
            } else {
                $itemSelect.prop('disabled', true);
            }
            buildMaterialList();
        });


        $('form').on('submit', function(e) {
            buildMaterialList();
            let list = JSON.parse($('#material_list').val() || '[]');
            if (list.length === 0) {
                e.preventDefault();
                alert('Please add at least one material line.');
                return false;
            }
        });


        $('.invoice_category').trigger('change');
        $('.invoice_value').trigger('input');
    });
</script>

<script>
    const hasCreditValue =
        "{{ isset($invoice->credit_value) && $invoice->credit_value ? $invoice->credit_value : '' }}";
    const hasApproveCreditAmount =
        "{{ isset($invoice->approve_credit_amount) && $invoice->approve_credit_amount ? '1' : '0' }}";
</script>
@endsection