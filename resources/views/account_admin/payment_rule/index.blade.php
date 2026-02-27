@extends('layouts.account_admin.master.master',['layout'=>'payment_rule'])
@section('title', 'NEO - Payment Rule')
@section('content')
<style>
  .add-payment-rule-section a{
    text-transform: none !important;
  }
</style>
<div class="content-header payment-rule">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Payment Rule</h3>
    </div>
    <div class="form-group">
      <a class="btn btn-primary" href="{{ route('account.admin.payment.rule.create') }}" alt="Add Payment Rule"><i class="fa-solid fa-plus-circle"></i> Add Payment Rule</a>
      <a href="{{ route('account.admin.payment.rule.export',['id' => $id]) }}" class="btn btn-primary">
        <i class="fa fa-file-excel"></i> Export Data
      </a>
    </div>
  </div>
</div>
<section class="content payment-rule list">
   <div class="row">
      <div class="add-payment-rule-section">
     </div>
     <div class="row">
       <table class="table" id="payment_rule_register" data-count="{{ $count }}" data-action="{{ route('account.admin.payment.rule.datatable.list') }}" >  
         <thead>
               <tr>
                  <th>Supplier Name</th>
                  <th>Project Number</th>
                  <th>Payment Date</th>
                  <th>End Date</th>
                  <th>Frequency Of Payment</th>
                  <th>Status</th>
                  <th>payments Pending</th>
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