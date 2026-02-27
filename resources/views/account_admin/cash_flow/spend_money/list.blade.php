@extends('layouts.account_admin.master.master',['layout'=>'spend_money'])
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
               @include('account_admin.cash_flow.my_project_register_nav',['nav'=>'spend_money'])
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="invoice_summary_register" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>Transaction Date</th>
                            <th>Supplier Name</th>
                            <th>Details</th>
                            <th>Payment Due Date</th>
                            <th>Value</th>
                            {{-- <th>Coding</th> --}}
                            <th>Recurring</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($spendMoneyList->count() > 0)
                            @foreach ($spendMoneyList as $spendMoney)
                            @php
                                $types  = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];
                            @endphp
                                <tr>
                                <td>{{ \Carbon\Carbon::parse($spendMoney->transaction_date)->format('d-m-Y') }}</td>
                                <td>{{ $spendMoney->supplier_name->name ?? ''; }}</td>
                                <td>{{ $spendMoney->detail }}</td>
                                <td>{{ \Carbon\Carbon::parse($spendMoney->payment_date)->format('d-m-Y') }}</td>
                                <td>{{ $spendMoney->value }}</td>
                                {{-- <td>{{ $spendMoney->getCategoryData->code_name ?? ''; }}</td> --}}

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
  @include('account_admin.flash_message.message')
@endsection
