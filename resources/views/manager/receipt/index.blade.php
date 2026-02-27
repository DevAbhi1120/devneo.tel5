@extends('layouts.manager.master.master',['layout'=>'receipt'])
@section('title', 'NEO Receipt Upload List')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Receipt Upload List</h3>
      </div>
      <div class="button">
         <!-- <button type="button" class="btn btn-primary" id="receipt_list_table_csv"><i class="fa fa-file-excel"></i> Export As Excel</button> -->
         <a class="btn btn-primary" href="{{ route('manager.receipt.user.add') }}"><i class="fa-solid fa-plus"></i> Upload New Receipt</a>
         <a href="{{ route('manager.receipt.user.export',['id' => $id]) }}" class="btn btn-primary">
            <i class="fa fa-file-excel"></i> Export Data
         </a>
         <a class="btn btn-secondary" href="{{ route('manager.receipt.user.list') }}">Clear Search</a>
      </div>
   </div>
</div>
<section class="content receipt">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table table-striped table-bordered" id="receipt_list_table" data-count="{{ $receipt_count }}"  data-action="{{ route('manager.receipt.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>Date</th>
                              <th>Receipt Type</th>
                              <th>Claimed Value</th>
                              <th>Value Ex Gst</th>
                              <th>Submitted By</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
@section('flash')
   @include('manager.flash_message.message')
@endsection
