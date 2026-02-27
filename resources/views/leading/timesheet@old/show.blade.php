@php
    use Carbon\Carbon;
@endphp

@extends('layouts.leading.master.master',['layout'=>'timesheet'])

@section('title', 'NEO Show Timesheet Upload')

@section('content')

<div class="content-header create leave">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Show Timesheet Upload</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('leading.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('leading.dashboard') }}"><i

                     class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('leading.timesheet.list.index') }}"><i

                     class="fa fa-file-text"></i> Timesheet Upload List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Show Timesheet Upload</li>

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

                        <div class="col-12">

                           <div class="row mb-1">

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="employee_name">Employee Name</label>

                                    <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ getUserName($timesheet->user_id) }}" readonly />

                                 </div>

                              </div>

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="assigned_to">Assigned to <span class="danger">*</span></label>

                                    <select name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Manager" style="width: 100%;" tabindex="-1" aria-hidden="true" disabled>

                                       <option value="">Select Manager</option>

                                       @if($project_managers)

                                          @foreach($project_managers as $manager)

                                             <option value="{{ $manager->id }}" @if($timesheet->assigned_to ==$manager->id ) selected @endif>{{ $manager->name }}</option>

                                          @endforeach

                                       @endif

                                    </select>

                                    <label id="assigned_to-error" class="error" for="assigned_to"></label>

                                      @if ($errors->has('assigned_to'))

                                        <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>

                                      @endif

                                 </div>

                              </div>

                           </div>

                         
                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="timesheet_date">Date of Timesheet<span class="danger">*</span></label>
                                        <input type="text" name="timesheet_date" id="timesheet_date" class="form-control" placeholder="Date of Timesheet" value="{{ $timesheet->timesheet_date ? Carbon::parse($timesheet->timesheet_date)->format('d-m-Y') : '' }}" disabled />
                                    </div>
                                    @if ($errors->has('timesheet_date'))
                                        <span class="text-danger error">{{ $errors->first('timesheet_date') }}</span>
                                    @endif
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="status">Update Approval</label>
                                        <select name="status" id="status" data-job="edit" class="form-select select2" disabled>
                                            <option value="">Select</option>
                                            <option value="0" {{isset($timesheet->status) && $timesheet->status == 0 ? 'selected' : ''}} >To Be Approved</option>
                                            <option value="1" {{isset($timesheet->status) && $timesheet->status == 1 ? 'selected' : ''}}>Approved</option>
                                            <option value="2" {{isset($timesheet->status) && $timesheet->status == 2 ? 'selected' : ''}}>Rejected</option>
                                        </select>
                                    </div>
                                    @if ($errors->has('status'))
                                        <span class="text-danger error">{{ $errors->first('status') }}</span>
                                    @endif
                                </div>
                            </div>
                              
                            <div class="row mb-3">
                                <div class="col-6">
                                      <div class="form-group">
                                         <label for="reject_reason">Comment</label>
                                         <textarea type="text" name="" id="reject_reason" class="form-control" placeholder="Comment" readonly>{{isset($timesheet->reject_reason) && $timesheet->reject_reason ? $timesheet->reject_reason : ''}}</textarea>
                                      </div>
                                      @if ($errors->has('reject_reason'))
                                         <span class="text-danger error">{{ $errors->first('reject_reason') }}</span>
                                      @endif
                                   </div>
                              </div>
                              <!-- <div class="row mb-1">

                                 <div class="box-header">

                                    <h4 class="box-title">Daily Summary</h4>

                                 </div>

                                 <div class="col-12 mt-2">

                                    <table class="table table-striped table-bordered" id="project-daily-summary">

                                       <thead>

                                          <tr>

                                             <th>Regular Hours</th>

                                             <th>Project Code</th>

                                             <th>SL Hours</th>

                                             <th>AL Hours</th>

                                             <th>Unpaid Hours</th>

                                             <th>Start Time</th>

                                             <th>End Time</th>

                                             <th>Break</th>

                                             <th>Total Hours</th>

                                          </tr>

                                       </thead>

                                       <tbody>


                                          
                                          @foreach($timesheet->daily_summary as $key => $summary)


                                          @php 

                                                      $rl_hours = $summary->rl_hours;

                                                      $pid = $summary->project_id;

                                                      $sl_hours = $summary->sl_hours;

                                                      $al_hours = $summary->al_hours;

                                                      $unpaid_hours = $summary->unpaid_hours;

                                                      $total_hours = $summary->total_hours;

                                                      $start_time = $summary->start_time;
                                                      $end_time = $summary->end_time;
                                                      $break = $summary->break;

                                                @endphp

                                          <tr>

                                                   <td>

                                                      <input name="summary[{{ $key }}][rl_hours]" value="{{ $rl_hours }}" data-projectid="{{ $key }}" id="rl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 24 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control rl_hours" placeholder="TYPE.." readonly /></td>

                                                   <td>

                                                      <select name="summary[{{ $key }}][project_code]" id="project_code_{{ $key }}" class="select2" disabled>

                                                         <option value="">Select</option>

                                                         @foreach ($project_codes as $code)

                                                            <option value="{{ $code['project_id'] }}" @if(!empty($pid) && $pid == $code['project_id']) selected @endif readonly>{{ $code['code'] }}</option>

                                                         @endforeach

                                                      </select>

                                                      <label id="project_code_{{ $key }}-error" class="error project-code-err" for="project_code_{{ $key }}"></label>

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][sl_hours]" value="{{ ($sl_hours > 0 ? $sl_hours:'')  }}" data-projectid="{{ $key }}" id="sl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control sl_hours" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][al_hours]" value="{{ ($al_hours > 0 ? $al_hours:'') }}"  data-projectid="{{ $key }}" id="al_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control al_hours" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][unpaid_hours]" value="{{ ($unpaid_hours > 0 ? $unpaid_hours:'') }}"  data-projectid="{{ $key }}" id="unpaid_hours_{{ $key }}" class="form-control unpaid_hours" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>
                                                      <input name="summary[{{ $key }}][start_time]" value="{{ isset($start_time) && $start_time > 0 ? $start_time : '' }}" data-projectid="{{ $key }}" id="start_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>


                                                      <input name="summary[{{ $key }}][end_time]" value="{{ isset($end_time) && $end_time > 0 ? $end_time : '' }}" data-projectid="{{ $key }}" id="end_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                         <input name="summary[{{ $key }}][break]" value="{{ isset($break) && $break !='' ? $break : '0.5' }}" data-projectid="{{ $key }}" id="break_{{ $key }}" class="form-control" type="text" placeholder="TYPE.." readonly />


                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][total_hours]" value="{{ $total_hours }}"  id="total_hours_{{ $key }}" class="form-control total_hours" readonly/>

                                                   </td>

                                                </tr>

                                          @endforeach
                                       </tbody>

                                    </table>

                                 </div>

                              </div> -->
                              @if(isset($timesheet->daily_summary) && $timesheet->daily_summary && count($timesheet->daily_summary) > 0)
                              <div class="row mb-1">

                                 <div class="box-header">

                                    <h4 class="box-title">Daily Summary</h4>

                                 </div>

                                 <div class="col-12 mt-2">

                                    <table class="table table-striped table-bordered" id="project-daily-summary">

                                       <thead>

                                          <tr>

                                             <!-- <th>Project No</th> -->

                                             <th>Regular Hours</th>

                                             <th>Project Code</th>

                                             <th>SL Hours</th>

                                             <th>AL Hours</th>

                                             <th>Unpaid Hours</th>

                                             <th>Start Time</th>

                                             <th>End Time</th>

                                             <th>Break</th>

                                             <th>Total Hours</th>

                                          </tr>

                                       </thead>

                                       <tbody>


                                          
                                          @foreach($timesheet->daily_summary as $key => $summary)


                                          @php 

                                                      $rl_hours = $summary->rl_hours;

                                                      $pid = $summary->project_id;

                                                      $sl_hours = $summary->sl_hours;

                                                      $al_hours = $summary->al_hours;

                                                      $unpaid_hours = $summary->unpaid_hours;

                                                      $total_hours = $summary->total_hours;

                                                      $start_time = $summary->start_time;
                                                      $end_time = $summary->end_time;
                                                      $break = $summary->break;

                                                @endphp

                                          <tr>

                                                   <td>

                                                      <input name="summary[{{ $key }}][rl_hours]" value="{{ $rl_hours }}" data-projectid="{{ $key }}" id="rl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 24 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control rl_hours" placeholder="TYPE.." readonly /></td>

                                                   <td>

                                                      <select name="summary[{{ $key }}][project_code]" id="project_code_{{ $key }}" class="select2" disabled>

                                                         <option value="">Select</option>

                                                         @foreach ($project_codes as $code)

                                                            <option value="{{ $code['project_id'] }}" @if(!empty($pid) && $pid == $code['project_id']) selected @endif readonly>{{ $code['code'] }}</option>

                                                         @endforeach

                                                      </select>

                                                      <label id="project_code_{{ $key }}-error" class="error project-code-err" for="project_code_{{ $key }}"></label>

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][sl_hours]" value="{{ ($sl_hours > 0 ? $sl_hours:'')  }}" data-projectid="{{ $key }}" id="sl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control sl_hours" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][al_hours]" value="{{ ($al_hours > 0 ? $al_hours:'') }}"  data-projectid="{{ $key }}" id="al_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control al_hours" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][unpaid_hours]" value="{{ ($unpaid_hours > 0 ? $unpaid_hours:'') }}"  data-projectid="{{ $key }}" id="unpaid_hours_{{ $key }}" class="form-control unpaid_hours" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>
                                                      <input name="summary[{{ $key }}][start_time]" value="{{ isset($start_time) && $start_time > 0 ? $start_time : '' }}" data-projectid="{{ $key }}" id="start_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>


                                                      <input name="summary[{{ $key }}][end_time]" value="{{ isset($end_time) && $end_time > 0 ? $end_time : '' }}" data-projectid="{{ $key }}" id="end_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." readonly />

                                                   </td>

                                                   <td>

                                                         <input name="summary[{{ $key }}][break]" value="{{ isset($break) && $break !='' ? $break : '0.5' }}" data-projectid="{{ $key }}" id="break_{{ $key }}" class="form-control" type="text" placeholder="TYPE.." readonly />


                                                   </td>

                                                   <td>

                                                      <input name="summary[{{ $key }}][total_hours]" value="{{ $total_hours }}"  id="total_hours_{{ $key }}" class="form-control total_hours" readonly/>

                                                   </td>

                                                </tr>

                                          @endforeach
                                       </tbody>

                                    </table>

                                 </div>

                              </div>
                              @endif
                           <div class="row mb-3">

                              <div class="form-group claim-section">

                                 <label for="claims">Claims</label>

                                 <div class="travel_allowance">

                                    <input type="checkbox" name="travel_allowance" id="travel_allowance" value="1" @if($timesheet->travel_allowance ==1) checked @endif disabled/>

                                    <label for="travel_allowance">Travel Allowance</label>

                                 </div>

                                 <div class="lafa_allowance">

                                    <input type="checkbox" name="lafa_allowance" id="lafa_allowance" value="1" @if($timesheet->lafa_allowance ==1) checked @endif disabled />

                                    <label for="lafa_allowance">Lafa Allowance</label>

                                 </div>

                              </div>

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