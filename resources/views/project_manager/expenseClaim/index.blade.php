@extends('layouts.project_manager.master.master',['layout'=>'expenseClaim'])
@section('title', 'NEO Expense Claim List')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Expense Claim List</h3>
      </div>
      <div class="button">
         <a class="btn btn-primary" href="{{ route('project.manager.expense.claim.add') }}"><i class="fa-solid fa-plus"></i> Upload Expense Claim</a>
         <a href="{{ route('project.manager.expense.claim.export',['id' => $id]) }}" class="btn btn-primary">
            <i class="fa fa-file-excel"></i> Export Data
         </a>
         <a class="btn btn-secondary" href="{{ route('project.manager.expense.claim.list') }}">Clear Search</a>
      </div>
   </div>
</div>
<section class="content expense_claim">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table table-striped table-bordered" id="expense_claim_list_table" data-count="{{ $receipt_count }}" data-action="{{ route('project.manager.expense.claim.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>Date Of Purchase</th>
                              <th>Supplier</th>
                              <th>Project</th>
                              <th>Value Exc Gst</th>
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
@include('project_manager.flash_message.message')
@endsection
