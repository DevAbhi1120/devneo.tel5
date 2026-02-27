@extends('layouts.account_admin.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - Invoice Summary')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">DIRECT DEBIT LIST</h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <div class="row">
               @include('account_admin.cash_flow.my_project_register_nav',['nav'=>'direct_debit'])
            </div>
            <div class="row">
               <table class="table table-striped table-bordered" id="direct_list" data-count="" data-action="">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Payment Date</th>
                            <th>RECURRING</th>
                            <th>END DATE</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($directDebits)
                        @foreach ($directDebits as $debit)
                            @php
                            $types  = [1 => 'Weekly',2 => 'Fortnightly',3 => 'Monthly',4 => 'Quarterly',5 => 'Annually'];
                            @endphp
                        <tr>
                            <td>{{  $debit->supplier_name->name ?? ''; }}</td>
                            <td>{{ \Carbon\Carbon::parse($debit->payment_date)->format('d-m-Y') }}</td>
                            <td>{{ $types[$debit->recurring_type] ?? ''; }}</td>
                            <td>{{ \Carbon\Carbon::parse($debit->end_date)->format('d-m-Y') }}</td>
                            <td><span class="pending">{{ $debit->total_amount; }}</span></td>
                        </tr>
                        @endforeach
                        @else
                      <tr>
                        <td colspan="9" class="text-center">No Debit Fount!</td>
                      </tr>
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
  @include('account_admin.flash_message.message')
@endsection
