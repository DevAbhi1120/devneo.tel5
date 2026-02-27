@extends('layouts.account.master.master',['layout'=>'supplier'])
@section('title', 'NEO - Supplier Register')
@section('content')
<!-- Main content -->
<div class="content-header supplier">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Supplier Register</h3>
    </div>
  </div>
</div>
<section class="content supplier list">
   <div class="row">
      <div class="add-supplier-section">
         <div class="form-group">
           <a class="btn btn-secondary" href="{{ route('account.supplier.download') }}" alt="Supplier Export"><i class="fa-solid fa-download"></i> Download Supplier Register</a>
           <a class="btn btn-primary" href="{{ route('account.supplier.create') }}" alt="Add Supplier"><i class="fa-solid fa-plus-circle"></i> Add Supplier</a>
         </div>
     </div>
     <div class="row">
      <table class="table" id="supplier_register" data-count="{{ $count }}" data-action="{{ route('account.supplier.datatable.list') }}" > 
         <thead>
               <tr>
                  <th>Category</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>ABN</th>
                  <th>Bsb No.</th>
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