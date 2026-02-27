@extends('layouts.contract.master.master',['layout'=>'timesheet'])

@section('title', 'NEO Timesheet Upload Office Weekend List')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title">Timesheet Upload Office Weekend List</h3>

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

                     <table class="table" id="timesheet_office_weekend_list_table" data-count="{{ $officeSheet_weekend_count }}"  data-action="{{ route('contract.timesheet.office.weekend.datatable.list',[$id]) }}">

                        <thead>

                           <tr>

                              <th>S.No</th>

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

@include('contract.flash_message.message')

@endsection