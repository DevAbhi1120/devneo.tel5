@extends('layouts.project_manager.master.master',['layout'=>'cashflowReport','type'=>'receiveMoney'])
@section('title', 'Cashflow Register - Spend Money')
@section('content')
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
            <div class="row mb-4 filter_box">
                <div class="col-md-2">
                    <label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
                    <input type="text" class="form-control" id="filter_supplier_by" placeholder="Select suplier">
                </div>
                <div class="col-md-2">
                    <label for="filter_details"><strong>Details:</strong></label>
                    <input type="text" class="form-control" id="filter_details" placeholder="Select Details">
                </div>
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
                        {{-- <span class="input-group-text">to</span> --}}
                        <input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="filter_code"><strong>Code:</strong></label>
                    <select class="form-control" id="filter_code">
                        <option value="">All</option>
                        @foreach ($allCodesCategories as $code)
                            <option value="{{ $code->code_name }}">{{ $code->code_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 export_csv_button mt-3">
                    <button type="button" class="btn btn-secondary" id="export_csv_button">Download Report</button>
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
  </div>
</section>
@endsection
@section('flash')
    @include('project_manager.flash_message.message')
@endsection
