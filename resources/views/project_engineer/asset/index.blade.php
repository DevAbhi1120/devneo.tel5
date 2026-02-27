@extends('layouts.project_engineer.master.master',['layout'=>'asset'])
@section('title', 'NEO - Asset Register')
@section('content')
<!-- Main content -->
<div class="content-header asset">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Asset Register</h3>
    </div>
  </div>
</div>
<section class="content asset list">
   <div class="row">
      <div class="add-asset-section">
         <div class="form-group">
           <a class="btn btn-secondary" href="{{ route('project.engineer.asset.download') }}" alt="Asset Export"><i class="fa-solid fa-download"></i> Download Asset Register</a>
           <a class="btn btn-primary" href="{{ route('project.engineer.asset.create') }}" alt="Add Asset"><i class="fa-solid fa-plus-circle"></i> Add New Asset</a>
         </div>
     </div>
     <div class="row">
       <table class="table table-striped table-bordered" id="asset_register" data-count="{{ $count }}" data-action="{{ route('project.engineer.asset.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Asset Type</th>
                  <th>Asset Capacity</th>
                  <th>Asset Code</th>
                  <th>Year of Manufacture</th>
                  <th>Make of asset</th>
                  <th>Model of asset</th>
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
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('project_engineer.flash_message.message')
@endsection
