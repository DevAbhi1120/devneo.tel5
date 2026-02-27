@extends('layouts.contract.master.master',['layout'=>'timesheet'])
@section('title', 'NEO Timesheet Upload Office Approval Weekend List')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Timesheet Upload Office Approval Weekend List</h3>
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
                     <table class="table table-striped" id="timesheet_office_weekend_list_table" data-count="{{ $officeSheet_weekend_count }}"  data-action="{{ route('contract.timesheet.office.approval.weekend.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>Week Commencing</th>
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
