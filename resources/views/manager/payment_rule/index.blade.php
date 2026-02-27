@extends('layouts.manager.master.master',['layout'=>'payment_rule'])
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
    <div class="add-payment-rule-section">
        <div class="form-group">
          <a class="btn btn-primary" href="{{ route('manager.payment.rule.create') }}" alt="Add Payment Rule"><i class="fa-solid fa-plus-circle"></i> Add Payment Rule</a>
          <a href="{{ route('manager.payment.rule.export',['id' => $id]) }}" class="btn btn-primary">
            <i class="fa fa-file-excel"></i> Export Data
          </a>
          <!-- <button type="button" class="btn btn-primary" id="payment_rule_register_csv"><i class="fa fa-file-excel"></i> Export As Excel</button> -->
        </div>
    </div>
  </div>
</div>
<section class="content payment-rule list">
    <div class="row">
      <table class="table" id="payment_rule_register" data-count="{{ $count }}" data-action="{{ route('manager.payment.rule.datatable.list') }}" >  
        <thead>
              <tr>
                <th>Supplier Name</th>
                <th>Project Number</th>
                <th>Payment Date</th>
                <th>End Date</th>
                <th>Frequency Payment</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
          </thead>
        </table>
    </div>
</section>
@endsection
@section('flash')
  @include('manager.flash_message.message')
@endsection