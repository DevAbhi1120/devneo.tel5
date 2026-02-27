@extends('layouts.account.master.master',['layout'=>'invoice'])
@section('title', 'NEO - Invoice Entering Process')
@section('content')
<!-- Main content -->
<div class="content-header invoice">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">invoice Entering Process</h3>
    </div>
  </div>
</div>
<section class="content invoice list">
   <div class="row">
      <div class="add-invoice-entering-process-section">
         <div class="form-group">
           {{-- <a class="btn btn-secondary" href="#" alt="Asset Export"><i class="fa-solid fa-download"></i> Download Asset Register</a> --}}
           <a class="btn btn-primary" href="{{ route('account.invoice.new.upload') }}" alt="Invoice Upload"><i class="fa-solid fa-upload"></i> Upload Invoice</a>
         </div>
     </div>
     <div class="row">
       <table class="table" id="invoice_entering_process" data-count="{{ $count }}" data-action="{{ route('account.invoice.entering.process.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Date Entered</th>
                  <th>Invoice Date</th>
                  <th>Invoice Number</th>
                  <th>Supplier Name</th>
                  <th>Status</th>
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
  @include('admin.flash_message.message')
@endsection
