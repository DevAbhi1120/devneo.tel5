@extends('layouts.account_admin.master.master',['layout'=>'invoice'])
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
               @include('account_admin.cash_flow.my_project_register_nav',['nav'=>'invoice'])
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="invoice_summary_register">
                    <thead>
                        <tr>
                            <th>Invoice Date</th>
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
  @include('account_admin.flash_message.message')
@endsection
