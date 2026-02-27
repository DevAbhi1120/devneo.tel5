@extends('layouts.admin.master.master',['layout'=>'diary'])

@section('title', 'NEO Daily Diary Entry')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title">Daily Labour {{ ($type ==1) ? "NEO":"HIRE" }} Diary List</h3>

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

                <table class="table table-responsive" data-count="{{ $count }}" data-action="{{ route('admin.diary.labour.datatable.list',[$type,$uid]) }}" id="labour_diary_list_table">

                   <thead class="table-light">

                    <tr>

                      <th>S.No.</th>

                      <th>Diary Date</th>

                      <th>submitted By</th>

                      <th>Status</th>

                      <th>Action</th>

                    </tr>

                   </thead>

                   <tbody>

               </table>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

    <div class="row">

      <div class="form-group d-flex align-items-center justify-content-center">

         <a class="btn btn-primary back-btn" href="{{ route('admin.diary.list') }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>

      </div>

   </div>

</section>

@endsection

@section('flash')

@include('admin.flash_message.message')

@endsection