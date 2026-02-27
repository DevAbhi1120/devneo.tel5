@extends('layouts.construction_manager.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
      <div class="float-end">
          <a href="javascript:history.back()" class="btn btn-primary text-uppercase"><i class="fa-solid fa-arrow-left"></i>Back</a>
      </div>
   </div>
</div>
<section class="content diary">
   <div class="row">
      <div class="col-md-2">
         <label>Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-2">
         <label>Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-2">
         <label>Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     @if($count == 0)
                        <div class="row">
                           <section class="dailydiaryentry-labour-section-hire mt-4">
                                 <div class="title-labour-entry-page">
                                    <h2 class="text-uppercase text-center">Labour-HIRE</h2>
                                 </div>
                                 <form action="{{ route('construction.manager.diary.labour.store',[$date,$user_id,$type,$uid]) }}" method="post" name="labour_diary_add" id="labour_diary_add" class="needs-validation" novalidate >
                                    @csrf
                                    <div class="tableform-maincontainer">
                                       <div class="tableform_block mt-2 table-responsive">
                                          <table class="table" id="labour_table">
                                             <thead class="table-light text-uppercase text-color">
                                             <tr>
                                                <th>Employee</th>
                                                <th>Start</th>
                                                <th>Break</th>
                                                <th>Hours</th>
                                                <th>Finish</th>
                                                <th>Code</th>
                                                <th>Hours</th>
                                                <th></th>
                                                <th>Travel</th>
                                                <th colspan="2">Supplier</th>
                                             </tr>
                                             </thead>
                                             <tbody>
                                             <tr class="list_form_table" id="list_form_table_1">
                                                <td>
                                                   <select name="labour[name][]" class="form-select employee_name" required>
                                                      <option value="">SELECT</option>
                                                      @if($employees)
                                                         @foreach ($employees as $employee)
                                                         <option value="{{ $employee['id'] }}">{{ $employee['name'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>
                                                <td><input type="text" name="labour[start_time][]"  class="form-control start_time" placeholder="---" required></td>
                                                <td><input type="text" name="labour[break_time][]" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="---" required></td>
                                                <td><input type="text" name="labour[hour][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control" placeholder="---" required></td>
                                                <td><input type="text" name="labour[finish][]"  class="form-control start_time" placeholder="---" required></td>
                                                <td>
                                                   <select name="labour[code][0][1][]" class="form-select" required>
                                                      <option value="">SELECT</option>
                                                      @if($projects)
                                                         @foreach ($projects as $project)
                                                         <option value="{{ $project['id'] }}">{{ $project['project_number'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>
                                                <td><input type="text" name="labour[code_hour][0][1][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control" placeholder="Type" required></td>
                                                <td><i class="fa-solid fa-circle-plus add_more_code"></i></td>
                                                <td>
                                                    
                                                   <div><input type="checkbox" id="md_checkbox_4" name="labour[travel][]" value="1">
                                                   <label for="md_checkbox_4" class="form-label">Company</label></div> 
                                                   
                                                   <div><input type="checkbox" id="md_checkbox_3" checked="" name="labour[travel][]" value="2">
                                                      <label for="md_checkbox_3" class="form-label">Private</label></div>
                                                    
                                                  <!--<table>-->
                                                  <!--    <tr>-->
                                                  <!--    <td>-->
                                                           
                                                  <!--    </td>-->
                                                  <!--    </tr>-->
                                                  <!--    <tr>-->
                                                  <!--    <td> </td>-->
                                                  <!-- </tr>-->

                                                  <!--</table>-->
                                                  
                                                </td>
                                                     
                                                  
                                                  <!--  <select name="labour[travel][]" class="form-select" required>
                                                      <option value="">SELECT</option>
                                                      <option value="1">Company</option>
                                                      <option value="2">Private</option>
                                                   </select> -->
                                                </td>

                                                <td>
                                                   <select name="labour[supplier][]" class="form-select" required>
                                                      <option value="">SELECT</option>
                                                      @if($suppliers)
                                                         @foreach ($suppliers as $supplier)
                                                            <option value="{{ $supplier['id'] }}">{{ $supplier['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                <td>
                                                   <i class="fa-solid fa-message"></i>
                                                </td>
                                             </tr>
                                             </tbody>


                                          </table>
                                       </div><!-- end tableform_block -->
                                       <a href="javascript:void(0)" class="next_row_btn"><i class="fa-solid fa-circle-plus add-row-t"></i></a>
                                    </div><!-- end tableform-maincontainer -->
                                    <div class="block2-btn-labourcolumns mt-4">
                                          <div class="fields_col">
                                             <textarea class="form-control required" name="notes" id="notes" rows="3" placeholder="DAY NOTES"></textarea>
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
                              <a class="btn btn-primary" href="{{ route('construction.manager.diary.list') }}">Back</a>
                           </div>
                        </div>
                     @else
                        <div class="row m-0">
                           <p class="info text-center">This date has been already diary labour hire added.</p>
                        </div>
                        <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary" href="{{ route('construction.manager.diary.list') }}">Back</a>
                           </div>
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
@section('flash')
@include('construction_manager.flash_message.message')
@endsection
