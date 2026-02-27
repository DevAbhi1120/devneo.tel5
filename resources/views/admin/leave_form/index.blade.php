@extends('layouts.admin.master.master',['layout'=>'leave'])
@section('title', 'NEO Leave Request Form List')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h3 class="page-title text-uppercase">Leave Request Register</h3>
        </div>
        <div class="float-end pb-2">
            <a href="{{ route('admin.leave.user.add') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Leave Request</a>
            <a href="{{ route('admin.leave.download') }}" class="btn btn-primary">
                <i class="fa fa-file-excel"></i> Export Data
            </a>
        </div>
    </div>
</div>

<section class="content leave">
    <div class="row">
        <div class="col-xl-12 col-12">
            <div class="row align-items-start">
                <div class="col-12">
                    <div class="box">
                        <div class="box-body d-block px-0">
                            <!-- Date Range Filter -->
                            <div class="filter_box" style="display:flex;flex-direction: column;align-content: flex-start;justify-content: center;margin:0 0 10px 0;">
                                <label for="filter_supplier_by"><strong>Filter by Leave Start Date Range :</strong></label>
                                
                                <div>
                                    <input type="text" id="leaveDateRange" class="form-control d-inline-block" style="width: 300px;" placeholder="Filter by Leave Start Date Range">
                                    <button type="button" id="clearDateRange" class="btn btn-secondary btn-sm ms-2">Clear</button>
                                </div>
                            </div>

                            <table class="table table-striped" id="leave_list_table" data-action="{{ route('admin.leave.datatable') }}">
                                <thead class="table-light">
                                    <tr>
                                        <th>S.NO.</th>
                                        <th>EMPLOYEE NAME</th>
                                        <th>TYPE OF LEAVE</th>
                                        <th>LEAVE START DATE</th>
                                        <th>RETURN DATE</th>
                                        <th>NO. OF LEAVE DAYS</th>
                                        <th>ASSIGNED TO</th>
                                        <th>COMMENTS</th>
                                        <th>REQUEST STATUS</th>
                                        <th>ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- DataTables will populate this via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('admin.leave_form.modal.show_certificates_modal')
@endsection

@section('flash')
    @include('admin.leave_form.flash_message.message')
@endsection