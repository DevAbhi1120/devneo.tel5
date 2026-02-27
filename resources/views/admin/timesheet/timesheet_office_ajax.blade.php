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
      @if($timesheetdata)
      <tbody id="week_commencing_datatable">
            @php 
               $timesheetdata        = json_decode($timesheetdata,true);
               $rl_weekend_hours     = $total_weekend_hours = $count = 0;
               $unpaid_weekend_hours = $hour_to_code_weekend_hours = 0;
               $jobCount             = 0;
               $breaktime            = $hours_to_code = $job_code = ''
            @endphp
            @foreach ($timesheetdata as $key=>$timesheet)

               @php 
                  $total_hours                  =    calculation_total_hours($timesheet);
                  $hour_to_code_hours           =    calculation_hour_to_code_hours($timesheet);
                  if(isset($timesheet[0]) && !empty($timesheet[0])){
                    // dd('333',$timesheet[0]['jobs'][0]['job_start_time']);
                     $jobCount                     =    count($timesheet[0]['jobs']);
                     $breaktime                    =    calculation_job_break_time($timesheet[0]['jobs'][0]['job_on_break'],$timesheet[0]['jobs'][0]['job_off_break']);
                     $hours_to_code                =    calculation_job_hours($timesheet[0]['jobs'][0]['job_start_time'],$timesheet[0]['jobs'][0]['job_finish_time']);
                     $b_time                       =    convert_break_time($breaktime);
                     $hours_to_code                =    MinusBreakTime($hours_to_code,$b_time);
                     $job_code                     =    '3070'.$timesheet[0]['jobs'][0]['id'];
                     $rl_hours                     =    $timesheet[0]['rl_hours'];
                     $rl_weekend_hours             +=   $timesheet[0]['rl_hours'];

                     $total_hours                  =    MinusBreakTime($total_hours);

                     $total_weekend_hours          +=   $total_hours;
                     $unpaid_weekend_hours         +=   $timesheet[0]['unpaid_hours'];
                    // $hour_to_code_weekend_hours   +=   $hour_to_code_hours;
                    $hour_to_code_weekend_hours  +=     $hours_to_code;

                  }else{
                     $rl_hours                     =     9;
                     $rl_weekend_hours             +=    $rl_hours;
                     $breaktime                    =     '';
                     $job_code                     =     '';
                     $hours_to_code                =     '';
                  }

                 
               @endphp
              
               <tr>
                  <td>{{ strtoupper(date('D', strtotime($key))) }}</td>
                  <td>{{ $key }}</td>
                  
                     @if($jobCount > 1)
                        <td @if(isset($timesheet[0]['jobs'][0]['job_start_time'])) class="filled" @endif><input type="text" name="timesheet[{{$key}}][start]" id="start_time_{{ $key }}" class="form-control start_time" required value="{{ $timesheet[0]['jobs'][0]['job_start_time'] ?? '' }}" /></td>
                        <td @if(isset($breaktime) && !empty($breaktime)) class="filled" @endif><input type="text" name="timesheet[{{$key}}][break]" id="break_time_{{ $key }}" class="form-control break_time" required value="{{ $breaktime }}" oninput="if (parseFloat(this.value) > 8 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5"  /></td>
                        <td @if(isset($timesheet[0]['jobs'][0]['job_finish_time'])) class="filled" @endif><input type="text" name="timesheet[{{$key}}][finish]" id="finish_time_{{ $key }}" class="form-control finish_time" required value="{{ $timesheet[0]['jobs'][0]['job_finish_time'] ?? '' }}"  /></td>
                     @else
                    
                     <td @if(isset($timesheet[0]['jobs'][0]['job_start_time'])) class="filled" @endif>
                        <input type="text" name="timesheet[{{ $key }}][start]" id="start_time_{{ $key }}" class="form-control start_time" required value="@isset($timesheet[0]['jobs'][0]['job_start_time']){{ $timesheet[0]['jobs'][0]['job_start_time'] }}@endisset" />
                      </td>
                        <td @if(isset($breaktime) && !empty($breaktime)) class="filled" @endif><input type="text" name="timesheet[{{$key}}][break]" id="break_time_{{ $key }}"  value="@isset($breaktime){{ $breaktime }}@endisset" class="form-control break_time" required oninput="if (parseFloat(this.value) > 8 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5"  /></td>
                        <td @if(isset($timesheet[0]['jobs'][0]['job_finish_time'])) class="filled" @endif><input type="text" name="timesheet[{{$key}}][finish]" id="finish_time_{{ $key }}" class="form-control finish_time" required value="@isset($timesheet[0]['jobs'][0]['job_finish_time']){{ $timesheet[0]['jobs'][0]['job_finish_time'] }}@endisset" /></td>
                     @endif
                  <td>
                     <span class="regular_hour"> {{ $rl_hours }}</span>
                     <input type="hidden" name="timesheet[{{$key}}][regular_hour]" id="regular_hour_{{$key}}" value="{{ $rl_hours }}" />
                  </td>
                  <td class="dropdown-cell job-code @if(isset($job_code) && !empty($job_code)) filled @endif"> 
                     <span class="dropdown-toggle job-code action-tooltip" data-toggle="tooltip" data-placement="top" title="Add Job Code"> <i class="fa fa-plus dropdown-toggle-icon job-code"></i></span>
                     <div class="job_code_section"> <input type="text" name="timesheet[{{$key}}][job_code]" required value="{{ $job_code }}" data-key="{{$key}}" class="form-control mb-1" /> </div>
                     <div class="job_code_section add-more"></div>
                  </td>
                  
                  <td class="dropdown-cell @if(isset($hours_to_code) && !empty($hours_to_code)) filled @endif">
                     <span class="dropdown-toggle action-tooltip" data-toggle="tooltip" data-placement="top" title="Add Hour Code"> <i class="fa fa-plus dropdown-toggle-icon"></i></span>
                     <ul class="dropdown-menu">
                     <li class="al @isset($timesheet[0]['al_hours'])  disabled @endisset"  data-key="{{$key}}">AL</li>
                     <li class="sl @isset($timesheet[0]['sl_hours'])  disabled @endisset"  data-key="{{$key}}">SL</li>
                     {{-- <li class="ohm" data-key="{{$key}}">OHM</li>
                     <li class="ohr" data-key="{{$key}}">OHR</li>
                     <li class="lwp" data-key="{{$key}}">LWP</li> --}}
                     </ul>
                     <div class="project_hour">
                        <div class="project-hour-section">
                           <input type="text" name="timesheet[{{$key}}][hours_to_code][hc][]" value="{{ $hours_to_code }}" required oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_project_{{$key}}" data-pcode="p{{$key}}" class="form-control hours_to_code project_hour" />
                        </div>
                     </div>
                     <div class="hours_to_code">
                        @if(isset($timesheet[0]['al_hours']) && !empty($timesheet[0]['al_hours']) && floatval($timesheet[0]['al_hours']) != 0.0 )
                           <div class="al_code code-heading">
                              <div class="code_name mb-1">AL</div>
                              <div class="code_input mb-1">
                                 <input type="text" name="timesheet[{{$key}}][hours_to_code][al]" required value="{{ $timesheet[0]['al_hours'] }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_{{$key}}_al" data-code="al" class="form-control hour_code" />
                              </div>
                           </div>
                        @endif
                        @if(isset($timesheet[0]['sl_hours']) && !empty($timesheet[0]['sl_hours']) && floatval($timesheet[0]['sl_hours']) != 0.0 )
                           <div class="sl_code code-heading">
                              <div class="code_name mb-1">SL</div>
                              <div class="code_input mb-1">
                                 <input type="text" name="timesheet[{{$key}}][hours_to_code][sl]" required value="{{ $timesheet[0]['sl_hours'] }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" id="timesheet_{{$key}}_al" data-code="al" class="form-control hour_code" />
                              </div>
                           </div>
                        @endif
                     </div>
                  </td>
                  <td @if(!empty($hours_to_code)) class="filled" @endif><input type="text" name="timesheet[{{$key}}][unpaid_hours]"  class="form-control unpaid_hours" value="@if(empty($timesheet[0]['unpaid_hours']) || floatval($timesheet[0]['unpaid_hours']) === 0.0)@else{{ $timesheet[0]['unpaid_hours'] }}@endif" oninput="if (parseFloat(this.value) > 10 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5"  /></td>
                  <td>
                     <span class="total_hours_text @if($total_hours > 9) extra_hours @endif">{{ $total_hours }}</span>
                     <input type="hidden" name="timesheet[{{$key}}][timesheet_id]" id="timesheet_id_{{$key}}"  value="@isset($timesheet[0]['id']){{ $timesheet[0]['tid'] }}@endisset" />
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
            <td>@if($hour_to_code_weekend_hours > 0) {{ $hour_to_code_weekend_hours }} @endif</td>
            <td>@if($unpaid_weekend_hours > 0) {{ $unpaid_weekend_hours }} @endif</td>
            <td>@if($total_weekend_hours > 0) {{ $total_weekend_hours }} @endif</td>
         </tr>
      </tbody>
      @else
      <tbody id="empty_week_commencing_datatable">
         <tr><td colspan="10" class="text-center">No Record Found.Please select week Commencing</td></tr>
      </tbody>
      @endif
   
   </table>
</div>
<div class="row ms-2" id="submit_office_form">
   <div class="col-lg-4">
      <div class="form-group"> <input type="submit" class="btn btn-secondary" name="save_draft" value="SAVE DRAFT"> </div>
  </div>
  <div class="col-lg-4 manager_signature">
      <div class="form-group"> <input type="file" name="manager_signature" id="manager_signature" class="form-control" value="" /> <label id="manager_signature-error" class="error" for="manager_signature"></label></div>
  </div>
  <div class="col-lg-4">
      <div class="form-group"><input type="submit" class="btn btn-primary" name="submit" value="SUBMIT FOR APPROVAL"> </div>
  </div>
</div>
