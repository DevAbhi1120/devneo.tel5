@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Daily Diary Entry')
@section('content')
<style type="text/css">
   a.btn.btn-sm.btn-secondary {
      background: #616362 !important;
      color: #fff !important;
   }
</style>
<div class="content-header">
   <div class="diary-button">
      <div class="float-start">
         <h3 class="page-title">Daily Diary Entry List</h3>
      </div>
      <div class="float-end">
         <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
         <a href="{{ route('admin.diary.add') }}" class="btn btn-primary text-uppercase"><i
               class="fa fa-plus-circle" style="margin-right: 5px;"></i></i>Add New Diary</a>
      </div>
   </div>
</div>
<section class="content diary">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <div class="row m-0">
                        <table class="table table-striped table-bordered" id="diary_list" data-count="{{ $count }}" data-action="{{ route('admin.diary.datatable') }}">
                           <thead>
                              <tr>
                                 <th>Diary Date</th>
                                 <th>Assigned To</th>
                                 <th>Status</th>
                                 <th>Project Name</th>
                                 <th>Project Number</th>
                                 <th>Action</th>
                                 <th>Submit to Diary</th>
                              </tr>
                           </thead>
                        </table>
                     </div>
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