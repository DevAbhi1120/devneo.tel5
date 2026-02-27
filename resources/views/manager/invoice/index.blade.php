@extends('layouts.manager.master.master',['layout'=>'invoice'])
@section('title', 'NEO - Invoice Entering Process')
@section('content')
<style>
  .badge-pill-orange {
         background-color: #FFA500; 
        color: white;
        padding: 6px 12px;
        font-size: 14px;
        font-weight: 500;
        border-radius: 6px; 
        display: inline-block;
    }
</style>
<!-- Main content -->
<div class="content-header invoice py-3">
  <div class="d-flex flex-wrap align-items-center justify-content-between">
    <h3 class="page-title mb-3 mb-md-0">Invoice Entering Process</h3>
    
    <div class="button-group text-end">
      <a href="{{ route('manager.invoice.user.export', ['id' => $id]) }}" 
         class="btn me-2 text-white" style="background-color: #799B3E;">
        <i class="fa fa-file-excel"></i> Export Data
      </a>

      <a href="{{ route('manager.invoice.new.upload') }}" 
         class="btn text-white" style="background-color: #799B3E;" 
         alt="Invoice Upload">
        <i class="fa-solid fa-upload"></i> Upload Invoice
      </a>
    </div>
  </div>
</div>

<section class="content invoice list">
   <div class="row">
     <div class="row">
       <table class="table" id="invoice_entering_process" data-count="{{ $count }}" data-action="{{ route('manager.invoice.entering.process.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Date Entered</th>
                  <th>Invoice Date</th>
                  <th>Invoice Number</th>
                  <th>Invoice Amount</th>
                  <th>Supplier Name</th>
                  <th>Approval Status</th>
                  <th>Comment</th>
                  <th>Status</th>
                  <th>Action</th>
               </tr>
            </thead>
         </table>
     </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection

@section('flash')
  @include('admin.flash_message.message')
@endsection
