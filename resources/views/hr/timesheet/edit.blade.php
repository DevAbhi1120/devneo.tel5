@extends('layouts.hr.master.master',['layout'=>'timesheet'])
@section('title', 'NEO Edit Timesheet Upload')
@section('content')
@php
    use Carbon\Carbon;
    use App\Models\TimesheetDailySummaries;
@endphp
<div class="content-header create leave">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Edit Timesheet Upload</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('hr.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('hr.dashboard') }}"><i class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('hr.timesheet.list.index') }}"><i class="fa fa-file-text"></i> Timesheet Upload List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Timesheet Upload</li>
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
                     <form name="edit-timesheet" id="edit-timesheet" method="post" action ="{{ route('hr.timesheet.user.update',['id'=>$timesheet->id]) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-12">
                           <div class="row mb-1">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="employee_name">Employee Name</label>
                                    <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ getUserName($timesheet->user_id) }}" disabled readonly />
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="assigned_to">Assigned to <span class="danger">*</span></label>
                                    <select name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible" data-placeholder="Select Manager" style="width: 100%;" disabled tabindex="-1" aria-hidden="true">
                                       <option value="">Select Manager</option>
                                       @if($project_managers)
                                          @foreach($project_managers as $manager)
                                             <option value="{{ $manager->id }}" @if($timesheet->assigned_to ==$manager->id ) selected @endif>{{ $manager->name }}</option>
                                          @endforeach
                                       @endif
                                    </select>
                                    <input type="hidden" name="assigned_to" value="{{ $timesheet->assigned_to }}">
                                    <label id="assigned_to-error" class="error" for="assigned_to"></label>
                                      @if ($errors->has('assigned_to'))
                                        <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>
                                      @endif
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="timesheet_date">Date of Timesheet<span class="danger">*</span></label>
                                    <input type="hidden" name="timesheet_date" value="{{ \Carbon\Carbon::parse($timesheet->timesheet_date)->format('d-m-Y') }}">
                                    <input type="text" name="timesheet_date" disabled id="timesheet_date_edit" class="form-control" value="{{ \Carbon\Carbon::parse($timesheet->timesheet_date)->format('d-m-Y') }}" placeholder="Date of Timesheet" />
                                 </div>
                                 @if ($errors->has('timesheet_date'))
                                    <span class="text-danger error">{{ $errors->first('timesheet_date') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="row mb-1">
                           </div>
                           <div class="row mb-1">
                              <div class="box-header">
                                 <h4 class="box-title">Daily Summary</h4>
                              </div>
                              <div class="col-12 mt-2">
                                 <div style="max-height: 500px; overflow-y: auto; overflow-x: auto;">
                                    <table class="table table-striped table-bordered" id="project-daily-summary">
                                       <thead>
                                          <tr>
                                             <th>Regular Hours<span class="danger">*</span></th>
                                             <th>Project Code</th>
                                             <th>Job No.</th>
                                             <th>SL Hours</th>
                                             <th>AL Hours</th>
                                             <th>Unpaid Hours</th>
                                             <th>Start Time</th>
                                             <th>End Time</th>
                                             <th>Break Start Time</th>
                                             <th>Break End Time</th>
                                             <th>Area</th>
                                             <th>Total Hours</th>
                                             <!-- <th>Action</th> -->
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $timesheetSummaries = TimesheetDailySummaries::where('tid', $timesheet->id)->get();
                                          ?>
                                          @if (isset($timesheetSummaries) && $timesheetSummaries && count($timesheetSummaries) > 0)
                                             @foreach ($timesheetSummaries as $kk => $timesheetSummary)
                                                   <tr class="project-row">
                                                      <td><input name="summary[{{$kk}}][rl_hours]" type="number" class="form-control rl_hours" value="{{$timesheetSummary->rl_hours}}" disabled placeholder="TYPE.." /></td>
                                                      <td>
                                                         <select name="summary[{{$kk}}][project_code]" id="project_code_[{{$kk}}]" disabled class="select2">
                                                               <option value="">Select</option>
                                                               @foreach ($project_codes as $code)
                                                                  <option value="{{ $code['project_id'] }}" {{ isset($timesheetSummary->project_id) && $timesheetSummary->project_id == $code['project_id'] ? 'selected' : '' }}>
                                                                     {{ $code['code'] }}
                                                                  </option>
                                                               @endforeach
                                                         </select>
                                                         <label id="project_code_0-error" class="error project-code-err" for="project_code_0"></label>
                                                      </td>
                                                      <td><input name="summary[{{$kk}}][job_number]" class="form-control job_number" disabled value="{{$timesheetSummary->job_number}}" type="number" placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][sl_hours]" type="number" class="form-control sl_hours" value="{{$timesheetSummary->sl_hours}}" disabled placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][al_hours]" type="number" class="form-control al_hours" value="{{$timesheetSummary->al_hours}}" disabled placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][unpaid_hours]" type="number" disabled class="form-control unpaid_hours" value="{{$timesheetSummary->unpaid_hours}}" placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][start_time]" class="form-control" disabled type="time" value="{{$timesheetSummary->start_time}}" placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][end_time]" class="form-control" disabled type="time" value="{{$timesheetSummary->end_time}}" placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][break_start_time]" id="break_start_time_{{$kk}}" disabled value="{{$timesheetSummary->break_start_time}}" class="form-control" type="time" placeholder="TYPE.." /></td>
                                                      <td><input name="summary[{{$kk}}][break_end_time]" id="break_end_time_{{$kk}}" disabled value="{{$timesheetSummary->break_end_time}}" class="form-control" type="time" placeholder="TYPE.." /></td>
                                                      <td>
                                                         <select name="summary[{{$kk}}][project_region_id]" id="project_region_id_[{{$kk}}]" disabled class="select2">
                                                               <option value="">Select Area</option>
                                                               @foreach ($project_region as $code)
                                                                  <option value="{{ $code['id'] }}" {{ isset($timesheetSummary->project_region_id) && $timesheetSummary->project_region_id == $code['id'] ? 'selected' : '' }}>
                                                                     {{ $code['name'] }}
                                                                  </option>
                                                               @endforeach
                                                         </select>
                                                         .<label id="project_region_id_0-error" class="error project-code-err" for="project_region_id_0"></label>
                                                      </td>
                                                      <td><input name="summary[{{$kk}}][total_hours]" class="form-control total_hours" disabled value="{{$timesheetSummary->total_hours}}" /></td>
                                                      <!-- <td>
                                                         @if ($kk == 0)
                                                               <button type="button" class="btn btn-primary" id="add-row">Add</button>
                                                         @else
                                                               <button type="button" class="btn btn-danger remove-row">Remove</button>
                                                         @endif
                                                      </td> -->
                                                   </tr>
                                             @endforeach
                                          @else
                                             <tr class="project-row">
                                                <td><input name="summary[0][rl_hours]" class="form-control rl_hours" placeholder="TYPE.." /></td>
                                                <td>
                                                   <select name="summary[0][project_code]" id="project_code_[0]" class="select2">
                                                      <option value="">Select</option>
                                                      @foreach ($project_codes as $code)
                                                         <option value="{{ $code['project_id'] }}">{{ $code['code'] }}</option>
                                                      @endforeach
                                                   </select>
                                                   <label id="project_code_0-error" class="error project-code-err" for="project_code_0"></label>
                                                </td>
                                                <td><input name="summary[0][sl_hours]" class="form-control sl_hours" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][al_hours]" class="form-control al_hours" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][unpaid_hours]" class="form-control unpaid_hours" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][start_time]" class="form-control" type="time" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][end_time]" class="form-control" type="time" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][break]" class="form-control" type="text" value="0.5" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][total_hours]" class="form-control total_hours" readonly /></td>
                                                <!-- <td><button type="button" class="btn btn-primary" id="add-row">Add</button></td> -->
                                          </tr>
                                          @endif
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="row mb-3">
                              <div class="form-group claim-section">
                                 <div class="travel_allowance">
                                    <input type="checkbox" name="travel_allowance" disabled id="travel_allowance" value="1" @if($timesheet->travel_allowance ==1) checked @endif/>
                                    <label for="travel_allowance">Travel Allowance</label>
                                 </div>
                                 <div class="lafa_allowance">
                                    <input type="checkbox" name="lafa_allowance" disabled id="lafa_allowance" value="1" @if($timesheet->lafa_allowance ==1) checked @endif />
                                    <label for="lafa_allowance">Lafa Allowance</label>
                                 </div>
                              </div>
                           </div>
                           <!-- <div class="col-lg-6">
                               <div class="form-group">
                                 <label for="no_of_day" class="mb-2">Signature <span class="danger">*</span></label>
                                 <label id="user_signature-error" class="error" for="user_signature"></label>
                               </div>
                                  @if ($errors->has('user_signature'))
                                      <span class="text-danger error">{{ $errors->first('user_signature') }}</span>
                                  @endif

                                 @php
                                  $userId = $timesheet->user_id;
                                  $signatureFileName = $timesheet->user_signature;
                                  $signatureRelativePath = 'timesheet/media/' . $userId . '/' . $signatureFileName;
                                  
                                  $storageFilePath = storage_path('app/public/' . $signatureRelativePath);
                              @endphp
                              @if (file_exists($storageFilePath))
                                  <img src="{{ asset('storage/' . $signatureRelativePath) }}" alt="User Signature" style="max-width: 200px;" />
                              @endif
                           </div> -->
                           <div class="col-lg-6">
                              <div class="form-group">
                              <label for="no_of_day" class="mb-2">Signature <span class="danger">*</span></label>
                              <!-- <input type="file" name="user_signature" id="user_signature" class="form-control" value="" /> -->
                              <label id="user_signature-error" class="error" for="user_signature"></label>
                              </div>
                              @if ($errors->has('user_signature'))
                                 <span class="text-danger error">{{ $errors->first('user_signature') }}</span>
                              @endif
                              @php
                                 $userId = $timesheet->user_id;
                                 $signatureFileName = $timesheet->user_signature;
                                 $signatureRelativePath = 'timesheet/media/' . $userId . '/' . $signatureFileName;
                                 $storageFilePath = storage_path('app/public/' . $signatureRelativePath);
                                 $fileExtension = strtolower(pathinfo($signatureFileName, PATHINFO_EXTENSION));
                              @endphp
                              @if($signatureFileName)
                                 <input type="hidden" id="signature_exists" name="signature_exists" value="yes">
                              @endif
                              @if (file_exists($storageFilePath))
                                 @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                                    <img src="{{ asset('storage/' . $signatureRelativePath) }}" alt="User Signature" style="max-width: 200px;" />
                                 @elseif ($fileExtension == 'pdf')
                                    <iframe src="{{ asset('storage/' . $signatureRelativePath) }}" width="200px" height="200px"></iframe>
                                 @elseif (in_array($fileExtension, ['doc', 'docx']))
                                    <a href="{{ asset('storage/' . $signatureRelativePath) }}" target="_blank" class="btn btn-primary">
                                          View Signature Document ({{ strtoupper($fileExtension) }})
                                    </a>
                                 @endif
                              @else
                                 <p>No signature uploaded.</p>
                              @endif
                           </div>
                           <div class="row mt-3 mb-1">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <input type="checkbox" name="confirm_information" disabled id="confirm_information" value="1" checked />
                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.</label>
                                 </div>
                                 <label id="confirm_information-error" class="error" for="confirm_information"></label>
                              </div>
                           </div>
                           @if($timesheet->approver_name !="")
                           <button type="button" class="btn btn-primary mb-3" id="toggle-extra-data">
                                 Show Details
                           </button>
                           @endif
                           <hr>
                           <div class="extra-data">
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
                                    @if ($errors->has('approved_date'))
                                       <span class="text-danger error">{{ $errors->first('approved_date') }}</span>
                                    @endif
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="approver_name">Approver Name<span class="danger">*</span></label>
                                       <input type="text" class="form-control" placeholder="Date of Timesheet" value="{{ getUserName($timesheet->approver_name) }}" disabled />
                                       <input type="hidden"  id="approver_name" name="approver_name" class="form-control" placeholder="Date of Timesheet" value="{{ $timesheet->approver_name }}" readonly />
                                    </div>
                                    @if ($errors->has('approver_name'))
                                       <span class="text-danger error">{{ $errors->first('approver_name') }}</span>
                                    @endif
                                 </div>
                                 <div class="col-lg-4">
                                    <div class="form-group">
                                       <label for="status">Update Approval</label>
                                          <select name="status" id="status" data-job="edit" class="form-select" disabled>
                                                <option value="1" {{ $timesheet->status == 1 ? 'selected' : '' }}>Approved</option>
                                                <option value="2" {{ $timesheet->status == 2 ? 'selected' : '' }}>Rejected</option>
                                          </select>
                                    </div>
                                    @if ($errors->has('status'))
                                       <span class="text-danger error">{{ $errors->first('status') }}</span>
                                    @endif
                                 </div>
                                 <!-- <div class="col-6">
                                    <div class="form-group">
                                          <label for="uploaded_signature">Uploaded Signature <span class="text-danger">*</span></label>
                                          @if (!empty($timesheet->uploaded_signature))
                                             <div class="mt-2">
                                                <div>
                                                      <img src="{{ asset($timesheet->uploaded_signature) }}" alt="Signature" style="max-width: 100px; height: 100px; border: 1px solid #ddd; padding: 5px;">
                                                </div>
                                             </div>
                                          @endif
                                    </div>
                                 </div> -->
                                 <div class="col-6">
                                    <div class="form-group">
                                          <label for="uploaded_signature">Uploaded Signature <span class="text-danger">*</span></label>
                                       @if (!empty($timesheet->uploaded_signature))
                                          <div class="mt-2">
                                             @php
                                                   $ext = pathinfo($timesheet->uploaded_signature, PATHINFO_EXTENSION);
                                             @endphp
                                             @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                                <img src="{{ asset($timesheet->uploaded_signature) }}" alt="Signature" style="max-width: 100px; height: 100px; border: 1px solid #ddd; padding: 5px;">
                                             @elseif(in_array(strtolower($ext), ['pdf']))
                                                <a href="{{ asset($timesheet->uploaded_signature) }}" target="_blank" class="btn btn-sm btn-outline-primary">View PDF</a>
                                             @elseif(in_array(strtolower($ext), ['doc', 'docx']))
                                                <a href="{{ asset($timesheet->uploaded_signature) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Download Document</a>
                                             @else
                                                <p>Unsupported file type</p>
                                             @endif
                                          </div>
                                       @endif
                                    </div>
                                 </div>
                                 @if($timesheet->status == 2)
                                    <div class="col-6" id="reject-reason-container">
                                       <div class="form-group">
                                          <label for="reject_reason">Reject Reason<span class="danger">*</span></label>
                                          <textarea type="text" name="" id="reject_reason" class="form-control" disabled placeholder="Enter reject reason">{{ $timesheet->reject_reason ? $timesheet->reject_reason : '' }}</textarea>
                                       </div>
                                    </div>
                                 @endif
                              </div>
                           </div>
                           <div class="row float-end">
                              <div class="form-group">
                                 <input type="submit" class="btn btn-primary" name="submit" value="UPDATE TIMESHEET" />
                              </div>
                           </div>
                        </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
<script>
      let projectCodes = @json($project_codes);
      let projectRegion = @json($project_region);
   </script>
</section>
@endsection