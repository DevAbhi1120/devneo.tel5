@extends('layouts.contract.master.master',['layout'=>'timesheet'])

@section('title', 'NEO Create Timesheet Upload')

@section('content')

<div class="content-header create leave">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">Create Timesheet Upload</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('contract.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>


                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('contract.dashboard') }}"><i

                     class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                 

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('contract.timesheet.list.index') }}"><i

                     class="fa fa-file-text"></i> Timesheet Upload List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> Create Timesheet Upload</li>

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

                     <form name="add-timesheet" id="add-timesheet" method="post" action ="{{ route('contract.timesheet.user.store') }}" enctype="multipart/form-data">

                        @csrf

                        <div class="col-12">

                           <div class="row mb-1">

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="employee_name">Employee Name</label>

                                    <select name="employee_name" id="employee_name" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Employee Name" style="width: 100%;" tabindex="-1" aria-hidden="true">

                                       <option value="">Employee Name</option>

                                       @if($only_field_workers)

                                          @foreach($only_field_workers as $worker)

                                             <option value="{{ $worker->id }}">{{ $worker->name }}</option>

                                          @endforeach

                                       @endif

                                    </select>

                                 </div>

                              </div>

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="assigned_to">Assigned to <span class="danger">*</span></label>

                                    <select name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Manager" style="width: 100%;" tabindex="-1" aria-hidden="true">

                                       <option value="">Select Manager</option>

                                       @if($project_managers)

                                          @foreach($project_managers as $manager)

                                             <option value="{{ $manager->id }}">{{ $manager->name }}</option>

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

                           <div class="row mb-1">

                                <div class="col-6">
                                 <div class="form-group">

                                    <label for="timesheet_date">Date of Timesheet<span class="danger">*</span></label>

                                    <input type="text" name="timesheet_date" id="timesheet_date" class="form-control" placeholder="Date of Timesheet" />

                                 </div>

                                 @if ($errors->has('timesheet_date'))

                                    <span class="text-danger error">{{ $errors->first('timesheet_date') }}</span>

                                 @endif

                              </div>

                           </div>

                           <div class="row mb-1">

                              <div class="box-header">

                                 <h4 class="box-title">Daily Summary</h4>

                              </div>

                              {{-- <div class="col-12 mt-2">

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

                                       @if($projects)

                                          @foreach($projects as $project)

                                             <tr>

                                                <td>
                                                   <input name="summary[{{ $project->id }}][rl_hours]" data-projectid="{{ $project->id }}" id="rl_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 24 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control rl_hours" placeholder="TYPE.." /></td>
                                                <td>

                                                   <select name="summary[{{ $project->id }}][project_code]" id="project_code_{{ $project->id }}" class="select2">

                                                      <option value="">Select</option>

                                                      @foreach ($project_codes as $code)

                                                         <option value="{{ $code['project_id'] }}">{{ $code['code'] }}</option>

                                                      @endforeach

                                                   </select>

                                                   <label id="project_code_{{ $project->id }}-error" class="error project-code-err" for="project_code_{{ $project->id }}"></label>

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][sl_hours]" data-projectid="{{ $project->id }}" id="sl_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control sl_hours" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][al_hours]" data-projectid="{{ $project->id }}" id="al_hours_{{ $project->id }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control al_hours" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][unpaid_hours]" data-projectid="{{ $project->id }}" id="unpaid_hours_{{ $project->id }}" class="form-control unpaid_hours" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" placeholder="TYPE.." />

                                                </td>

                                                 <td>

                                                   <input name="summary[{{ $project->id }}][start_time]" data-projectid="{{ $project->id }}" id="start_time_{{ $project->id }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][end_time]" data-projectid="{{ $project->id }}" id="end_time_{{ $project->id }}" class="form-control unpaid_hours" type="time" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][break]" data-projectid="{{ $project->id }}" id="break_{{ $project->id }}" class="form-control" type="text" value="0.5" placeholder="TYPE.." />

                                                </td>

                                                <td>

                                                   <input name="summary[{{ $project->id }}][total_hours]" id="total_hours_{{ $project->id }}" class="form-control total_hours" readonly/>

                                                </td>

                                             </tr>

                                          @endforeach

                                       @endif

                                       

                                    </tbody>

                                 </table>

                              </div> --}}
                             
                             {{-- 3 --}}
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
                           </div>

                           <div class="row mb-3">

                              <div class="form-group claim-section">

                                 <label for="claims">Claims</label>

                                 <div class="travel_allowance">

                                    <input type="checkbox" name="travel_allowance" id="travel_allowance" value="1" />

                                    <label for="travel_allowance">Travel Allowance</label>

                                 </div>

                                 <div class="lafa_allowance">

                                    <input type="checkbox" name="lafa_allowance" id="lafa_allowance" value="1" />

                                    <label for="lafa_allowance">Lafa Allowance</label>

                                 </div>

                              </div>

                           </div>

                           <div class="row mt-3 mb-1">

                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <input type="checkbox" name="confirm_information" id="confirm_information" value="1" />

                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.</label>

                                 </div>

                                 <label id="confirm_information-error" class="error" for="confirm_information"></label>

                              </div>

                              

                           </div>

                           <div class="row float-end">

                              <div class="form-group">

                                 <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT FOR APPROVAL" />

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