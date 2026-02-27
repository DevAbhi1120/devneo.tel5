@extends('layouts.construction_manager.master.master',['layout'=>'supplier'])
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
    <div class="row filter_box">
     <div class="row">
      <table class="table table-striped table-bordered" id="supplier_register" data-count="{{ $count }}" data-action="{{ route('construction.manager.supplier.datatable.list') }}" >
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
  @include('construction_manager.flash_message.message')
@endsection
