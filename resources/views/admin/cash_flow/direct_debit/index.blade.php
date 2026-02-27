@extends('layouts.admin.master.master',['layout'=>'direct_debit'])
@section('title', 'NEO - Manage Direct Debit')
@section('content')
<section class="content direct-debit">
    <div class="row">
        <div class="add-direct-debit-section">
           <div class="form-group">
             <a class="btn btn-primary" href="{{ route('admin.direct.debit.add') }}" alt="Add Direct Debit"><i class="fa-solid fa-plus-circle"></i> Add New Direct Debit</a>
           </div>
       </div>
       <div class="row">
         <table class="table table-striped table-bordered" id="direct_debit_list" data-count="{{ $count }}" data-action="{{ route('admin.direct.debit.datatable.list') }}" >
           <thead>
                 <tr>
                    <th>Supplier</th>
                    <th>Payment Start date</th>
                    <th>Recurring</th>
                    <th>Payment End Date</th>
                    <th>Total Amount</th>
                    <th>Action</th>
                 </tr>
              </thead>
           </table>
       </div>
     </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
