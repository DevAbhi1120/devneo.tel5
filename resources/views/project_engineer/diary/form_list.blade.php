@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<div class="content-header">
    <div class="d-flex align-items-center">
       <div class="me-auto">
          <h3 class="page-title">Daily Forms</h3>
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
                 <table class="table table-responsive" data-count="" id="">
                    <thead class="table-light">
                     <tr>
                       <th>S.No.</th>
                       <th>Diary Id</th>
                       <th>Diary Date</th>
                       <th>Visitor Name</th>
                       <th>Visitor Organisation</th>
                       <th>Visitor In</th>
                       <th>Visitor Out</th>
                       <th>submitted By</th>
                       <th>No. of Personals</th>
                       {{-- <th>Action</th> --}}
                     </tr>
                    </thead>
                    <tbody>
                        @php
                            $i=1;
                        @endphp
                        @foreach ($all_forms as $value)
                        <?php
                          $visitorData = $value->daily_form_visitors;
                        ?>
                        <tr>
                            <td>{{ $i++ }}</td>
                            <th>{{ $value->diary_id}}</th>
                            <td>{{ $value->diary_date}}</td>
                            <td>{{ isset($visitorData) && isset($visitorData[0]) && $visitorData[0] ? $visitorData[0]->visitor_name : '' }}</td>
                            <td>{{ isset($visitorData) && isset($visitorData[0]) && $visitorData[0]->visitor_organisation ? $visitorData[0]->visitor_organisation : '' }}</td>
                            <td>{{ isset($visitorData) && isset($visitorData[0]) && $visitorData[0]->time_in ? $visitorData[0]->time_in : '' }}</td>
                            <td>{{ isset($visitorData) && isset($visitorData[0]) && $visitorData[0]->time_out ? $visitorData[0]->time_out : '' }}</td>
                            <td>{{ $value->submitted_by }}</td>
                            <td>{{ $value->number_of_personals }}</td>

                        </tr>
                        @endforeach

                    </tbody>
                </table>
               </div>
             </div>
           </div>
         </div>
       </div>
     </div>
     <div class="row">
       <div class="form-group d-flex align-items-center justify-content-center">
          <a class="btn btn-primary back-btn" href="{{ route('project.engineer.diary.list') }}">Back</a>
       </div>
    </div>
 </section>
@endsection
@section('flash')
@include('project_engineer.flash_message.message')
@endsection
