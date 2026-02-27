@extends('layouts.supervisor.master.master',['layout'=>'supplier'])
@section('title', 'NEO - Supplier Register')
@section('content')
<!-- Main content -->
<div class="content-header supplier">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Supplier Register</h3>
    </div>
    <div class="add-supplier-section">
         <div class="form-group">
           <a class="btn btn-secondary" href="{{ route('supervisor.supplier.download') }}" alt="Supplier Export"><i class="fa-solid fa-download"></i> Download Supplier Register</a>
           <a class="btn btn-primary" href="{{ route('supervisor.supplier.create') }}" alt="Add Supplier"><i class="fa-solid fa-plus-circle"></i> Add New Supplier</a>
         </div>
     </div>
  </div>
</div>
<section class="content supplier list">
   <div class="row">
     <div class="row">
      <table class="table table-striped table-bordered" id="supplier_register" data-count="{{ $count }}" data-action="{{ route('supervisor.supplier.datatable.list') }}" >
         <thead>
               <tr>
                  <th>Business Name</th>
                  <th>Category(s)</th>
                  <th>Email</th>
                  <th>Notes</th>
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
