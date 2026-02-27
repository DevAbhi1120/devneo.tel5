@extends('layouts.project_manager.master.master',['layout'=>'cashflowReport','type'=>'invoice'])
@section('title', 'Cashflow Register - Invoice Register')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
@section('content')

<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">INVOICE REGISTER</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row mb-4 filter_box">
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="sort_by">Sort By:</label>
                        <select class="form-control" id="sort_by" name="sort_by">
                            <option value="">Sort By</option>
                            <option value="project_asc">Project Name (A-Z)</option>
                            <option value="name_asc">Suplier Name (A-Z)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filter_category">Category:</label>
                        <select class="form-control" id="filter_category" name="filter_category">
                            <option value="">Choose Category</option>
                            <option value="Labour Hire">Labour Hire</option>
                            <option value="Plant Hire">Plant Hire</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row ">
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="start_date">Start Date:</label>
                                <input type="text" name="start_date" id="filter_start_date" class="form-control" placeholder="dd/mm/yyyy" />
                            </div>
                        </div>
                        {{-- <div class="col-lg-2">
                            <div class="form-group text-center">
                                <label for="OR">----OR----</label>
                            </div>
                        </div> --}}
                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="end_date">End Date:</label>
                                <input type="text" name="end_date" id="filter_end_date" class="form-control" placeholder="dd/mm/yyyy" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_status"><strong>Status:</strong></label>
                    <select class="form-control" id="filter_status">
                        <option value="">All</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Paid">Paid</option>
                        <option value="Overdue">Overdue</option>
                        <option value="Part-Paid">Part-Paid</option>
                    </select>
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-secondary" id="export_csv_button">Download Report</button>
                </div>
            </div>
            <div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="cashflow_report_invoice_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="cashflow_report_invoice_register">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Supplier</th>
                            <th>Invoice Date</th>
                            <th>Invoice Number</th>
                            <th>Costed Invoice To Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if($invoices)
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->category }}</td>
                                <td>{{ $invoice->supplier_name }}</td>
                                <td>{{  \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->invoice_value }}</td>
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
  @include('project_manager.flash_message.message')
@endsection
