@extends('layouts.construction_manager.master.master',['layout'=>'invoice'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">INVOICE LIST</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               @include('construction_manager.cash_flow.my_project_register_nav',['nav'=>'invoice'])
            </div>
             <!-- Add filter inputs above the table -->
            <div class="row mb-4 filter_box">
                <div class="col-md-3">
                    <label for="filter_invoice"><strong>Project:</strong></label>
                    <input type="text" class="form-control datepicker" id="filter_invoice" placeholder="Search Project">
                </div>
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
                        <!-- <span class="input-group-text">to</span> -->
                        <input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_status"><strong>Payment Status:</strong></label>
                    <select class="form-control" id="filter_status">
                        <option value="">All</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Paid">Paid</option>
                        <option value="Overdue">Overdue</option>
                        <option value="Part-Paid">Part-Paid</option>
                    </select>
                </div>
                <div class="col-md-2 export_csv_button">
                    <button type="button" class="btn btn-primary" id="export_csv_button">Export CSV</button>
                </div>
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="invoice_summary_register">
                    <thead>
                        <tr>
                            <th>Invoice Date</th>
                            <th>Project Name</th>
                            <th>Work Purchase No</th>
                            <th>Invoice Number</th>
                            <th>Costed Invoice To Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if($invoices)
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td>{{  \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                                <td>{{ $invoice->project->project_name }}</td>
                                <td>{{ $invoice->work_purchase_no }}</td>
                                <td>{{ $invoice->invoice_no }}</td>
                                <td>{{ $invoice->total }}</td>
                                <td><span class="pending">{{ $invoice->status }}</span></td>
                            </tr>
                        @endforeach
                    @else
                      <tr>
                        <td colspan="9" class="text-center">No Invoice Found!</td>
                      </tr>
                  @endif
                    </tbody>
                </table>
                @if($invoices->count() > 0)
                {!! $invoices->withQueryString()->links('pagination::bootstrap-5') !!}
              @endif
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
  @include('construction_manager.flash_message.message')
@endsection
