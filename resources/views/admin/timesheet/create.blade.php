@extends('layouts.admin.master.master',['layout'=>'timesheet'])
@section('title', 'NEO Create Timesheet Upload')
@section('content')
<style>
   .select2-container--default .select2-selection--single
   {
      padding: 6px 8px !important;
   }
   .width-auto {
      width: 100px !important;
   }
   table .select2-container{
      width: 120px !important;
      font-family: Arial, sans-serif;
   }
</style>
<div class="content-header create leave">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">Create Timesheet Upload</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li> 
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.timesheet.list.index') }}"><i class="fa fa-file-text"></i> Timesheet Upload List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Create Timesheet Upload</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="float-end">
		 <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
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
                     <form name="add-timesheet" id="add-timesheet" method="post" action ="{{ route('admin.timesheet.user.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-12">
                           <div class="row mb-1">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="employee_name">Employee Name</label>
                                    <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                                    <input type="hidden" name="employee_name" class="form-control" value="{{ Auth::user()->id }}">
                                    <!-- <select name="employee_name" id="employee_name" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Employee Name" style="width: 100%;" tabindex="-1" aria-hidden="true">
                                       <option value="">Employee Name</option>
                                       @if($only_field_workers)
                                          @foreach($only_field_workers as $worker)
                                             <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                          @endforeach
                                       @endif
                                    </select> -->
                                 </div>
                              </div>
                              <div class="col-lg-4">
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
                              <div class="col-lg-4">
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
                                             <th>Action</th>
                                          </tr>
                                       </thead>
                                       <tbody id="tableBody">
                                          <tr class="project-row">
                                                <td><input name="summary[0][rl_hours]" class="form-control width-auto rl_hours" step="0.01" type="number" placeholder="TYPE.." /></td>
                                                <td>
                                                   <select name="summary[0][project_code]" id="project_code_[0]" class="select2">
                                                      <option value="">Select</option>
                                                      @foreach ($project_codes as $code)
                                                         <option value="{{ $code['project_id'] }}">{{ $code['code'] }}</option>
                                                      @endforeach
                                                   </select>
                                                   <label id="project_code_0-error" class="error project-code-err" for="project_code_0"></label>
                                                </td>
                                                <td><input name="summary[0][job_number]" class="form-control width-auto job_number" step="0.01" type="number" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][sl_hours]" step="0.01" type="number" class="form-control width-auto sl_hours" type="number" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][al_hours]" step="0.01" type="number" class="form-control width-auto al_hours" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][unpaid_hours]"  type="number" step="0.01" class="form-control width-auto unpaid_hours" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][start_time]" id="start_time_0" class="form-control width-auto" type="time" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][end_time]" id="end_time_0" class="form-control width-auto" type="time" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][break_start_time]" id="break_start_time_0" class="form-control width-auto" type="time" placeholder="TYPE.." /></td>
                                                <td><input name="summary[0][break_end_time]" id="break_end_time_0" class="form-control width-auto" type="time" placeholder="TYPE.." /></td>
                                                <td>
                                                   <select name="summary[0][project_region_id]" id="project_region_id_[0]" class="select2">
                                                      <option value="">Select Area</option>
                                                      @foreach ($project_region as $code)
                                                         <option value="{{ $code['id'] }}">{{ $code['name'] }}</option>
                                                      @endforeach
                                                   </select>
                                                   <label id="project_region_id_0-error" class="error project-code-err" for="project_region_id_0"></label>
                                                </td>
                                                <td><input name="summary[0][total_hours]" class="form-control width-auto total_hours" readonly /></td>
                                                <td><button type="button" class="btn btn-primary" id="add-row">Add</button></td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="row mb-3">
                              <div class="form-group claim-section">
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
                           <div class="col-lg-6">
                               <div class="form-group">
                                 <label for="no_of_day" class="mb-2">Signature <span class="danger">*</span></label>
                                 <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />
                                 <label id="user_signature-error" class="error" for="user_signature"></label>
                               </div>
                                  @if ($errors->has('user_signature'))
                                      <span class="text-danger error">{{ $errors->first('user_signature') }}</span>
                                  @endif
                           </div>
                           <div class="row mt-3 mb-1">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <input type="checkbox" name="confirm_information" id="confirm_information" value="1" />
                                    <label for="confirm_information">By ticking this box I confirm that the information detailed above is true and correct.<span class="danger">*</span></label>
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
   <script>
      let projectCodes = @json($project_codes);
      let projectRegion = @json($project_region);
   </script>
</section>
@endsection