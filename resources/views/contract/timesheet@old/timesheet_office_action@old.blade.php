@extends('layouts.contract.master.master',['layout'=>'timesheet'])

@section('title', 'NEO  Timesheet Upload Office Weekend Approval')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title"> Timesheet Upload Office Weekend Approval</h3>

      </div>

   </div>

</div>

<section class="content timesheet office-approval">

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                     <div class="box-body d-block px-0">

                        @if($check_weekend_s_date == 1 && $check_weekend_e_date == 1)

                        <div class="row office-filter">

                           <div class="col-lg-4">

                              <label for="employee_name">Employee Name</label>

                              @if(!empty($timesheetOffice))

                                 <p class="info">{{ getUserName($timesheetOffice[0]['user_id']) }}</p> 

                              @endif

                           </div>

                           <div class="col-lg-4">

                              <div class="form-group">

                                 <label for="week-commencing">Week Commencing</label>

                                 @php 

                                    $start = \Carbon\Carbon::parse($start)->format('d-m-Y');

                                    $end   = \Carbon\Carbon::parse($end)->format('d-m-Y');

                                 @endphp

                                 <p class="info">{{ $start.' to '.$end }}</p>

                              </div>

                           </div>

                           <div class="col-lg-4">

                              <div class="form-group">

                                 <label for="assigned_to">Assigned To</label>

                                 @if(!empty($timesheetOffice))

                                    <p class="info">{{ (!empty($timesheetOffice) && !empty($timesheetOffice[0]['user'])) ?  $timesheetOffice[0]['user']['name']: '' }}</p> 

                                 @endif

                              </div>

                           </div>

                        </div>

                        @endif

                        <div class="row ms-0 me-0">

                           <table class="table table-bordered table-striped" id="timesheet_office_action_table">

                              <thead class="table-office">

                                 <tr>

                                    <th class="td_wd_6">Day</th>

                                    <th class="td_wd_10">Date</th>

                                    <th class="td_wd_7">Start</th>

                                    <th class="td_wd_7">Break</th>

                                    <th class="td_wd_7">Finish</th>

                                    <th class="td_wd_13">Regular Hours</th>

                                    <th class="td_wd_10">Job Code</th>

                                    <th class="td_wd_15">Hours To Code</th>

                                    <th class="td_wd_13">Unpaid Hours</th>

                                    <th class="td_wd_13">Total Hours</th>

                                 </tr>

                              </thead>

                              @if($timesheetOffice)

                              <tbody id="week_commencing_datatable">

                                    @php 

                                     

                                       $rl_weekend_hours     = $total_weekend_hours = $count = 0;

                                       $unpaid_weekend_hours = $hour_to_code_weekend_hours = 0;

                                       $jobCount             = $total_weekend_grand_hours  = 0;

                                       $breaktime            = $hours_to_code = $job_code = ''

                                    @endphp

                                    @foreach ($timesheetOffice as $key=>$timesheet)

                                       @php 

                                          $jobCount                     =     count($timesheet['hour_to_code']);

                                          $key_date                     =     $timesheet['timesheet_date'];

                                          $job_code                     =    '3070';

                                          $hours_to_code                =    calculation_job_hours($timesheet['start_time'],$timesheet['finish_time']);

                                          $rl_hours                     =    $timesheet['rl_hours'];

                                          $rl_weekend_hours             =    $timesheet['total_weekend_rl_hours'];

                                          $total_weekend_hours          =    $timesheet['total_weekend_hours'];

                                          $total_weekend_grand_hours    +=   $timesheet['total_weekend_hours'];

                                          $unpaid_weekend_hours         =    $timesheet['total_weekend_unpaid_hours'];

                                          $hour_to_code_weekend_hours   =    $timesheet['total_weekend_hour_to_code'];   

                                          

                                          if(isset($timesheet['hour_to_code'][1]['type']) && ($timesheet['hour_to_code'][1]['type'] == 2) && floatval($timesheet['hour_to_code'][1]['hours_to_code']) != 0.0 ){

                                             $total_weekend_grand_hours  = $total_weekend_grand_hours + $timesheet['hour_to_code'][1]['hours_to_code'];

                                             $total_weekend_hours        = $total_weekend_hours + $timesheet['hour_to_code'][1]['hours_to_code'];

                                          }

                                          if(isset($timesheet['hour_to_code'][2]['type']) && ($timesheet['hour_to_code'][2]['type'] == 3) && floatval($timesheet['hour_to_code'][2]['hours_to_code']) != 0.0 ){

                                             $total_weekend_grand_hours  = $total_weekend_grand_hours + $timesheet['hour_to_code'][2]['hours_to_code'];

                                             $total_weekend_hours        = $total_weekend_hours + $timesheet['hour_to_code'][2]['hours_to_code'];

                                          }





                                       @endphp

                                      

                                       <tr>

                                          <td>{{ $timesheet['day'] }}</td>

                                          <td>{{ \Carbon\Carbon::parse($timesheet['timesheet_date'])->format('d-m-Y') }}</td>

                                          <td class="filled"><input type="text" name="timesheet[{{ $key_date }}][start]" id="start_time_{{ $key_date }}" class="form-control start_time" required value="@isset($timesheet['start_time']){{ $timesheet['start_time'] }}@endisset" /></td>

                                          <td class="filled"><input type="text" name="timesheet[{{$key_date}}][break]" id="break_time_{{ $key_date }}"  value="@isset($timesheet['break_time']){{ $timesheet['break_time'] }}@endisset" class="form-control break_time" required oninput="if (parseFloat(this.value) > 8 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5"  /></td>

                                          <td class="filled"><input type="text" name="timesheet[{{$key_date}}][finish]" id="finish_time_{{ $key_date }}" class="form-control finish_time" required value="@isset($timesheet['finish_time']){{ $timesheet['finish_time'] }}@endisset" /></td>

                                          <td class="filled">

                                             <span class="regular_hour"> {{ $rl_hours }}</span>

                                             <input type="hidden" name="timesheet[{{$key_date}}][regular_hour]" id="regular_hour_{{$key_date}}" value="{{ $rl_hours }}" />

                                          </td>

                                          <td class="dropdown-cell job-code filled"> 

                                             <span class="dropdown-toggle job-code action-tooltip d-none" data-toggle="tooltip" data-placement="top" title="Add Job Code"> <i class="fa fa-plus dropdown-toggle-icon job-code"></i></span>

                                             <div class="job_code_section"> <input type="text" name="timesheet[{{$key_date}}][job_code]" required value="@isset($timesheet['hour_to_code'][0]['job_code']){{ $timesheet['hour_to_code'][0]['job_code'] }}@endisset" data-key="{{$key}}" class="form-control mb-1" /> </div>

                                             <div class="job_code_section add-more"></div>

                                          </td>

                                          

                                          <td class="dropdown-cell filled">

                                             <span class="dropdown-toggle action-tooltip d-none" data-toggle="tooltip" data-placement="top" title="Add Hour Code"> <i class="fa fa-plus dropdown-toggle-icon"></i></span>

                                             <ul class="dropdown-menu">

                                             <li class="al" data-key="{{$key_date}}">AL</li>

                                             <li class="sl" data-key="{{$key_date}}">SL</li>

                                             {{-- <li class="ohm" data-key="{{$key}}">OHM</li>

                                             <li class="ohr" data-key="{{$key}}">OHR</li>

                                             <li class="lwp" data-key="{{$key}}">LWP</li> --}}

                                             </ul>

                                             <div class="project_hour">

                                                <div class="project-hour-section">

                                                   <input type="text" name="timesheet[{{$key_date}}][hours_to_code][hc][]" value="{{ $hours_to_code }}" required oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_project_{{$key}}" data-pcode="p{{$key}}" class="form-control hours_to_code project_hour" />

                                                   <input type="hidden" name="timesheet[{{$key_date}}][hours_to_code][id]" value="{{ $timesheet['hour_to_code'][0]['id'] }}" />

                                                </div>

                                             </div>

                                             <div class="hours_to_code">

                                                @if(isset($timesheet['hour_to_code'][1]['type']) && ($timesheet['hour_to_code'][1]['type'] == 2) && floatval($timesheet['hour_to_code'][1]['hours_to_code']) != 0.0 )

                                                   <div class="al_code code-heading">

                                                      <div class="code_name mb-1">AL</div>

                                                      <div class="code_input mb-1">

                                                         <input type="text" name="timesheet[{{$key_date}}][hours_to_code][al]" required value="{{ $timesheet['hour_to_code'][1]['hours_to_code'] }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_{{$key}}_al" data-code="al" class="form-control hour_code" />

                                                         <input type="hidden" name="timesheet[{{$key_date}}][hours_to_code][al_id]" value="{{ $timesheet['hour_to_code'][1]['id'] }}" />



                                                      </div>

                                                   </div>

                                                @endif

                                                @if(isset($timesheet['hour_to_code'][2]['type']) && ($timesheet['hour_to_code'][2]['type'] == 3) && floatval($timesheet['hour_to_code'][2]['hours_to_code']) != 0.0 )                                                   

                                                <div class="sl_code code-heading">

                                                      <div class="code_name mb-1">SL</div>

                                                      <div class="code_input mb-1">

                                                         <input type="text" name="timesheet[{{$key_date}}][hours_to_code][sl]" required value="{{ $timesheet['hour_to_code'][2]['hours_to_code'] }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_{{$key}}_al" data-code="al" class="form-control hour_code" />

                                                         <input type="hidden" name="timesheet[{{$key_date}}][hours_to_code][sl_id]" value="{{ $timesheet['hour_to_code'][2]['id'] }}" />

                                                      </div>

                                                   </div>

                                                @endif

                                             </div>

                                          </td>

                                          <td class="filled"><input type="text" name="timesheet[{{$key_date}}][unpaid_hours]" required class="form-control unpaid_hours" value="@if(empty($timesheet['unpaid_hours']) || floatval($timesheet['unpaid_hours']) === 0.0)@else{{ $timesheet['unpaid_hours'] }}@endif" oninput="if (parseFloat(this.value) > 10 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5"  /></td>

                                          <td class="filled">

                                             <span class="total_hours_text @if($total_weekend_hours > 9) extra_hours @endif">{{ number_format($total_weekend_hours,2) }}</span>

                                             <input type="hidden" name="timesheet[{{$key_date}}][timesheet_id]" id="timesheet_id_{{$key_date}}"  value="@isset($timesheet['id']){{ $timesheet['tid'] }}@endisset" />

                                          </td>

                                       </tr>

                        

                                       @if($jobCount > 1)

                                       @isset($timesheet[0]['jobs'][0])

                                          @php unset($timesheet[0]['jobs'][0]) @endphp

                                          @foreach ($timesheet[0]['jobs'] as $job)

                                             @php

                                                $breaktime              =    calculation_job_break_time($job['job_on_break'],$job['job_off_break']);

                                                $hours_to_code          =    calculation_job_hours($job['job_start_time'],$job['job_finish_time']);

                                                $job_code               =   '3070'.$job['id'];

                                             @endphp

                                             <tr>

                                                <td></td>

                                                <td></td>

                                                <td class="filled"><p class="info"> {{ $job['job_start_time']}} </p></td>

                                                <td class="filled"><p class="info"> {{ $breaktime }} </p></td>

                                                <td class="filled"><p class="info"> {{ $job['job_finish_time']}} </p></td>

                                                <td></td>

                                                <td class="filled"><p class="info">{{ $job_code }}</p></td>

                                                <td class="filled"><p class="info">{{ $hours_to_code }}</p>

                                                   <input type="hidden" name ="timesheet[{{$key}}][hours_to_code][hc][]" value="{{ $hours_to_code }}" />

                                                </td>

                                                <td></td>

                                                <td></td>

                                             </tr>

                                                

                                             @endforeach

                                       @endisset

                                         

                                       @endif

                        

                                       @php $count++; @endphp

                                    @endforeach

                                 <tr>

                                    <td class="empty-cell"></td>

                                    <td class="empty-cell"></td>

                                    <td class="empty-cell"></td>

                        

                                    <td colspan="2" class="total_week_hour"> Total Week Hours</td>

                                    <td>{{ $rl_weekend_hours }}</td>

                                    <td></td>

                                    <td>@if($hour_to_code_weekend_hours > 0) {{ number_format($hour_to_code_weekend_hours,2) }} @endif</td>

                                    <td>@if($unpaid_weekend_hours > 0) {{ number_format($unpaid_weekend_hours,2) }} @endif</td>

                                    <td>@if($total_weekend_grand_hours > 0) {{ number_format($total_weekend_grand_hours,2) }} @endif</td>

                                 </tr>

                              </tbody>

                              @else

                              <tbody id="empty_week_commencing_datatable">

                                 <tr><td colspan="10" class="text-center">No Record Found.Please select week Commencing</td></tr>

                              </tbody>

                              @endif

                           

                           </table>

                        </div>



                        @php 

                           $fileName   = 'timesheet/media/office/'.$id.'/'.$timesheet['signature'];

                           $url        = Storage::url($fileName); 

                        @endphp

                        <div class="row ms-2" id="submit_office_form">

                          

                          <div class="col-lg-12 manager_signature">

                           <label for="manager_signature" class="float-start"><strong>Signature</strong></label>

                               <div class="manager_signature_src">

                                  <img src="{{ $url }}" alt="User Signature" >

                               </div>

                          </div>

                          

                        </div>

                        <form method="post" action="{{ route('contract.timesheet.office.weekend.save.approval',[$id,$start,$end]) }}" name="timesheet_weekend_approval_frm" id="timesheet_weekend_approval_frm" enctype="multipart/form-data">

                           @csrf

                           <div class="row mt-3">

                              <div class="col-md-4">

                                 <div class="form-group">

                                    <label for="approval_date">Date <span class="danger">*</span></label>

                                    <input type="text" name="approval_date" id="approval_date" class="form-control" placeholder="Date"/>

                                 </div>

                                 @if ($errors->has('approval_date'))

                                    <span class="text-danger error">{{ $errors->first('approval_date') }}</span>

                                 @endif

                              </div>

                              <div class="col-md-4">

                                 <div class="form-group">

                                    <label for="approval_by">Approved By <span class="danger">*</span></label>

                                     <select name="approval_by" id="approval_by" class="form-select">

                                        <option value="">Select</option>

                                        @if($administators)

                                          @foreach ($administators as $user)

                                             <option value="{{ $user->id }}">{{ $user->name }}</option>

                                          @endforeach

                                        @endif

                                     </select>

                                 </div>

                                 @if ($errors->has('approval_by'))

                                    <span class="text-danger error">{{ $errors->first('approval_by') }}</span>

                                 @endif

                              </div>

                              <div class="col-md-4 user_signature">

                                 <div class="form-group mb-0">

                                    <label for="upload_signature">Upload Signature <span class="danger">*</span></label>

                                    <input type="file" name="user_signature" id="user_signature" class="form-control" />

                                 </div>

                                 <label id="user_signature-error" class="error" for="user_signature"></label>

                                 @if ($errors->has('user_signature'))

                                    <span class="text-danger error">{{ $errors->first('user_signature') }}</span>

                                 @endif

                              </div>

                             

                           </div>

                           <div class="row mt-3">

                              <div class="col-md-12">

                                 <div class="form-group mb-0">

                                    <label for="comment">Comment <span class="danger">*</span></label>

                                    <textarea name="message" id="message" class="form-control textarea" rows="5"></textarea>

                                 </div>

                                 @if ($errors->has('message'))

                                    <span class="text-danger error">{{ $errors->first('message') }}</span>

                                 @endif

                                 <label id="message-error" class="error" for="message"></label>

                              </div>

                           </div>

                        

                           <div class="row mt-3 float-end action-btn">

                              <div class="form-group">

                                 <a href="{{ route('contract.office.timesheet.list') }}" class="btn btn-primary"> Back </a>

                                 <input type="submit" name="submit" id="submit" value="SUBMIT TO PAYROLL" class="btn btn-primary" />

                              </div>

                           </div>

                        </form>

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