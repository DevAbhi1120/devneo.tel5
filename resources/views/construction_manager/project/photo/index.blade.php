@extends('layouts.construction_manager.master.master',['layout'=>'photo'])
@section('title', 'NEO Photo List')
@section('content')
<div class="content-header">
   <div class="photo-heading">
      <div class="d-flex">
         <h3 class="page-title">
            Photo List
         </h3>
         <div class="button">
            <a class="btn btn-primary" href="{{ route('construction.manager.photo.project.add',[$project_id]) }}"><i class="fa fa-plus"></i> Add Photo</a>
         </div>
      </div>
   </div>
</div>
<section class="content photo">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <table class="table" id="photo_list_table" data-count="{{ $photo_count }}"  data-action="{{ route('construction.manager.photo.project.datatable.list',[$project_id]) }}">
                        <thead>
                           <tr>
                              <th>Name</th>
                              <th>Photo</th>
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
@include('field.flash_message.message')
@endsection
