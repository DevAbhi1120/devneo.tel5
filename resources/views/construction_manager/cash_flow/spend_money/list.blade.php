@extends('layouts.construction_manager.master.master',['layout'=>'spend_money'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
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
            <div class="row">
               @include('construction_manager.cash_flow.my_project_register_nav',['nav'=>'spend_money'])
            </div>
            <!-- Add filter inputs above the table -->
            <div class="row mb-4 filter_box">
                <div class="col-md-3">
                    <label for="filter_supplier_by"><strong>Supplier Name:</strong></label>
                    <input type="text" class="form-control" id="filter_supplier_by" placeholder="Select suplier">
                </div>
                <div class="col-md-3">
                    <label for="filter_date_range"><strong>Date Range:</strong></label>
                    <div class="input-group">
                        <input type="date" class="form-control" id="filter_start_date" placeholder="dd/mm/yyyy">
                        {{-- <span class="input-group-text">to</span> --}}
                        <input type="date" class="form-control" id="filter_end_date" placeholder="dd/mm/yyyy">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="filter_code"><strong>Code:</strong></label>
                    <select class="form-control" id="filter_code">
                        <option value="">All</option>
                        @foreach ($allCodesCategories as $code)
                            <option value="{{ $code->code_name }}">{{ $code->code_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 export_csv_button">
                    <button type="button" class="btn btn-primary" id="export_csv_button">Export CSV</button>
                </div>
             </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="spend_money_register" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>Transaction Date</th>
                            <th>Supplier Name</th>
                            <th>Details</th>
                            <th>Payment Due Date</th>
                            <th>Value</th>
                            <th>Coding</th> 
                            <th>Recurring</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($spendMoneyList->count() > 0)
                            @foreach ($spendMoneyList as $key => $spendMoney)
                            @php
                                $types  = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];
                            @endphp
                                <tr>
                                <td>{{ \Carbon\Carbon::parse($spendMoney->transaction_date)->format('d-m-Y') }}</td>
                                <td>{{ $spendMoney->supplier_name->name ?? ''; }}</td>
                                <td>{{ $spendMoney->detail }}</td>
                                <td>{{ \Carbon\Carbon::parse($spendMoney->payment_date)->format('d-m-Y') }}</td>
                                <td>{{ $spendMoney->value }}</td>
                                <td>{{ $spendMoney->getCategoryData[$key]->code_name ?? ''; }}</td> 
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

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('construction_manager.flash_message.message')
@endsection
