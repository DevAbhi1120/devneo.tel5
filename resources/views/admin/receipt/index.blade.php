@extends('layouts.admin.master.master',['layout'=>'receipt'])
@section('title', 'NEO Receipt Upload List')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Receipt Upload List</h3>
      </div>
      <div class="button">
         <!--<a class="btn btn-primary" href="{{ route('admin.receipt.user.add') }}">Add New Receipt Upload Request</a>-->
         <a class="btn btn-secondary" href="{{ route('admin.receipt.user.list') }}">Clear Search</a>
         <a class="btn ms-0" style="background: #799B3E !important; color: white; text-wrap-mode: nowrap;" href="{{ route('admin.receipt.user.add') }}">Create New</a>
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
                     <table class="table table-striped table-bordered" id="receipt_list_table" data-count="{{ $receipt_count }}"  data-action="{{ route('admin.receipt.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>RECEIPT Date</th>
                              <th>Receipt Type</th>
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
@include('admin.flash_message.message')
@endsection
