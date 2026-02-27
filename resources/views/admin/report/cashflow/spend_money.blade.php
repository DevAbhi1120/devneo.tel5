@extends('layouts.admin.master.master',['layout'=>'cashflowReport','type'=>'spendMoney'])
@section('title', 'Cashflow Register - Spend Money')
@section('content')
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Spend Money</h3>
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
                                <input type="text" id="spend_money_search_input" class="form-control" placeholder="Search...">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <table class="table table-striped table-bordered" id="spend_money_register" data-count="" data-action="">
                            <thead>
                                <tr>
                                    <th>Transaction Date</th>
                                    <th>Category</th>
                                    <th>Supplier Name</th>
                                    <th>Details</th>
                                    <th>Payment Due Date</th>
                                    <th>Value</th>
                                    <th>Coding</th>
                                    <th>Reccuring</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($spendMoneyList->count() > 0)
                                    @foreach ($spendMoneyList as $key => $spendMoney)
                                    @php
                                        $types  = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];
                                    @endphp
                                        <tr>
                                            <td>
                                                {{ \Carbon\Carbon::parse($spendMoney->transaction_date)->format('d-m-Y') }}
                                            </td>
                                            <td>
                                                {{ $spendMoney->supplier_name->name ?? ''; }}
                                            </td>
                                            <td>
                                                {{ get_suplier_name_by_id($spendMoney->supplier) }}
                                            </td>
                                            <td>
                                                {{ $spendMoney->detail }}
                                            </td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($spendMoney->payment_date)->format('d-m-Y') }}
                                            </td>
                                            <td>
                                                {{ $spendMoney->value }}
                                            </td>
                                            <td>
                                                {{ $spendMoney->getCategoryData[$key]->code_name ?? ''; }}
                                            </td>
                                            <td>
                                                {{ $types[$spendMoney->recurring_type] ?? ''; }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                        @if($spendMoneyList->count() > 0)
                            {!! $spendMoneyList->withQueryString()->links('pagination::bootstrap-5') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
