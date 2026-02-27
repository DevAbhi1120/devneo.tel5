@extends('layouts.construction_manager.master.master',['layout'=>'document'])

@section('title', 'NEO Document List')

@section('content')

<div class="content-header">

   <div class="document-heading">

      <div class="d-flex">

         <h3 class="page-title">
            Project Document Register
         </h3>

         <div class="button">
            <a class="btn btn-primary" href="{{ route('construction.manager.documentCategories.project.list') }}">Document Category List</a>
             <button type="button" class="btn btn-secondary" id="downlaod_document_report_button"><i class="fa-solid fa-download"></i> Download Document Report</button>
            <a class="btn btn-primary" href="{{ route('construction.manager.document.project.add',[$project_id]) }}">Add Document</a>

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

                     <table class="table" id="document_list_table" data-count="{{ $document_count }}"  data-action="{{ route('construction.manager.document.project.datatable.list',[$project_id]) }}">

                        <thead>

                           <tr>

                              <th>Document Title</th>

                              <th>Document Type</th>

                              <th>Document Category</th>

                              <th>Date Submitted</th>

                              <th>Submitted By</th>

                              <th>Project No</th>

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

