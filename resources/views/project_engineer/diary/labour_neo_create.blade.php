@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
      <div class="float-end">
          <a href="{{ route('project.engineer.diary.list') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a>
      </div>
   </div>
</div>
<section class="content diary">
   <div class="row mb-3">
      <div class="col-md-3">
         <label>Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-3">
         <label>Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-3">
         <label>Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      <div class="col-md-3">
         <span>Use Copy Template</span>
         <input type="text" name="diary_date" id="diary_labour_neo_date" required class="form-select diary_labour_date" placeholder="SELECT DATE" />
      </div>
  </div>
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                     <div class="box-body d-block px-0">
                        @if($count == 0)
                           <div class="row">
                              <section class="dailydiaryentry-labour-section mt-4">
                                    <div class="title-labour-entry-page" style="position:relative; padding:15px 30px 15px 30px; border-radius: 10px">
                                       <h2 class="text-uppercase text-center">Labour - NEO</h2>
                                    </div>
                                    {{-- <div class="group-fields-inner">
                                       <label class="text-uppercase d-block text-color mb-2">Daily Diary Date</label>
                                       <input type="text" name="diary_date" id="diary_date" required class="form-select" placeholder="SELECT DATE" />
                                    </div> --}}
                                    <form action="{{ route('project.engineer.diary.labour.store',[$date,$user_id,$type,$uid]) }}" method="post" name="labour_diary_add" id="labour_diary_add" class="needs-validation" novalidate >
                                       @csrf
                                       <div class="tableform-maincontainer">
                                          <div class="tableform_block mt-1 table-responsive">
                                             <table class="table" id="labour_table">
                                                <thead class="table-light text-uppercase text-color">
                                                <tr>
                                                   <th>Employee</th>
                                                   <th>Start</th>
                                                   <th>Break</th>
                                                   <th>Finish</th>
                                                   <th>Total Hours</th>
                                                   <th>Code</th>
                                                   <th>Hours Per Code</th>
                                                   <th></th>
                                                   <th colspan="2">Travel</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                   <tr class="main-row" data-row-id="1">
                                                      <td>
                                                         <select name="labour[name][]" class="form-select employee_name select2" required>
                                                            <option value="">SELECT</option>
                                                            @if($employees)
                                                               @foreach ($employees as $employee)
                                                               <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <input type="text" name="labour[start_time][]"  required class="form-control start_time " placeholder="---" />
                                                      </td>
                                                      <td><input type="text" name="labour[break_time][]" value="0.5" required onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control break_time" placeholder="---"></td>
                                                      <td><input type="text" name="labour[finish][]"  required class="form-control finish_time " placeholder="---" /></td>
                                                      <td><input type="text" readonly name="labour[hour][]" required oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---"></td>
                                                      <td>
                                                         <select name="labour[code][0][]" class="form-select select2" required>
                                                            <option value="">SELECT</option>
                                                            @if($labourLeaveCode)
                                                               @foreach ($labourLeaveCode as $LCode)
                                                               <option value="{{ $LCode['id'] }}">{{ $LCode['code'] }}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <input type="text" name="labour[code_hour][0][1][]" required oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code" placeholder="Type">
                                                      </td>
                                                      <td>
                                                         <i class="fa-solid fa-circle-plus addCodeHoursBtn" style="color:green"></i>
                                                         <div class="error"></div>
                                                     </td>
                                                      {{-- <td>
                                                            <i class="fa-solid fa-circle-plus add_more_code"></i>
                                                      </td> --}}
                                                      <td>
                                                         <div class="form-check">
                                                            <input type="checkbox" name="labour[travel][]" value="1" class="form-check-input" id="labour_travel_1_0" data-group="1">
                                                            <label class="form-check-label" for="labour_travel_1_0">Company</label>
                                                         </div>
                                                         <div class="form-check">
                                                            <input type="checkbox" name="labour[travel][]" value="2" class="form-check-input" id="labour_travel_1_1" data-group="1">
                                                            <label class="form-check-label" for="labour_travel_1_1">Private</label>
                                                         </div>
                                                     </td>
                                                      <td>
                                                         <i class="fa-solid fa-message"></i>
                                                         {{-- <i class="fa-sharp fa-solid fa-pen-to-square"></i> --}}
                                                         <i class="fa-regular fa-square-check"></i>
                                                      </td>

                                                      <td>
                                                         <i class="fa fa-trash-alt"></i>
                                                      </td>
                                                   </tr>
                                                </tbody>
                                             </table>
                                          </div>
                                          {{-- <button type="button" id="addRow">Add More</button> --}}
                                          <a href="javascript:void(0)" id="addRow"><i class="fa-solid fa-circle-plus add-row-t add_more_code" style="color:green"></i></a>
                                          {{-- <a href="javascript:void(0)" class="next_row_btn"><i class="fa-solid fa-circle-plus add-row-t"></i></a> --}}
                                       </div>
                                       <div class="block2-btn-labourcolumns mt-4">
                                          <div class="fields_col">
                                             <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="DAY NOTES"></textarea>
                                          </div>
                                          <div class="fields_buttons">
                                             <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                                             <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all neo labour">
                                          </div>
                                       </div>
                                    </form>
                              </section>
                           </div>
                           <div class="row mt-3">
                              <div class="form-group d-flex align-items-center justify-content-center">
                                 <a class="btn btn-primary" href="{{ route('project.engineer.diary.list') }}">Back</a>
                              </div>
                           </div>
                        @else
                           <div class="row m-0">
                              <p class="info text-center">This date has been already diary labour neo added.</p>
                           </div>
                           <div class="row">
                              <div class="form-group d-flex align-items-center justify-content-center">
                                 <a class="btn btn-primary" href="{{ route('project.engineer.diary.list') }}">Back</a>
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
   <script>
      let labourLeaveCode = @json($labourLeaveCode);
      let employees = @json($employees);
   </script>
</section>
@endsection
@section('flash')
@include('project_engineer.flash_message.message')
@endsection
