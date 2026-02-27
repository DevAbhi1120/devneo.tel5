@extends('layouts.admin.master.master',['layout'=>'asset'])
@section('title', 'NEO - Asset Register')
@section('content')
<style>
  .add-asset-section a {
    text-transform: none !important;
  }
</style>
<!-- Main content -->
<div class="content-header asset">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Asset Register</h3>
    </div>
    <div class="form-group">
      <a class="btn btn-primary" href="{{ route('admin.asset.create') }}" alt="Add Asset"><i class="fa-solid fa-plus-circle"></i> Add New Asset</a>
      <a class="btn btn-primary" href="{{ route('admin.asset.download') }}" alt="Asset Export"><i class="fa fa-file-excel"></i> Export Data</a>
    </div>
  </div>
</div>
<section class="content asset list">
   <div class="row">
        <div class="row">
              <table class="table table-striped table-bordered" id="asset_register" data-count="{{ $count }}" data-action="{{ route('admin.asset.datatable.list') }}" >
                <thead>
                  <tr>
                      <th>Asset Type</th>
                      <th>Asset Capacity</th>
                      <th>Asset Code</th>
                      <th>Year of Manufacture</th>
                      <th>Make of Asset</th>
                      <th>Model of Asset</th>
                      <th>Asset Description</th>
                      <!-- <th>Asset Number</th> -->
                      <!-- <th>Supplier</th> -->
                      <th>Registration Number</th>
                      <th>Registration Expiry Date</th>
                      <th>Unit</th>
                      <th>Rate</th>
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