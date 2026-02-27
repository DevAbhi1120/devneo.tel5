@extends('layouts.admin.master.master',['layout'=>'cashflowReport','type'=>'receipt'])
@section('title', 'Cashflow Register - Reciept')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Recepit Register Report</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <!-- Add filter inputs above the table -->
            <div class="row mb-4 filter_box">
                {{-- <div class="col-md-4">
                    <div class="row ">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="start_date">Start Date:</label>
                                <input type="text" name="start_date" id="filter_start_date" class="form-control" placeholder="START DATE" />
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group text-center">
                                <label for="OR">----OR----</label>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="end_date">End Date:</label>
                                <input type="text" name="end_date" id="filter_end_date" class="form-control" placeholder="END DATE" />
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="col-md-4">
                    <div class="row ">
                        <label for="Date Range" style="color: #172b4c; font-weight: 500; text-transform: uppercase;">Date Range:</label>
                        <div class="input-group">
                            <input type="text" name="start_date" id="filter_start_date" class="form-control" placeholder="dd/mm/yyyy" />
                            {{-- <span class="input-group-text">to</span> --}}
                            <input type="text" name="end_date" id="filter_end_date" class="form-control" placeholder="dd/mm/yyyy" />
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="filter_receipt_type"><strong>Receipt Type:</strong></label>
                    <select class="form-control" id="filter_receipt_type">
                        <option value="">All</option>
                        <option value="Credit Card Bunnings">Credit Card Bunnings</option>
                        <option value="Fuel Card">Fuel Card</option>
                        <option value="Expense Claim">Expense Claim</option>
                        <option value="Merchant Card">Merchant Card</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_claimed_value"><strong>Claimed Value:</strong></label>
                    <select class="form-control" id="filter_claimed_value">
                        <option value="">All</option>
                        <option value="<200">< $200</option>
                        <option value="200-500">$200 - $500</option>
                        <option value="500-1000">$500 - $1000</option>
                        <option value="1000>">$1000 > </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter_submitted_by"><strong>Submitted By:</strong></label>
                    <input type="text" class="form-control" id="filter_submitted_by" placeholder="Search User Name">
                </div>
                <div class="col-md-3">
                    <label for="filter_submitted_by"><strong>Assigned To:</strong></label>
                    <input type="text" class="form-control" id="filter_assigned_by" placeholder="Search User Name">
                </div>
                <div class="col-md-3">
                    <label for="filter_status"><strong>Status:</strong></label>
                    <select class="form-control" id="filter_status">
                        <option value="">All</option>
                        <option value="APPROVED">APPROVED</option>
                        <option value="TO BE APPROVED">TO BE APPROVED</option>
                        <option value="REJECTED">REJECTED</option>
                    </select>
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-secondary" id="export_csv_button">Download Report</button>
                </div>
             </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="reciept_summary_report_list" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Date</th>
                            <th>Recipet Type</th>
                            <th>Submitted By</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Claimed Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($allReceipts->count() > 0)
                        @foreach ($allReceipts as $receipt)
                            <tr>
                               <td>{{ $loop->iteration }}</td>
                               <td>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</td>
                               <td>{{ getReceptType($receipt->recept_type) }}</td>
                               <td>{{ getUserName($receipt->user_id) }}</td>
                               <td>{{ getUserName($receipt->assigned_to) }}</td>
                               <td>
                                @if($receipt->status == 2)
                                    <span class="approved">APPROVED</span>
                                @elseif ($receipt->status == 1)
                                    <span class="to_approved">TO BE APPROVED</span>
                                @else
                                    <span class="rejected">REJECTED</span>
                                @endif
                               </td>
                               <td>{{ $receipt->claimed_value }}</td>
                            </tr>
                            @endforeach
                            @endif
                    </tbody>
                </table>
            </div>
        </div>
      </div>
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
