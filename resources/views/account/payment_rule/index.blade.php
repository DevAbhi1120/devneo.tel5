@extends('layouts.account.master.master',['layout'=>'payment_rule'])
@section('title', 'NEO - Payment Rule')
@section('content')
<div class="content-header payment-rule">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Payment Rule</h3>
    </div>
    <div class="form-group">
      <a class="btn btn-secondary" href="{{ route('account.payment.rule.download') }}" alt="Payment Rule Export"><i class="fa-solid fa-download"></i> Download Payment Rule</a>
      <a class="btn btn-primary" href="{{ route('account.payment.rule.create') }}" alt="Add Payment Rule"><i class="fa-solid fa-plus-circle"></i> Add Payment Rule</a>
      <a href="{{ route('account.leave.user.export',['id' => $id]) }}" class="btn btn-primary">
        <i class="fa fa-file-excel"></i> Export Data
      </a>
    </div>
  </div>
</div>
<section class="content payment-rule list">
  <div class="row">
    <div class="row">
      <table class="table" id="payment_rule_register" data-count="{{ $count }}" data-action="{{ route('account.payment.rule.datatable.list') }}" >  
        <thead>
          <tr>
            <th>Supplier Name</th>
            <th>Project Number</th>
            <th>Payment Date</th>
            <th>End Date</th>
            <th>Frequency of Payment</th>
            <th>Status</th>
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