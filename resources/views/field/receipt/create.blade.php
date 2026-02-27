@extends('layouts.field.master.master', ['layout' => 'receipt'])
@section('title', 'NEO Add Receipt')
@section('content')
<style>
    .form-check-label {
        font-size: 12px;
        margin-left: 4px;
    }

    thead th {
        font-size: 14px;
        padding: 10px 8px;
    }

    .dropify-wrapper .dropify-message {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
        height: 100%;
        text-align: center;
    }

    .dropify-wrapper .dropify-message span.file-icon {
        font-size: 40px;
        color: #5cb85c;
        line-height: 1;
        margin-bottom: 10px;
    }

    .dropify-wrapper .dropify-message p {
        font-size: 14px;
        line-height: 1.4;
        color: #666;
        margin: 0;
        word-break: break-word;
        margin-right: 0px !important;
    }

    .dropify-wrapper {
        min-height: 160px;
    }
</style>
<section class="content receipt">
    <div class="content-header create receipt">
        <div class="d-block">
            <div class="float-start pb-2">
                <h3 class="page-title">Create Receipt Upload</h3>
                <div class="d-inline-block align-items-center">
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i
                                        class="mdi mdi-home-outline"></i></a></li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ route('dashboard') }}"><i
                                        class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a
                                    href="{{ route('receipt.user.list') }}"><i class="fa fa-file-text"></i> Receipt
                                    Request Form List </a></li>
                            <li class="breadcrumb-item active" aria-current="page"></i>New Receipt Upload</li>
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
                        <form name="receipt_create" id="receipt_create" method="post"
                            action="{{ route('receipt.user.save') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="box-body d-flex px-0">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="date">Date of Receipt <span
                                                        class="danger">*</span></label>
                                                <input type="text" name="receipt_date"
                                                    value="{{ old('receipt_date') }}" id="receipt_date"
                                                    class="form-control" required placeholder="Date of Receipt" />
                                            </div>
                                            @if ($errors->has('receipt_date'))
                                            <span
                                                class="text-danger error">{{ $errors->first('receipt_date') }}</span>
                                            @endif
                                        </div>
                                        {{-- <div class="col-lg-3">
                                 <div class="form-group">
                                    <label for="employee_name">Submitted By <span class="danger">*</span></label>
                                    <select name="employee_name" id="employee_name" class="form-select select2" required>
                                       <option value="">SELECT</option>
                                        @if ($field_users)
                                          @foreach ($field_users as $user)
                                             <option value="{{ $user->id }}" {{ old("employee_name") == $user['id'] ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                        @endif
                                        </select>
                                    </div>
                                    @if ($errors->has('employee_name'))
                                    <span class="text-danger error">{{ $errors->first('employee_name') }}</span>
                                    @endif
                                </div> --}}
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="employee_name">Submitted By <span
                                                class="danger">*</span></label>
                                        <select name="employee_name" id="employee_name" class="form-select"
                                            readonly disabled>
                                            <option value="{{ auth()->user()->id }}" selected>
                                                {{ auth()->user()->name }}
                                            </option>
                                        </select>
                                        <input type="hidden" name="employee_name"
                                            value="{{ auth()->user()->id }}">
                                    </div>
                                    @if ($errors->has('employee_name'))
                                    <span
                                        class="text-danger error">{{ $errors->first('employee_name') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="recept_type">Receipt Type <span
                                                class="danger">*</span></label>
                                        <select name="recept_type" id="recept_type" class="form-select select2"
                                            required>
                                            <option value="">SELECT</option>
                                            @foreach ($receiptTypes as $receiptType)
                                            <option value="{{ $receiptType->id }}">
                                                {{ $receiptType->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if ($errors->has('recept_type'))
                                    <span
                                        class="text-danger error">{{ $errors->first('recept_type') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3" id="card_detail_wrapper" style="display: none;">
                                    <div class="form-group">
                                        <label for="card_detail">Card Detail <span
                                                class="danger">*</span></label>
                                        <select name="card_detail" id="card_detail" class="form-select"
                                            required>
                                            <option value="">SELECT</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('card_detail'))
                                    <span
                                        class="text-danger error">{{ $errors->first('card_detail') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier Name <span
                                                class="danger">*</span></label>
                                        <select name="supplier_id" id="supplier_id"
                                            class="form-select select2 required">
                                            <option value="">SELECT</option>
                                            @if ($suppliers)
                                            @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                {{ old('supplier_id') == $supplier['id'] ? 'selected' : '' }}>
                                                {{ $supplier->supplier_name }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    @if ($errors->has('supplier_id'))
                                    <span
                                        class="text-danger error">{{ $errors->first('supplier_id') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-4 card_photo">
                                    <div class="form-group">
                                        <label for="card_photo">Upload Photo (Jpg, Png, Jpeg, Gif, Webp ) <span
                                                class="danger">*</span></label>
                                        <input type="file" name="card_photo" id="card_photo" required
                                            class="form-control dropify" accept="image/*" />
                                        <label id="card_photo-error" class="error" for="card_photo"></label>
                                    </div>
                                    @if ($errors->has('card_photo'))
                                    <span
                                        class="text-danger error">{{ $errors->first('card_photo') }}</span>
                                    @endif
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="card_detail">Project <span class="danger">*</span></label>
                                        <select class="form-select select2" name="project_id" id="project_id"
                                            required>
                                            <option value="">SELECT</option>
                                            @if ($projects)
                                            @foreach ($projects as $project)
                                            <option value="{{ $project['id'] }}"
                                                {{ old('project_id') == $project['id'] ? 'selected' : '' }}>
                                                {{ $project['project_name'] }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('project_id'))
                                        <span
                                            class="text-danger error">{{ $errors->first('project_id') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="assigned_to">Assigned to <span
                                                class="danger">*</span></label>
                                        <select name="assigned_to" id="assigned_to"
                                            class="form-select select2" required>
                                            <option value="">SELECT</option>
                                            @if ($managers)
                                            @foreach ($managers as $manager)
                                            <option value="{{ $manager->id }}"
                                                {{ old('assigned_to') == $manager['id'] ? 'selected' : '' }}>
                                                {{ $manager->name }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    @if ($errors->has('assigned_to'))
                                    <span
                                        class="text-danger error">{{ $errors->first('assigned_to') }}</span>
                                    @endif
                                </div>
                                <div class="row mb-1" id="job_sheet_list">
                                    <div class="col-12">
                                        <table class="table table-striped">
                                            <thead class="job-list">
                                                <tr class="text-center align-middle">
                                                    <th style="width: 20%;">CATEGORY <span
                                                            class="text-danger">*</span></th>
                                                    <th style="width: 20%;">ITEM <span
                                                            class="text-danger">*</span></th>
                                                    <th style="width: 20%;">VALUE <span
                                                            class="text-danger">*</span></th>
                                                    <th style="width: 20%;">Coded To <span
                                                            class="text-danger">*</span></th>
                                                    <th style="width: 20%;">COST CODE <span
                                                            class="text-danger">*</span></th>
                                                    <th style="width: 20%;">PLANT / LABOUR / FUEL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <select name="debit[0][category]" id="category_0"
                                                            data-route="{{ route('admin.direct.item.by.category.id') }}"
                                                            class="form-select debit_category required">
                                                            <option value="">SELECT CATEGORY</option>
                                                            @if ($categories)
                                                            @foreach ($categories as $category)
                                                            <option value="{{ $category['id'] }}"
                                                                {{ old('debit.0.category') == $category['id'] ? 'selected' : '' }}>
                                                                {{ $category['name'] }}
                                                            </option>
                                                            @endforeach
                                                            @endif
                                                        </select>
                                                        <input type="hidden" name="category_id" id="category_id">

                                                    </td>
                                                    <td>
                                                        <select class="form-select select2"
                                                            name="project_code" id="project_code">
                                                            <option value="">SELECT</option>
                                                            {{-- @foreach ($projects ?? [] as $project)
                                                                            <option value="{{ $project['id'] }}">
                                                            {{ $project['project_number'] }}</option>
                                                            @endforeach --}}
                                                        </select>
                                                        @error('project_code')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </td>

                                                    <script>
                                                        $(document).ready(function() {

                                                            $('#category_id').val($('#category_0').val() || '');

                                                            $('#category_0').on('change', function() {
                                                                var selectedCategory = $(this).val();
                                                                $('#category_id').val(selectedCategory);

                                                                if (selectedCategory === '') {
                                                                    $('#project_code').prop('disabled', true).val('');
                                                                } else {
                                                                    $('#project_code').prop('disabled', false);
                                                                }
                                                            });
t
                                                            $('#receipt_create').on('submit', function() {
                                                                $('#category_id').val($('#category_0').val() || '');
                                                            });
                                                        });
                                                    </script>


                                                    <!-- add this in the form -->
                                                    <input type="hidden" name="category_id" id="category_id"
                                                        value="">


                                                    <td>
                                                        <input type="number" step="0.01"
                                                            name="item_value" value="{{ old('item_value') }}"
                                                            id="item_value" class="form-control"
                                                            placeholder="ENTER (In $)" />
                                                        @error('item_value')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select class="form-select" name="job_item"
                                                            id="job_item">
                                                            <option value="">SELECT</option>
                                                            <option value="1">Job 1</option>
                                                            <option value="2">Job 2</option>
                                                            <option value="3">Job 3</option>
                                                        </select>
                                                        @error('job_item')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <select class="form-select" name="job_code"
                                                            id="job_code">
                                                            <option value="">SELECT</option>
                                                            <option value="1">PSV001</option>
                                                            <option value="2">PSV002</option>
                                                            <option value="3">PSV003</option>
                                                        </select>
                                                        @error('job_code')
                                                        <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="form-check">
                                                                <input class="form-check-input"
                                                                    type="checkbox" name="is_plant"
                                                                    id="is_plant">
                                                                <label class="form-check-label"
                                                                    for="is_plant">PLANT</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input"
                                                                    type="checkbox" name="is_labour"
                                                                    id="is_labour">
                                                                <label class="form-check-label"
                                                                    for="is_labour">LABOUR</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input"
                                                                    type="checkbox" name="is_fuel"
                                                                    id="is_fuel">
                                                                <label class="form-check-label"
                                                                    for="is_fuel">FUEL</label>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="claimed_value">Total Receipt Value (Inc. GST)<span
                                                    class="danger">*</span></label>
                                            <input type="number" value="{{ old('claimed_value') }}"
                                                name="claimed_value" readonly id="claimed_value" required
                                                class="form-control" />
                                        </div>
                                        @if ($errors->has('claimed_value'))
                                        <span
                                            class="text-danger error">{{ $errors->first('claimed_value') }}</span>
                                        @endif
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="value_ex_gst">Value (Exc. GST)<span
                                                    class="danger">*</span></label>
                                            <input type="number" value="{{ old('value_ex_gst') }}"
                                                name="value_ex_gst" id="value_ex_gst" readonly required
                                                class="form-control" />
                                        </div>
                                        @if ($errors->has('value_ex_gst'))
                                        <span
                                            class="text-danger error">{{ $errors->first('value_ex_gst') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-1">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="notes">Notes</label>
                                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="notes">{{ old('notes') }}</textarea>
                                        </div>
                                        @if ($errors->has('notes'))
                                        <span
                                            class="text-danger error">{{ $errors->first('notes') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-1">

                                    <div class="form-group text-center">

                                        <input type="submit" name="submit" id="submit"
                                            value="SUBMIT FOR APPROVAL" class="btn btn-primary" />

                                    </div>

                                </div>

                            </div>

                    </div>




                    </form>

                </div>

            </div>

        </div>

    </div>

    </div>

</section>

@endsection