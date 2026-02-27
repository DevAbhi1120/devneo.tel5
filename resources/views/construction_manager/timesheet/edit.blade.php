@extends('layouts.construction_manager.master.master',['layout'=>'timesheet'])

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

                  <li class="breadcrumb-item"><a href="{{ route('construction.manager.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.dashboard') }}"><i

                     class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.timesheet.list.index') }}"><i

                     class="fa fa-file-text"></i> Timesheet Upload List </a></li>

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

                     <form name="edit-timesheet" id="edit-timesheet" method="post" action ="{{ route('construction.manager.timesheet.user.update',['id'=>$timesheet->id]) }}" enctype="multipart/form-data">

                        @csrf

                        <div class="col-12">

                           <div class="row mb-1">

                              <!-- <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="employee_name">Employee Name</label>

                                    <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ getUserName($timesheet->user_id) }}" disabled readonly />

                                 </div>

                              </div> -->
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="user_id">Employee Name</label>
                                    <select name="user_id" id="user_id" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Employee Name" style="width: 100%;" tabindex="-1" aria-hidden="true" disabled>
                                       <option value="">Employee Name</option>
                                       @if($only_field_workers)
                                          @foreach($only_field_workers as $worker)
                                             <option value="{{ $worker->id }}" @if($timesheet->user_id ==$worker->id ) selected @endif>{{ $worker->name }}</option>
                                          @endforeach
                                       @endif
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="assigned_to">Assigned to <span class="danger">*</span></label>
                                    <select name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Manager" style="width: 100%;" tabindex="-1" disabled aria-hidden="true">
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
                                       <select name="status" id="status" data-job="edit" class="form-select select2">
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

                           <div class="row mb-1">

                              <div class="col-12">

                                 <div class="form-group">

                                    <label for="job_timesheet">Job timesheet</label>

                                    <select name="job_timesheet" id="job_timesheet" class="form-select select2" multiple>

                                       <option value="">Select</option>

                                       <option value="1" selected>Job 1</option>

                                       <option value="2" selected>Job 2</option>

                                       <option value="3">Job 3</option>

                                    </select>

                                 </div>

                              </div>

                           </div>

                           <div class="row mb-1" id="job_sheet_list">

                              <div class="col-12">

                                 <table class="table table-striped table-bordered">

                                    <thead>

                                       <tr>

                                          <th>S.No.</th>

                                          <th>Date</th>

                                          <th>Start Time</th>

                                          <th>ON Break</th>

                                          <th>OFF Break</th>

                                          <th>Finish Time</th>

                                       </tr>

                                    </thead>

                                    <tbody>

                                       <tr>

                                          <td>Job 1</td>

                                          <td>{{ \Carbon\Carbon::parse(now())->format('d-m-Y')}}</td>

                                          <td>7.30 AM</td>

                                          <td>9.45 AM</td>

                                          <td>10.35 AM</td>

                                          <td>16.30 PM</td>

                                       </tr>

                                       <tr>

                                          <td>Job 2</td>

                                          <td>{{ \Carbon\Carbon::parse(now())->format('d-m-Y')}}</td>

                                          <td>7.30 AM</td>

                                          <td>11.00 AM</td>

                                          <td>12.00 PM</td>

                                          <td>16.30 PM</td>

                                       </tr>

                                    </tbody>

                                 </table>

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

                                          <th>Project No</th>

                                          <th>Regular Hours</th>

                                          <th>Project Code</th>

                                          <th>SL Hours</th>

                                          <th>AL Hours</th>

                                          <th>Unpaid Hours</th>

                                          <th>Total Hours</th>

                                       </tr>

                                    </thead>

                                    <tbody>



                                       @if($projects)

                                       @php 

                                        $rl_hours = $sl_hours = $al_hours = $unpaid_hours = $total_hours = $pid ='';

                                       @endphp

                                          @foreach($projects as $project)

                                          @if ($timesheet->daily_summary()->exists())

                                             @php 

                                                $summary       = \App\Http\Traits\TimesheetTrait::getDailySummary($timesheet->id,$project->id);

                                                $rl_hours      = isset($summary->rl_hours) && $summary->rl_hours ? $summary->rl_hours : '';

                                                $sl_hours      = isset($summary->sl_hours) && $summary->sl_hours ? $summary->sl_hours : '';

                                                $al_hours      = isset($summary->al_hours) && $summary->al_hours ? $summary->al_hours : '';

                                                $unpaid_hours  = isset($summary->unpaid_hours) && $summary->unpaid_hours ? $summary->unpaid_hours : '';

                                                $total_hours   = isset($summary->total_hours) && $summary->total_hours ? $summary->total_hours : '';

                                                $pid           = isset($summary->project_id) && $summary->project_id ? $summary->project_id : '';

                                                // Process rl_hours
                                                if (isset($rl_hours) && substr($rl_hours, -3) === '.00') {
                                                   $rl_hours = (int) substr($rl_hours, 0, -3);
                                                } else {
                                                   $rl_hours = isset($summary->rl_hours) && $summary->rl_hours ? $summary->rl_hours : '';
                                                }

                                                // Process sl_hours
                                                if (isset($sl_hours) && substr($sl_hours, -3) === '.00') {
                                                   $sl_hours = (int) substr($sl_hours, 0, -3);
                                                } else {
                                                   $sl_hours = isset($summary->sl_hours) && $summary->sl_hours ? $summary->sl_hours : '';
                                                }

                                                // Process al_hours
                                                if (isset($al_hours) && substr($al_hours, -3) === '.00') {
                                                   $al_hours = (int) substr($al_hours, 0, -3);
                                                } else {
                                                   $al_hours = isset($summary->al_hours) && $summary->al_hours ? $summary->al_hours : '';
                                                }

                                                // Process unpaid_hours
                                                if (isset($unpaid_hours) && substr($unpaid_hours, -3) === '.00') {
                                                   $unpaid_hours = (int) substr($unpaid_hours, 0, -3);
                                                } else {
                                                   $unpaid_hours = isset($summary->unpaid_hours) && $summary->unpaid_hours ? $summary->unpaid_hours : '';
                                                }

                                                // Process total_hours
                                                if (isset($total_hours) && substr($total_hours, -3) === '.00') {
                                                   $total_hours = (int) substr($total_hours, 0, -3);
                                                } else {
                                                   $total_hours = isset($summary->total_hours) && $summary->total_hours ? $summary->total_hours : '';
                                                }


                                                

                                             @endphp

                                          @endif

                                             <tr>

                                                <td>{{ ($project->project_region == 1 ? 'Metro':'Regional' ) }}</td>

                                                <td><input name="summary[{{ $project->id }}][rl_hours]" value="{{ $rl_hours }}" data-projectid="{{ $project->id }}" id="rl_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 24 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control rl_hours" placeholder="TYPE.." /></td>

                                                <td>

                                                   <select name="summary[{{ $project->id }}][project_code]" id="project_code_{{ $project->id }}" class="select2">

                                                      <option value="">Select</option>

                                                      @foreach ($project_codes as $code)

                                                         <option value="{{ $code['project_id'] }}" @if(!empty($pid) && $pid == $code['project_id']) selected @endif>{{ $code['code'] }}</option>

                                                      @endforeach

                                                   </select>

                                                   <label id="project_code_{{ $project->id }}-error" class="error project-code-err" for="project_code_{{ $project->id }}"></label>

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][sl_hours]" value="{{ ($sl_hours > 0 ? $sl_hours:'')  }}" data-projectid="{{ $project->id }}" id="sl_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control sl_hours" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][al_hours]" value="{{ ($al_hours > 0 ? $al_hours:'') }}"  data-projectid="{{ $project->id }}" id="al_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control al_hours" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][unpaid_hours]" value="{{ ($unpaid_hours > 0 ? $unpaid_hours:'') }}"  data-projectid="{{ $project->id }}" id="unpaid_hours_{{ $project->id }}" class="form-control unpaid_hours" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][total_hours]" value="{{ $total_hours }}"  id="total_hours_{{ $project->id }}" class="form-control total_hours" readonly/>

                                                </td>

                                             </tr>

                                          @endforeach

                                       @endif

                                       

                                    </tbody>

                                 </table>

                              </div>

                           </div> -->
                           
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
                                             <th>Action</th>
                                         </tr>
                                     </thead>
                                     <tbody>
                                       <?php
                                          $timesheetSummaries = TimesheetDailySummaries::where('tid', $timesheet->id)->get();
                                       ?>
                                       @if (isset($timesheetSummaries) && $timesheetSummaries && count($timesheetSummaries) > 0)
                                          @foreach ($timesheetSummaries as $kk => $timesheetSummary)
                                                <tr class="project-row">
                                                   <td><input name="summary[{{$kk}}][rl_hours]" class="form-control rl_hours" value="{{$timesheetSummary->rl_hours}}" placeholder="TYPE.." /></td>
                                                   <td>
                                                      <select name="summary[{{$kk}}][project_code]" id="project_code_[{{$kk}}]" class="select2">
                                                            <option value="">Select</option>
                                                            @foreach ($project_codes as $code)
                                                               <option value="{{ $code['project_id'] }}" {{ isset($timesheetSummary->project_id) && $timesheetSummary->project_id == $code['project_id'] ? 'selected' : '' }}>
                                                                  {{ $code['code'] }}
                                                               </option>
                                                            @endforeach
                                                      </select>
                                                      <label id="project_code_0-error" class="error project-code-err" for="project_code_0"></label>
                                                   </td>
                                                   <td><input name="summary[{{$kk}}][sl_hours]" class="form-control sl_hours" value="{{$timesheetSummary->sl_hours}}" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][al_hours]" class="form-control al_hours" value="{{$timesheetSummary->al_hours}}" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][unpaid_hours]" class="form-control unpaid_hours" value="{{$timesheetSummary->unpaid_hours}}" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][start_time]" class="form-control" type="time" value="{{$timesheetSummary->start_time}}" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][end_time]" class="form-control" type="time" value="{{$timesheetSummary->end_time}}" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][break]" class="form-control" type="text" value="0.5" placeholder="TYPE.." /></td>
                                                   <td><input name="summary[{{$kk}}][total_hours]" class="form-control total_hours" value="{{$timesheetSummary->total_hours}}" readonly /></td>
                                                   <td>
                                                      @if ($kk == 0)
                                                            <button type="button" class="btn btn-primary" id="add-row">Add</button>
                                                      @else
                                                            <button type="button" class="btn btn-danger remove-row">Remove</button>
                                                      @endif
                                                   </td>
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
                                             <td><button type="button" class="btn btn-primary" id="add-row">Add</button></td>
                                       </tr>
                                       @endif
                                     </tbody>
                                 </table>
                              </div>
                              <script>
                                 function calculateTotalHours(row) {
                                    const rlHours = parseFloat(row.querySelector('.rl_hours').value) || 0;
                                    const slHours = parseFloat(row.querySelector('.sl_hours').value) || 0;
                                    const alHours = parseFloat(row.querySelector('.al_hours').value) || 0;
                                    const unpaidHours = parseFloat(row.querySelector('.unpaid_hours').value) || 0;
                             
                                    const totalHours = rlHours + slHours + alHours + unpaidHours;
                                     row.querySelector('.total_hours').value = totalHours.toFixed(0);
                                 }
                                 document.addEventListener('input', function (e) {
                                     if (
                                         e.target.classList.contains('rl_hours') ||
                                         e.target.classList.contains('sl_hours') ||
                                         e.target.classList.contains('al_hours') ||
                                         e.target.classList.contains('unpaid_hours')
                                     ) {
                                         const row = e.target.closest('tr');
                                         calculateTotalHours(row);
                                     }
                                 });
                                 document.getElementById('add-row').addEventListener('click', function () {
                                     const tableBody = document.querySelector('#project-daily-summary tbody');
                                     const rowCount = tableBody.children.length;
                                     const newRow = `
                                         <tr class="project-row">
                                             <td><input name="summary[${rowCount}][rl_hours]" class="form-control rl_hours" placeholder="TYPE.." /></td>
                                             <td>
                                                 <select name="summary[${rowCount}][project_code]" class="select2">
                                                     <option value="">Select</option>
                                                      @foreach ($project_codes as $code)
                                                         <option value="{{ $code['project_id'] }}">{{ $code['code'] }}</option>
                                                      @endforeach
                                                 </select>
                                             </td>
                                             <td><input name="summary[${rowCount}][sl_hours]" class="form-control sl_hours" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][al_hours]" class="form-control al_hours" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][unpaid_hours]" class="form-control unpaid_hours" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][start_time]" class="form-control" type="time" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][end_time]" class="form-control" type="time" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][break]" class="form-control" type="text" value="0.5" placeholder="TYPE.." /></td>
                                             <td><input name="summary[${rowCount}][total_hours]" class="form-control total_hours" readonly /></td>
                                             <td><button type="button" class="btn btn-danger remove-row">Remove</button></td>
                                         </tr>`;
                                     
                                     tableBody.insertAdjacentHTML('beforeend', newRow);
                                 });
                                 document.addEventListener('click', function (e) {
                                     if (e.target.classList.contains('remove-row')) {
                                         const row = e.target.closest('tr');
                                         const tableBody = document.querySelector('#project-daily-summary tbody');
                                         if (tableBody.children.length > 1) {
                                             row.remove();
                                         } else {
                                             alert('At least one row must remain.');
                                         }
                                     }
                                 });
                              </script>
                           <div class="row mb-3">

                              <div class="form-group claim-section">

                                 <label for="claims">Claims</label>

                                 <div class="travel_allowance">

                                    <input type="checkbox" name="travel_allowance" id="travel_allowance" value="1" @if($timesheet->travel_allowance ==1) checked @endif/>

                                    <label for="travel_allowance">Travel Allowance</label>

                                 </div>

                                 <div class="lafa_allowance">

                                    <input type="checkbox" name="lafa_allowance" id="lafa_allowance" value="1" @if($timesheet->lafa_allowance ==1) checked @endif />

                                    <label for="lafa_allowance">Lafa Allowance</label>

                                 </div>

                              </div>

                           </div>

                           <div class="row mt-3 mb-1">

                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <input type="checkbox" name="confirm_information" id="confirm_information" value="1" checked />

                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.</label>

                                 </div>

                                 <label id="confirm_information-error" class="error" for="confirm_information"></label>

                              </div>

                              

                           </div>

                           <div class="row float-end">

                              <div class="form-group">

                                 <input type="submit" class="btn btn-primary" name="submit" value="UPDATE FOR APPROVAL" />

                              </div>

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