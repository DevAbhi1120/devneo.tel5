@extends('layouts.project_manager.master.master',['layout'=>'asset'])
@section('title', 'NEO - Asset Register')
@section('content')
<div class="content-header asset mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="page-title m-0">Asset Register</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('project.manager.asset.create') }}" class="btn btn-primary" title="Add New Asset">
                <i class="fa-solid fa-plus-circle me-1"></i> Add New
            </a>
            <a href="{{ route('project.manager.asset.download') }}" class="btn btn-primary" title="Download Asset Register">
                <i class="fa fa-file-excel"></i> Export Data
            </a>
        </div>
    </div>
</div>
<section class="content asset list">
   <div class="row">
      
     <div class="row">
       <table class="table table-striped table-bordered" id="asset_register" data-count="{{ $count }}" data-action="{{ route('project.manager.asset.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Asset Type</th>
                  <th>Asset Capacity</th>
                  <th>Asset Code</th>
                  <th>Year of Manufacture</th>
                  <th>Make of asset</th>
                  <th>Model of asset</th>
                  <th>Asset Description</th>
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
  @include('project_manager.flash_message.message')
@endsection
