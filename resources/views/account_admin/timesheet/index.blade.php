@extends('layouts.account_admin.master.master',['layout'=>'timesheet'])
@section('title', 'NEO Timesheet Upload List')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Project Timesheet Register</h3>
      </div>
      <div class="float-end pb-2">
         <!-- <a href="{{ route('account.admin.timesheet.user.add') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Upload New Timesheet -->
         <!-- </a>          -->
         <a href="{{ route('account.admin.timesheet.user.export',['id' => $id]) }}" class="btn btn-primary">
            <i class="fa fa-file-excel"></i> Export Data
         </a>
         <!-- <button type="button" class="btn btn-primary" id="timesheet_process_csv"><i class="fa fa-file-excel"></i> Export As Excel</button> -->
         <a class="btn btn-secondary" href="{{ route('account.admin.timesheet.list.index') }}">Clear Search</a>
      </div>
   </div>
</div>
<section class="content timesheet">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table table-striped" id="timesheet_list_table" data-count="{{ $timesheet_count }}"  data-action="{{ route('account.admin.timesheet.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>Timesheet Submitted</th>
                              <th>Employee Name</th>
                              <th>Timesheet Date</th>
                              <th>Status</th>
                              <th>Assigned To</th>
                              <th>Project Number</th>
                              <th>Payment Status</th>
                              <th>Comments</th>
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
@include('account_admin.flash_message.message')
@endsection
