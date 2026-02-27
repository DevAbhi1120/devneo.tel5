@extends('layouts.admin.master.master',['layout'=>'expenseClaim'])
@section('title', 'NEO Expense Claim Upload List')
@section('content')

<style>
    #expense_claim_list_table  tr th {
        text-transform: uppercase;
    }
</style>
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Expense Claim Upload List</h3>
      </div>
      <div class="col-md-2 export_csv_button" style="margin-top: 0px !important;">
         <a href="{{ route('admin.expense.claim.export',['id' => $id]) }}" class="btn btn-primary">
               <i class="fa fa-file-excel"></i> Export Data
         </a>
      </div>
      <div class="button">
         <!-- <a class="btn btn-primary" href="{{ route('admin.expense.claim.add') }}">Add New Expense Claim Upload</a> -->
         <!-- <a class="btn btn-secondary" href="{{ route('admin.expense.claim.list') }}">Clear Search</a> -->
      </div>
   </div>
</div>
<section class="content expense_claim">
   @if(!$id)
      <div class="row">
         @include('admin.cash_flow.my_project_register_nav',['nav'=>'expenseClaim'])
      </div>
   @endif
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     
                     <table class="table table-striped table-bordered" id="expense_claim_list_table" data-count="{{ $receipt_count }}" data-action="{{ route('admin.expense.claim.datatable.list') }}">
                        <input type="hidden" id="project_id" value="{{ $id }}">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>Date Of Purchase</th>
                              <th>Supplier</th>
                              <th>Project</th>
                              <th>Value (INC. GST)</th>
                              <th>Value (EXC. GST)</th>
                              <th>Submitted By</th>
                              <th>Status</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                           <tr>
                              <th colspan="4" style="text-align: center">Total</th>
                              <th>${{ $valueIncGst }}</th>
                              <th>${{ $valueExcGst }}</th>
                              <th colspan="3"></th>
                           </tr>
                        </tfoot>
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
