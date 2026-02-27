@extends('layouts.admin.master.master',['layout'=>'receive_money'])
@section('title', 'NEO - Manage Spend Money')
@section('content')
<!-- Main content -->

<section class="content spend-money">
    <div class="row">
        <div class="content-header view">
            <div class="d-flex align-items-center">
              <div class="me-auto">
                <h3 class="page-title">Manage Receive Money</h3>
              </div>
              <div class="float-end">
                <a href="{{ route('admin.receive.money.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add Receive Money </a>
              </div>
            </div>
          </div>
    </div>

       <div class="row">
         <table class="table table-striped table-bordered" id="receive_money_list" data-count="" data-action="" >
           <thead>
                 <tr>
                    <th>Supplier</th>
                    <th>From</th>
                    <th>Details</th>
                    <th>Transaction date</th>
                    <th>Value</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                 </tr>
              </thead>
              <tbody>
                @if($allMoney)
                    @foreach ($allMoney as $money)
                    {{-- {{dd($money->categoryData)}} --}}
                        <tr>
                            <td>{{ $money->supplier_name->name ?? ""}}</td>
                            <td>{{ $money->from }}</td>
                            <td>{{ $money->transaction_date }}</td>
                            <td>{{ $money->supplier_name->name ?? ""}}</td>
                            <td>{{ $money->value ?? "" }}</td>
                            <td>{{ $money->value_ex_gst }}</td>
                            <td><a href='{{ $money->id }}' data-toggle='tooltip' data-placement='top' title='Edit Receive Money'> <i class='fa-solid fa-pencil'></i></a></td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
           </table>
       </div>
     </div>
</section>
<!-- /.content -->
@endsection


