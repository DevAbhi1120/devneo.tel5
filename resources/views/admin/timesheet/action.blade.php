@extends('layouts.admin.master.master',['layout'=>'timesheet'])

@section('title', 'NEO Action Timesheet Upload')

@section('content')

<div class="content-header create leave">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Action Timesheet Upload</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.timesheet.list.index') }}"><i

                     class="fa fa-file-text"></i> Timesheet Upload List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Action Timesheet Upload</li>

               </ol>

            </nav>

         </div>

      </div>

   </div>

</div>

<section class="content create-timesheet">

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <div class="box-body">

                     <div class="row">

                        <div class="col-md-7">

                           <div class="row mb-1">

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="employee_name">Employee Name</label>

                                    <p class="info">{{ getUserName($timesheet->user_id) }}</p>

                                 </div>

                              </div>

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="assigned_to">Assigned to </label>

                                    <p class="info">{{ (!empty($timesheet) && !empty($timesheet->user)) ?  $timesheet->user->name: '' }}</p>

                                 </div>

                              </div>

                           </div>

                           

                           <div class="row mb-1">

                              <div class="col-12">

                                 <div class="form-group">

                                    <label for="job_timesheet">Job timesheet</label>

                                    @if(!empty($timesheet->jobs))

                                       <div class="info">

                                       <span class="d-flex">

                                          <ul class="select2-selection__rendered">

                                             @foreach ($timesheet->jobs as $item)

                                                <li class="select2-selection__choice" title="Job {{ $item->job_id }}">

                                                <span class="select2-selection__choice__remove" role="presentation"></span>Job {{ $item->job_id }}

                                                </li>

                                             @endforeach

                                          </ul>

                                       </span>

                                       </div>

                                    @endif

                                 </div>

                              </div>

                           </div>

                           

                           @if(!empty($timesheet->jobs))

                           <div class="row mb-1" id="job_sheet_list">

                              <div class="col-12">

                                 <table class="table table-striped table-bordered">

                                    <thead>

                                       <tr>

                                          <th>#</th>

                                          <th>Date</th>

                                          <th>Start Time</th>

                                          <th>ON Break</th>

                                          <th>OFF Break</th>

                                          <th>Finish Time</th>

                                       </tr>

                                    </thead>

                                    <tbody>

                                       @foreach ($timesheet->jobs as $item)

                          

                                          <tr>

                                             <td>Job {{ $item->job_id }}</td>

                                             <td>{{ \Carbon\Carbon::parse($item->job_start_date)->format('d-m-Y')}}</td>

                                             <td>{{ \Carbon\Carbon::createFromFormat('H:i', $item->job_start_time)->format('g:i A') }}</td>

                                             @if($item->job_on_break == 1)

                                                @php

                                                   $carbonTime = \Carbon\Carbon::createFromFormat('H:i', $item->job_start_time)->addHour();

                                                   $job_on_break = $carbonTime->format('H:i');

                                                   $job_off_break = $carbonTime->addHour()->format('H:i');

                                                @endphp

                                                   <td>{{ \Carbon\Carbon::createFromFormat('H:i', $job_on_break)->format('g:i A') }}</td>

                                                   <td>{{ \Carbon\Carbon::createFromFormat('H:i', $job_off_break)->format('g:i A') }}</td>

                                                @else

                                                @if(is_numeric($item->job_on_break))

                                                @if (strpos((string)$item->job_on_break, '.') === 0) 

                                                 @php 

                                                   $job_on_break = $item->job_on_break * 100;

                                                   $job_on_break = $job_on_break.':00';

                                                 @endphp

                                               @else

                                                @php $job_on_break   =  $item->job_on_break.':00';@endphp

                                               @endif

                                             @else

                                                @php $job_on_break   =  $item->job_on_break;@endphp

                                             @endif

   

                                             @if(is_numeric($item->job_off_break))

                                             @if (strpos((string)$item->job_off_break, '.') === 0) 

                                                 @php 

                                                   $job_off_break = $item->job_off_break * 100;

                                                   $job_off_break = $job_off_break.':00';

                                                 @endphp

                                               @else

                                                @php $job_off_break   =  $item->job_off_break.':00';@endphp

                                                @endif

                                             @else

                                               @php $job_off_break    =  $item->job_off_break;@endphp

                                             @endif

   

                                            

   

                                                <td>{{ \Carbon\Carbon::createFromFormat('H:i', $job_on_break)->format('g:i A') }}</td>

                                                <td>{{ \Carbon\Carbon::createFromFormat('H:i', $job_off_break)->format('g:i A') }}</td>

                                                @endif

                                             <td>{{ \Carbon\Carbon::createFromFormat('H:i', $item->job_finish_time)->format('g:i A') }}</td>

                                          </tr>

                                       @endforeach

                                       

                                      

                                    </tbody>

                                 </table>

                              </div>

                           </div>

                           @endif

                           <div class="row mb-1">

                              <div class="box-header">

                                 <h4 class="box-title">Daily Summary</h4>

                              </div>

                              <div class="col-12 mt-2">

                                 <table class="table table-striped table-bordered" id="project-daily-summary">

                                    <thead>

                                       <tr>

                                          <th>Project No</th>

                                          <th>Regular Hours</th>

                                          <th>Project Code</th>

                                          <th>SL Hours</th>

                                          <th>AL Hours</th>

                                          <th>Unpaid Hours</th>

                                          <th>Total Hours</th>

                                       </tr>

                                    </thead>

                                    <tbody class="action-daily-summary">



                                       @if($projects)

                                       @php 

                                          $rl_hours = $sl_hours = $al_hours = $unpaid_hours = $total_hours = $pid ='';

                                       @endphp

                                          @foreach($projects as $project)

                                          @if ($timesheet->daily_summary()->exists())

                                             @php 

                                                $summary       = \App\Http\Traits\TimesheetTrait::getDailySummary($timesheet->id,$project->id);

                                                $rl_hours      = $summary->rl_hours;

                                                $sl_hours      = $summary->sl_hours;

                                                $al_hours      = $summary->al_hours;

                                                $unpaid_hours  = $summary->unpaid_hours;

                                                $total_hours   = $summary->total_hours;

                                                $pid           = $summary->project_id;

                                                if (substr($rl_hours, -3) === '.00') {

                                                   $rl_hours = (int) substr($rl_hours, 0, -3);

                                                }else{

                                                   $rl_hours  = $summary->rl_hours;

                                                }



                                                if (substr($sl_hours, -3) === '.00') {

                                                   $sl_hours = (int) substr($sl_hours, 0, -3);

                                                }else{

                                                   $sl_hours  = $summary->sl_hours;

                                                }



                                                if (substr($al_hours, -3) === '.00') {

                                                   $al_hours = (int) substr($al_hours, 0, -3);

                                                }else{

                                                   $al_hours  = $summary->al_hours;

                                                }



                                                if (substr($unpaid_hours, -3) === '.00') {

                                                   $unpaid_hours = (int) substr($unpaid_hours, 0, -3);

                                                }else{

                                                   $unpaid_hours  = $summary->unpaid_hours;

                                                }

                                                if (substr($total_hours, -3) === '.00') {

                                                   $total_hours = (int) substr($total_hours, 0, -3);

                                                }else{

                                                   $total_hours  = $summary->total_hours;

                                                }

                                                

                                             @endphp

                                          @endif

                                             <tr>

                                                <td>{{ ($project->project_region == 1 ? 'Metro':'Regional' ) }}</td>

                                                <td><p class="info">{{ $rl_hours }}</p></td>

                                                <td>

                                                   <p class="info">{{ $project->project_number }}</p>

                                                </td>

                                                <td>

                                                   <p class="info">{{ ($sl_hours > 0 ? $sl_hours:'')  }}</p>

                                                </td>

                                                <td>

                                                   <p class="info">{{ ($al_hours > 0 ? $al_hours:'')  }}</p>

                                                </td>

                                                <td>

                                                   <p class="info">{{ ($unpaid_hours > 0 ? $unpaid_hours:'')  }}</p>

                                                </td>

                                                <td>

                                                   <p class="info">{{ ($total_hours > 0 ? $total_hours:'')  }}</p>

                                                </td>

                                             </tr>

                                          @endforeach

                                       @endif

                                       

                                    </tbody>

                                 </table>

                              </div>

                           </div>

                           <div class="row mb-3">

                              <div class="form-group claim-section">

                                 <label for="claims">Claims</label>

                                 

                                    <div class="travel_allowance">

                                       @if($timesheet->travel_allowance == 1)

                                          <span class="confirm-travel-allowance">

                                             <i class="fa fa-check"></i>

                                          </span>

                                       @endif

                                       <label for="travel_allowance">Travel Allowance</label>

                                    </div>

                                 

                                 

                                 <div class="lafa_allowance">

                                    @if($timesheet->lafa_allowance == 1)

                                       <span class="confirm-lafa-allowance">

                                          <i class="fa fa-check"></i>

                                       </span>    

                                    @endif                                

                                    <label for="lafa_allowance">Lafa Allowance</label>

                                 </div>

                              </div>

                           </div>

                           <div class="row mt-3 mb-1">

                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <span class="confirm-timesheet">

                                       <i class="fa fa-check"></i>

                                    </span>

                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.</label>

                                 </div>

                              </div>

                              

                           </div>

                        </div>

                        <div class="col-md-5">

                           <form name="action-timesheet" id="action-timesheet" method="post" action ="{{ route('admin.timesheet.user.insert.action',[$timesheet->id]) }}" enctype="multipart/form-data">

                              @csrf

                              <div class="row mb-1">

                                 <div class="col-lg-12">

                                    <div class="form-group">

                                       <label for="approved_by">Approved By</label>

                                       <p class="info">{{ (!empty($timesheet) && !empty($timesheet->user)) ?  $timesheet->user->name: '' }}</p>

                                    </div>

                                 </div>

                              </div>

                              <div class="row mb-1">

                                 <div class="col-lg-12">

                                    <div class="form-group">

                                       <label for="approved_date">Date <span class="danger">*</span></label>

                                       <input type="text" name="approved_date" id="approved_date" value="" class="form-control flatpickr" />

                                    </div>

                                    @if ($errors->has('approved_date'))

                                       <span class="text-danger error">{{ $errors->first('approved_date') }}</span>

                                    @endif

                                 </div>

                              </div>

                              <div class="row mb-1">

                                 <div class="col-lg-12">

                                    <div class="form-group">

                                       <label for="comment">Comment </label>

                                       <textarea class="form-control textarea" name="comment" id="comment" rows="4"></textarea>

                                    </div>

                                 </div>

                              </div>

                              <div class="row user_signature mb-3">

                                 <div class="col-lg-12">

                                    <div class="form-group">

                                       <label for="user_signature" class="mb-2">Signature <span class="danger">*</span></label>

                                       <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />

                                       <label id="user_signature-error" class="error" for="user_signature"></label>

                                    </div>

                                    @if ($errors->has('user_signature'))

                                       <span class="text-danger error">{{ $errors->first('user_signature') }}</span>

                                    @endif

                                 </div>

                              </div>

                            <div class="row ">

                              <div class="form-group text-center">

                                <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT TO PAYROLL">

                                <input type="submit" class="btn btn-secondary" name="save_draft" value="SAVE DRAFT">

                              </div>

                            </div>

                           </form>

                        </div>

                     </div>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </div>

</section>

@endsection