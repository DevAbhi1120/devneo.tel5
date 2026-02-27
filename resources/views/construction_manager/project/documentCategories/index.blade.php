@extends('layouts.construction_manager.master.master',['layout'=>'document'])

@section('title', 'NEO Document List')

@section('content')

<div class="content-header">

   <div class="document-heading">

      <div class="d-flex">

         <h3 class="page-title">

            Document Categories List

         </h3>

         <div class="button">
            <a class="btn btn-primary" href="{{ route('construction.manager.documentCategories.project.add') }}">Add Document Category</a>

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

                     <table class="table" id="document_list_table1" data-count="{{ $document_count }}"  data-action="{{ route('construction.manager.documentCategories.project.datatable.list') }}">

                        <thead>

                           <tr>

                              <th>Title</th>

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

@include('construction_manager.flash_message.message')

@endsection

