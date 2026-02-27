@extends('layouts.construction_manager.master.master',['layout'=>'spend_money'])
@section('title', 'NEO - Manage Spend Money')
@section('content')
<!-- Main content -->

<section class="content spend-money">
    <div class="row">
        <div class="content-header view">
            <div class="d-flex align-items-center">
              <div class="me-auto">
                <h3 class="page-title">Manage Spend Money</h3>
              </div>
              <div class="float-end">
                <a href="{{ route('construction.manager.spend.money.add') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add Spend Money </a>
              </div>
            </div>
          </div>
    </div>

       <div class="row">
         <table class="table table-striped table-bordered" id="spend_money_list" data-count="{{ $count }}" data-action="{{ route('construction.manager.spend.money.datatable.list') }}" >
           <thead>
                 <tr>
                    <th>Supplier</th>
                    <th>Payment date</th>
                    <th>Recurring</th>
                    <th>End Date</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                 </tr>
              </thead>
           </table>
       </div>
     </div>
</section>
<!-- /.content -->
@endsection


