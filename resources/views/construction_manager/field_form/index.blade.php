@extends('layouts.construction_manager.master.master',['layout'=>'field_form'])
@section('title', 'NEO My Forms Register')
@section('content')
<div class="content-header">
   <div class="document-heading">
      <div class="d-flex justify-content-between">
         <h3 class="page-title">
            My Forms Register
         </h3>
         <div>
            <a class="btn btn-primary" href="{{ route('construction.manager.field.form.user.add') }}">Add New Form</a>
            <a class="btn btn-primary" href="{{ route('construction.manager.field.form.export') }}" alt="Checklist Export">
               <i class="fa fa-file-excel"></i> Export Data
            </a>
            <a class="btn btn-secondary" href="{{ route('construction.manager.field.form.user.list') }}">Clear Search</a>
         </div>
      </div>
   </div>
</div>
<section class="content document">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table  table-striped table-bordered" id="document_list_table" data-count="{{ $document_count }}"  data-action="{{ route('construction.manager.field.form.datatable.list') }}">
                        <thead>
                           <tr>
                              <th>Form Title</th>
                              <th>Form Type</th>
                              <th>Date Submitted</th>                             
                              <th>Job No.</th>
                              <th>Notes</th>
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
@include('construction_manager.flash_message.message')
@endsection
