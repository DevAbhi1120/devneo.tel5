@extends('layouts.field.master.master', ['layout' => 'receipt'])
@section('title', 'NEO Approval Receipt')
@section('content')
    <section class="content receipt">
        <div class="content-header create receipt">
            <div class="d-block">
                <div class="float-start pb-2">
                    <h3 class="page-title">Approval Receipt Upload</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                            class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page"><a
                                        href="{{ route('receipt.user.list') }}"><i class="fa fa-file-text"></i> Receipt
                                        Request Form List </a></li>
                                <li class="breadcrumb-item active" aria-current="page"></i> Approval Receipt Upload</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-12">
                <div class="row align-items-start">
                    <div class="col-12">
                        <div class="box">
                            <div class="box-body d-flex">
                                <div class="col-lg-8 recipt-left">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="date">Date </label>
                                                <p class="info">
                                                    {{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="employee_name">Employee Name</label>
                                                <p class="info">{{ getUserName($receipt->user_id) }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="recept_type">Receipt Type</label>
                                                <p class="info">{{ getReceptType($receipt->recept_type) }}</p>
                                            </div>

                                        </div>
                                        <div class="col-lg-3 @if ($receipt->recept_type == 1) d-block @else d-none @endif"
                                            id="card_detail">
                                            <div class="form-group">
                                                <label for="card_detail">Card Details
                                                    <p class="info">{{ getCardDetail($receipt->card_detail) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-lg-4 card_photo">
                                            <div class="info info-author">
                                                <h4>Card Photo</h4>
                                                @php
                                                    $fileName =
                                                        'receipts/' . $receipt->user_id . '/' . $receipt->card_photo;
                                                    $signature_url = Storage::url($fileName);
                                                @endphp
                                                <div class="signature"><img src="{{ $signature_url }}" alt="Card Photo" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-1" id="job_sheet_list">
                                        <div class="col-8">
                                            <table class="table table-striped">
                                                <thead class="job-list">
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Value</th>
                                                        <th>Job No</th>
                                                        <th>Job Code</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>

                                                            <select class="form-control filled">
                                                                <option value="">SELECT</option>
                                                                <option value="all"
                                                                    @if ($receipt->project_code == 'all') selected @endif>All
                                                                </option>
                                                                @if ($projects)
                                                                    @foreach ($projects as $project)
                                                                        <option value="{{ $project['id'] }}"
                                                                            @if ($receipt->project_code == $project['id']) selected @endif>
                                                                            {{ $project['project_number'] }}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>

                                                        </td>
                                                        <td>
                                                            <input type="text" name="item_value" id="item_value"
                                                                class="form-control filled"
                                                                value="{{ $receipt->project_value }}" />

                                                        </td>
                                                        <td>
                                                            <select class="form-control filled">
                                                                <option value="">SELECT</option>
                                                                <option value="all"
                                                                    @if ($receipt->job_number == 'all') selected @endif>All
                                                                </option>
                                                                <option value="1"
                                                                    @if ($receipt->job_number == 1) selected @endif>Job 1
                                                                </option>
                                                                <option value="2"
                                                                    @if ($receipt->job_number == 2) selected @endif>Job 2
                                                                </option>
                                                                <option value="3"
                                                                    @if ($receipt->job_number == 3) selected @endif>Job 3
                                                                </option>
                                                                <option value="4"
                                                                    @if ($receipt->job_number == 4) selected @endif>Job 4
                                                                </option>
                                                            </select>

                                                        </td>
                                                        <td>
                                                            <select class="form-control filled">
                                                                <option value="">SELECT</option>
                                                                <option value="all"
                                                                    @if ($receipt->job_code == 'all') selected @endif>All
                                                                </option>
                                                                <option value="1"
                                                                    @if ($receipt->job_code == 1) selected @endif>
                                                                    PSV001</option>
                                                                <option value="2"
                                                                    @if ($receipt->job_code == 2) selected @endif>
                                                                    PSV002</option>
                                                                <option value="3"
                                                                    @if ($receipt->job_code == 3) selected @endif>
                                                                    PSV003</option>
                                                                <option value="4"
                                                                    @if ($receipt->job_code == 4) selected @endif>
                                                                    PSV004</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        @if ($receipt->is_plant == 1) checked @endif
                                                                        disabled id="is_plant">
                                                                    <label class="form-check-label"
                                                                        for="is_plant">PLANT</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        @if ($receipt->is_labour == 1) checked @endif
                                                                        disabled id="is_labour">
                                                                    <label class="form-check-label"
                                                                        for="is_labour">LABOUR</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        @if ($receipt->is_fuel == 1) checked @endif
                                                                        disabled id="is_fuel">
                                                                    <label class="form-check-label"
                                                                        for="is_fuel">FUEL</label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-4">
                                            <div class="form-group d-flex float-start">
                                                <div class="checkbox">
                                                    <input type="checkbox" name="is_fuel"
                                                        @if ($receipt->is_fuel == 1) checked @endif disabled
                                                        id="is_fuel">
                                                    <label for="is_fuel"
                                                        @if (!$receipt->is_fuel == 1) class="diabled-checkbox" @endif>Fuel</label>
                                                </div>
                                            </div>
                                            <div class="form-group d-flex ps-3">
                                                <div class="checkbox">
                                                    <input type="checkbox" name="is_assign_to_asset"
                                                        @if ($receipt->is_assign_to_asset == 1) checked @endif disabled
                                                        id="is_assign_to_asset">
                                                    <label for="is_assign_to_asset"
                                                        @if (!$receipt->is_assign_to_asset == 1) class="diabled-checkbox" @endif>Assign
                                                        to asset</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="claimed_value">Claimed Value</label>
                                                <p class="info">{{ $receipt->claimed_value }}</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="value_ex_gst">Value Ex. Gst</label>
                                                <p class="info">{{ $receipt->value_ex_gst }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-1">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="submitted_by">Submitted By</label>
                                                <p class="info">{{ Auth::user()->name }}</p>
                                            </div>

                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="assigned_to">Assigned to</label>
                                                <p class="info">{{ getUserName($receipt->assigned_to) }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($receipt->notes)
                                        <div class="row mb-1">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="notes">Notes</label>
                                                    <p class="info">{!! nl2br(e($receipt->notes)) !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif


                                </div>
                                <div class="col-lg-4 recipt-right">
                                    <form name="action-receipt" id="action-receipt" method="post"
                                        action ="{{ route('receipt.user.ActionSave', [$receipt->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="approval_date">Date <span class="danger">*</span></label>
                                                    <input type="text" name="approval_date" id="approval_date"
                                                        value="{{ $receipt->approval_date }}" class="form-control"
                                                        placeholder="Date" />
                                                </div>
                                                @if ($errors->has('approved_date'))
                                                    <span
                                                        class="text-danger error">{{ $errors->first('approved_date') }}</span>
                                                @endif
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="manager_comment">Comment </label>
                                                    <textarea name="manager_comment" id="manager_comment" class="form-control textarea" rows="10"></textarea>
                                                </div>
                                            </div>
                                            <div class="row user_signature mb-3">
                                                <div class="col-lg-12">
                                                    <label for="user_signature" class="mb-2">Signature</label>
                                                    <div class="form-group">
                                                        @php
                                                            $fileName =
                                                                'receipts/' .
                                                                $receipt->action_by .
                                                                '/' .
                                                                $receipt->signature;
                                                            $signature_url = Storage::url($fileName);
                                                            $extension = strtolower(
                                                                pathinfo($fileName, PATHINFO_EXTENSION),
                                                            );
                                                            $image_extensions = [
                                                                'jpg',
                                                                'jpeg',
                                                                'png',
                                                                'gif',
                                                                'bmp',
                                                                'webp',
                                                            ];
                                                        @endphp

                                                        @if (in_array($extension, $image_extensions))
                                                            <img src="{{ $signature_url }}" alt="Signature"
                                                                style="max-width: 100%; height: auto;" />
                                                        @elseif(in_array($extension, ['pdf', 'doc', 'docx']))
                                                            <a href="{{ $signature_url }}" target="_blank"
                                                                class="btn btn-sm btn-primary">
                                                                View Signature File ({{ strtoupper($extension) }})
                                                            </a>
                                                        @else
                                                            <span class="text-danger">Unsupported file type</span>
                                                        @endif
                                                    </div>

                                                    @if ($errors->has('user_signature'))
                                                        <span
                                                            class="text-danger error">{{ $errors->first('user_signature') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row action-button">
                                                <div class="form-group">
                                                    <div class="d-flex justify-content-center mt-3">
                                                        <input type="submit" class="btn btn-primary" name="submit"
                                                            value="SUBMIT TO PROCESSED">
                                                    </div>
                                                    <!-- <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT TO APPROVAL">
                                           <input type="submit" class="btn btn-secondary" name="save_draft" value="SAVE DRAFT">
                                           <input type="submit" class="btn btn-danger" name="rejected" value="REJECTED"> -->
                                                </div>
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
        <div class="row mt-3 mb-3">
            <div class="col-lg-12">
                <div class="text-center">
                    <a class="btn btn-primary" href="{{ route('receipt.user.list') }}">Back</a>
                </div>
            </div>
        </div>
        </div>
    </section>
@endsection
