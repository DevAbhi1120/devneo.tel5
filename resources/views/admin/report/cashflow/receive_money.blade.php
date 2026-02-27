@extends('layouts.admin.master.master',['layout'=>'cashflowReport','type'=>'receiveMoney'])
@section('title', 'Cashflow Register - Receive Money')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Receive Money</h3>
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
                <div class="col-md-2">
                    <label for="filter_claim_no"><strong>Claim Number:</strong></label>
                    <input type="text" class="form-control" id="filter_claim_no" placeholder="Filter by Claim Number">
                </div>
                <div class="col-md-2">
                    <label for="filter_claim_no"><strong>Amount:</strong></label>
                    <input type="text" class="form-control" id="filter_amount" placeholder="Filter by Amount">
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-primary" style="background-color: #769a33; border-color: #769a33 !important" id="export_csv_button">Download Report</button>
                </div>

             </div>
            <div class="row mt-3 mb-2">
                <div class="col-md-12 d-flex justify-content-end">
                    <div style="width: 300px;">
                        <input type="text" id="receive_money_search_input" class="form-control" placeholder="Search...">
                    </div>
                </div>
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="receive_money_register" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>Claim Date</th>
                            <th>Claim Number</th>
                            <th>Tax(%)</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($receiveMoneyList->count() > 0)
                            @foreach ($receiveMoneyList as $key => $receiveMoney)

                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($receiveMoney->claim_date)->format('d-m-Y') }}</td>
                                    <td>{{ $receiveMoney->claim_number ?? ''; }}</td>
                                    <td>{{ $receiveMoney->gst }}</td>
                                    <td>{{ $receiveMoney->amount_paid }}</td>
                                    <td class="paid">{{ $receiveMoney->status }}</td>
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
