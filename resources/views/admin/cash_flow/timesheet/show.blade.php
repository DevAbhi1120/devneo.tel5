@php
    use Carbon\Carbon;
@endphp

@extends('layouts.admin.master.master',['layout'=>'timesheet'])
@section('title', 'NEO Show Timesheet Upload')
@section('content')
<!-- <div class="content-header create leave">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Show Timesheet Upload</h3>
         <div class="d-inline-block align-items-center">
             <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.timesheet.listing') }}"><i
                     class="fa fa-file-text"></i> Timesheet Upload List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Show Timesheet Upload</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
      Back
   </button>
</div> -->
<div class="content-header create leave d-flex justify-content-between align-items-center">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Show Timesheet Upload</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.timesheet.listing') }}"><i class="fa fa-file-text"></i> Timesheet Upload List</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Show Timesheet Upload</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>

   <!-- ✅ Back Button -->
   <div>
      <button type="button" class="btn btn-primary mt-2" onclick="window.history.back();">
         <i class="fa fa-arrow-left text-white"></i> Back
      </button>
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
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="employee_name">Employee Name</label>
                                    <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ getUserName($timesheet->user_id) }}" disabled />
                                 </div>
                              </div>
                              <div class="col-lg-4">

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

                                 </div>

                              </div>

                              <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="timesheet_date">Date of Timesheet<span class="danger">*</span></label>
                                        <input type="text" name="timesheet_date" id="timesheet_date1" class="form-control" placeholder="Date of Timesheet" value="{{ $timesheet->timesheet_date ? Carbon::parse($timesheet->timesheet_date)->format('d-m-Y') : '' }}" disabled />
                                    </div>
                                    @if ($errors->has('timesheet_date'))
                                        <span class="text-danger error">{{ $errors->first('timesheet_date') }}</span>
                                    @endif
                                </div>

                           </div>
                              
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
                                          
                                          <th>Job Number</th>

                                          <th>SL Hours</th>

                                          <th>AL Hours</th>

                                          <th>Unpaid Hours</th>

                                          <th>Start Time</th>

                                          <th>End Time</th>

                                          <!-- <th>Break</th> -->
                                          <th>Break Start Time</th>

                                          <th>Break End Time</th>

                                          <th>Area</th>

                                          <th>Total Hours</th>

                                       </tr>

                                    </thead>

                                    <tbody>


                                        
                                        @foreach($timesheet->daily_summary as $key => $summary)
                                         @php 
                                                   $rl_hours = $summary->rl_hours;

                                                   $pid = $summary->project_id;

                                                   $job_number = $summary->job_number;

                                                   $sl_hours = $summary->sl_hours;

                                                   $al_hours = $summary->al_hours;

                                                   $unpaid_hours = $summary->unpaid_hours;

                                                   $total_hours = $summary->total_hours;

                                                   $start_time = $summary->start_time;

                                                   $end_time = $summary->end_time;

                                                   $project_region_id = $summary->project_region_id;

                                                   $break_start_time = $summary->break_start_time;

                                                   $break_end_time = $summary->break_end_time;

                                             @endphp

                                       <tr>

                                                <td>

                                                   <input name="summary[{{ $key }}][rl_hours]" value="{{ $rl_hours }}" data-projectid="{{ $key }}" id="rl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 24 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control rl_hours" placeholder="TYPE.." disabled /></td>

                                                <td>

                                                   <select name="summary[{{ $key }}][project_code]" id="project_code_{{ $key }}" class="select2" disabled>

                                                      <option value="">Select</option>

                                                      @foreach ($project_codes as $code)

                                                         <option value="{{ $code['project_id'] }}" @if(!empty($pid) && $pid == $code['project_id']) selected @endif disabled>{{ $code['code'] }}</option>

                                                      @endforeach

                                                   </select>

                                                   <label id="project_code_{{ $key }}-error" class="error project-code-err" for="project_code_{{ $key }}"></label>

                                                </td>
                                                <td>

                                                   <input name="summary[{{ $key }}][job_number]" value="{{ ($job_number > 0 ? $job_number:'')  }}" data-projectid="{{ $key }}" id="job_number_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control job_number" placeholder="TYPE.." disabled />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $key }}][sl_hours]" value="{{ ($sl_hours > 0 ? $sl_hours:'')  }}" data-projectid="{{ $key }}" id="sl_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control sl_hours" placeholder="TYPE.." disabled />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $key }}][al_hours]" value="{{ ($al_hours > 0 ? $al_hours:'') }}"  data-projectid="{{ $key }}" id="al_hours_{{ $key }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control al_hours" placeholder="TYPE.." disabled />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $key }}][unpaid_hours]" value="{{ ($unpaid_hours > 0 ? $unpaid_hours:'') }}"  data-projectid="{{ $key }}" id="unpaid_hours_{{ $key }}" class="form-control unpaid_hours" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" placeholder="TYPE.." disabled />

                                                </td>

                                                <td>
                                                    <input name="summary[{{ $key }}][start_time]" value="{{ isset($start_time) && $start_time > 0 ? $start_time : '' }}" data-projectid="{{ $key }}" id="start_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." disabled />

                                                </td>

                                                <td>


                                                    <input name="summary[{{ $key }}][end_time]" value="{{ isset($end_time) && $end_time > 0 ? $end_time : '' }}" data-projectid="{{ $key }}" id="end_time_{{ $key }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." disabled />

                                                </td>
                                                
                                                <td>

                                                       <input name="summary[{{ $key }}][break_start_time]" value="{{ isset($break_start_time) && $break_start_time !='' ? $break_start_time : '' }}" data-projectid="{{ $key }}" id="break_start_time_{{ $key }}" class="form-control" type="text" placeholder="TYPE.." disabled />


                                                </td>

                                                <td>

                                                       <input name="summary[{{ $key }}][break_end_time]" value="{{ isset($break_end_time) && $break_end_time !='' ? $break_end_time : '' }}" data-projectid="{{ $key }}" id="break_end_time_{{ $key }}" class="form-control" type="text" placeholder="TYPE.." disabled />


                                                </td>

                                                <td>
                                                      <select name="summary[{{$key}}][project_region_id]" id="project_region_id_[{{$key}}]" class="select2" disabled>
                                                            <option value="">Select Area</option>
                                                            @foreach ($project_region as $code)
                                                               <option value="{{ $code['id'] }}" {{ isset($project_region_id) && $project_region_id == $code['id'] ? 'selected' : '' }}>
                                                                  {{ $code['name'] }}
                                                               </option>
                                                            @endforeach
                                                      </select>
                                                      .<label id="project_region_id_0-error" class="error project-code-err" for="project_region_id_0"></label>
                                                   </td>

                                                <td>

                                                   <input name="summary[{{ $key }}][total_hours]" value="{{ $total_hours }}"  id="total_hours_{{ $key }}" class="form-control total_hours" disabled/>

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

                                 <!-- <label for="claims">Claims</label> -->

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


                           <div class="row">
                              <div class="col-6">
                                 <div class="form-group">
                                     <label for="uploaded_signature">Signature <span class="text-danger">*</span></label><br/>
                                    
                                     
                                       @php
                                          $userId = $timesheet->user_id;
                                          $signatureFileName = $timesheet->user_signature;
                                          $signatureRelativePath = 'timesheet/media/' . $userId . '/' . $signatureFileName;
                                          $storageFilePath = storage_path('app/public/' . $signatureRelativePath);
                                          $fileExtension = strtolower(pathinfo($signatureFileName, PATHINFO_EXTENSION));
                                       @endphp

                                       @if (file_exists($storageFilePath))
                                          @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                             <img src="{{ asset('storage/' . $signatureRelativePath) }}" alt="User Signature" style="max-width: 200px;" />
                                          @elseif ($fileExtension == 'pdf')
                                             <iframe src="{{ asset('storage/' . $signatureRelativePath) }}" width="200px" height="200px"></iframe>
                                          @elseif (in_array($fileExtension, ['doc', 'docx']))
                                             <a href="{{ asset('storage/' . $signatureRelativePath) }}" target="_blank" class="btn btn-primary">
                                                   View Signature Document ({{ strtoupper($fileExtension) }})
                                             </a>
                                          @else
                                             <p>Unsupported file format.</p>
                                          @endif
                                       @else
                                          <p>No signature uploaded.</p>
                                       @endif
                                 </div>
                             </div>
                           </div>

                           <div class="row mt-3 mb-1">
                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <input type="checkbox" name="confirm_information" id="confirm_information" value="1" checked  disabled />

                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.</label>

                                 </div>

                                 <label id="confirm_information-error" class="error" for="confirm_information"></label>
                              </div>
                           </div>
                           <hr/>

                           @if($timesheet->approver_name !="")
                           <div class="row">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="approved_date">Approval Date<span class="danger">*</span></label>
                                    <input 
                                       type="text" 
                                       name="approved_date" 
                                       id="approved_date" 
                                       class="form-control" 
                                       placeholder="Date of Timesheet"
                                       value="{{ \Carbon\Carbon::parse($timesheet->approved_date)->format('d-m-Y') }}" 
                                       disabled />
                                 </div>
                              </div>


                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="approver_name">Approver Name<span class="danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="Approver name" value="{{ getUserName($timesheet->approver_name) }}" disabled />
                                 </div>
                              </div>

                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="status">Update Approval</label>

                                    <select name="status" id="status" data-job="edit" class="form-select select2" disabled>
                                        <option value="0" {{ $timesheet->status == 0 ? 'selected' : '' }}>Pending</option>
                                        <option value="1" {{ $timesheet->status == 1 ? 'selected' : '' }}>Approved</option>
                                        <option value="2" {{ $timesheet->status == 2 ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    
                                 </div>
                              </div>

                              <div class="col-6">
                                 <div class="form-group">
                                     <label for="uploaded_signature">Uploaded Signature <span class="text-danger">*</span></label>
                                    
                                       @if (!empty($timesheet->uploaded_signature))
                                          @php
                                                $ext = pathinfo($timesheet->uploaded_signature, PATHINFO_EXTENSION);
                                          @endphp

                                          @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                <img src="{{ asset($timesheet->uploaded_signature) }}" alt="Signature"
                                                   style="max-width: 100px; height: 100px; border: 1px solid #ddd; padding: 5px;">
                                          @elseif(in_array(strtolower($ext), ['pdf']))
                                                <a href="{{ asset($timesheet->uploaded_signature) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                   View PDF
                                                </a>
                                          @elseif(in_array(strtolower($ext), ['doc', 'docx']))
                                                <a href="{{ asset($timesheet->uploaded_signature) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                   Download Document
                                                </a>
                                          @else
                                                <p>Unsupported file type</p>
                                          @endif
                                       </div>
                                    @endif
                             
                                 </div>
                             </div>
                              
                              <div class="col-6" id="reject-reason-container" style="display: {{ $timesheet->status == 2 ? 'block' : 'none' }};">
                                 <div class="form-group">
                                    <label for="reject_reason">Reject Reason<span class="danger">*</span></label>
                                    <textarea 
                                       type="text" 
                                       name="reject_reason" 
                                       id="reject_reason" 
                                       disabled 
                                       class="form-control" 
                                       placeholder="Enter reject reason"
                                    >{{ $timesheet->reject_reason ?? '' }}</textarea>
                                 </div>
                              </div>
                           </div>
                           @endif
                     </div>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </div>

</section>

@endsection