@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<style>
   .error-field {
      border: 2px solid red !important;
      border-radius: 4px;
   }
   .form-select{
      background-image: none !important;
   }
   .date-col-i-i{
      position: relative;
   }
   #clear_labour_hire_date{
      position:absolute; right:10px; top:2px; cursor:pointer; display:none; font-size:18px; color:#999;
   }
   .select2-container--default {
      width: 150px !important;
   }
</style>
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
      {{-- <div class="float-end">
          <a href="javascript:history.back()" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a>
      </div> --}}
   </div>
</div>
<section class="content diary">
   <div class="row">
      <div class="col-md-3">
         <label class="text-uppercase text-color">Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-3">
         <label class="text-uppercase text-color">Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-3">
         <label class="text-uppercase text-color">Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      <div class="col-md-3 position-relative">
         <span class="text-uppercase text-color">Use Copy Template</span>
         <div class="date-col-i-i">
         <input type="text" name="diary_date" id="diary_labour_hire_date" required 
               class="form-select diary_labour_date pe-5" placeholder="SELECT DATE" />
         <span id="clear_labour_hire_date">✕</span>
         </div>
      </div>
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     @if($count == 0)
                        <div class="row">
                           <section class="dailydiaryentry-labour-section-hire mt-4">
                                 <div class="title-labour-entry-page" style="position:relative; padding:15px 30px 15px 30px; border-radius: 10px">
                                    <h2 class="text-uppercase text-center">Labour-HIRE</h2>
                                 </div>
                                 <form action="{{ route('admin.diary.labour.store',[$date,$user_id,$type,$uid]) }}" method="post" name="labour_hire_diary_add" id="labour_hire_diary_add" class="needs-validation labour-hire-form" novalidate >
                                    @csrf
                                    <div class="tableform-maincontainer">
                                       <div class="tableform_block mt-2 table-responsive">
                                          <table class="table" id="labour_hire_table">
                                             <thead class="table-light text-uppercase text-color">
                                             <tr>
                                                <th>Employee</th>
                                                <th>Supplier</th>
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
                                                         <option value="{{ $employee['id'] }}">{{ $employee['name'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                   
                                                </td>
                                                <td>
                                                   <select name="labour[supplier][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($suppliers)
                                                         @foreach ($suppliers as $supplier)
                                                            <option value="{{ $supplier['id'] }}">{{ $supplier['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                   
                                                </td>
                                                <td><input type="time" name="labour[start_time][]"  class="form-control start_time" placeholder="---" required></td>
                                                <td><input type="text" name="labour[break_time][]" value="0.5" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control break_time" placeholder="---" required></td>
                                                <td><input type="time" name="labour[finish][]"  class="form-control finish_time" placeholder="---" required></td>
                                                <td><input type="text" name="labour[hour][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---" required></td>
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
                                                   <input type="text" name="labour[code_hour][0][1][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type" required>
                                                </td>
                                                <td>
                                                   <i class="fa-solid fa-circle-plus labour-hire-add_more" style="color:green; font-size:20px !important"></i><div class="error"></div>
                                                </td>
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
                                                </td>
                                             </tr>
                                             </tbody>
                                          </table>
                                       </div>
                                       <a href="javascript:void(0)" class="labour_hire_add_row"><i class="fa-solid fa-circle-plus add-row-t" style="color:green"></i></a>
                                    </div>
                                    <div class="block2-btn-labourcolumns mt-4">
                                       <div class="fields_col">
                                          <label for="">NOTES</label>
                                          <textarea class="form-control required" name="notes" id="notes" rows="3" placeholder="NOTES"></textarea>
                                       </div>
                                       <div class="fields_buttons">
                                          <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                                          <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all neo labour">
                                       </div>
                                    </div>
                                 </form>
                              </div>
                           </section>
                        </div>
                        <div class="row mt-3">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                           </div>
                        </div>
                     @else

                     <div class="row mt-3">
                        <div class="form-group d-flex align-items-center justify-content-center">
                           <button type="button" id="backAndSave" class="btn btn-primary">Back</button>
                        </div>
                     </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <script>
   </script>
   <script>
      let labourLeaveCode = @json($labourLeaveCode);
      let employees = @json($employees);
      let suppliers = @json($suppliers);
   </script>
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection