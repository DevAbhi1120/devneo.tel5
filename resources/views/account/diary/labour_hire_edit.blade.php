@extends('layouts.account.master.master',['layout'=>'diary'])

@section('title', 'NEO Edit Daily Diary Entry')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title">Edit Daily Diary Entry</h3>

      </div>

   </div>

</div>

<section class="content diary">



   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <div class="box-body d-block px-0">

                    

                     <div class="row">

                        <section class="dailydiaryentry-labour-section-hire mt-4">

                              <div class="title-labour-entry-page">

                                 <h2 class="text-uppercase text-center">Labour-HIRE</h2>

                              </div>

                              <form action="{{ route('account.diary.labour.update',[$date,$user_id,$type]) }}" method="post" name="labour_diary_add" id="labour_diary_add" class="needs-validation" novalidate >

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

                                             <th>Code</th>

                                             <th>Hours</th>

                                             <th></th>

                                             <th>Allowances</th>

                                             <th colspan="2">Supplier</th>

                                            </tr>

                                          </thead>

                                          <tbody>

                                             @if($diarylabours)

                                                @foreach ($diarylabours as $diarylabour)

                                                <tr class="list_form_table" id="list_form_table_{{ $loop->iteration }}">

                                                   <td>

                                                      <select name="labour[name][]" class="form-select employee_name required">

                                                         <option value="">SELECT</option>

                                                         @if($employees)

                                                            @foreach ($employees as $employee)

                                                               <option value="{{ $employee['id'] }}" @if($diarylabour->employee_id == $employee['id']) selected @endif>{{ $employee['name'] }}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>

                                                   </td>

                                                   <td><input type="text" name="labour[start_time][]" value="{{ $diarylabour->start_time }}" class="form-control start_time required" placeholder="---"></td>

                                                   <td><input type="text" name="labour[break_time][]" value="{{ $diarylabour->break_time }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control required" placeholder="---"></td>

                                                   <td><input type="text" name="labour[hour][]" value="{{ $diarylabour->hour }}"  oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control required" placeholder="---"></td>

                                                   <td>

                                                      <select name="labour[code][{{ $loop->index }}][1][]" class="form-select required">

                                                         <option value="">SELECT</option>

                                                         @if($projects)

                                                            @foreach ($projects as $project)

                                                               <option value="{{ $project['id'] }}" @if($diarylabour->hourcode->count() > 0) @if ($diarylabour->hourcode->first()->code_id == $project['id']) selected @endif @endif>{{ $project['project_number'] }}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>

                                                   </td>

                                                   <td><input type="text" name="labour[code_hour][{{ $loop->index }}][1][]" value="{{ $diarylabour->hourcode->first()->hour }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control required" placeholder="Type"></td>

                                                   <td><i class="fa-solid fa-circle-plus add_more_code"></i></td>

                                                   <td>

                                                      <select name="labour[allowance][]" class="form-select required">

                                                         <option value="">SELECT</option>

                                                         <option value="1"  @if($diarylabour->allowance == 1) selected @endif>Travel</option>

                                                         <option value="2"  @if($diarylabour->allowance == 2) selected @endif>LAFA</option>

                                                         <option value="3"  @if($diarylabour->allowance == 3) selected @endif>KM Charge</option>

                                                         <option value="4"  @if($diarylabour->allowance == 4) selected @endif>Meal</option>

                                                      </select>

                                                   </td>

                                                

                                                   <td>

                                                      <select name="labour[supplier][]" class="form-select required">

                                                         <option value="">SELECT</option>

                                                         @if($suppliers)

                                                            @foreach ($suppliers as $supplier)

                                                               <option value="{{ $supplier['id'] }}"  @if($diarylabour->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>

                                                   <td>

                                                      <i class="fa-solid fa-message"></i>

                                                   </td>

                                                </tr>



                                                @if($diarylabour->hourcode->count() > 1)

                                                         @php 

                                                               $i = $loop->index;

                                                         @endphp

                                                      @foreach ($diarylabour->hourcode->skip(1)  as $item)

                                                         <tr>

                                                            <td></td>

                                                            <td></td>

                                                            <td></td>

                                                            <td></td>

                                                            <td>

                                                                  <select name="labour[code][{{$i}}][1][]" class="form-select" required>

                                                                     <option value="">SELECT</option>

                                                                     @if($projects)

                                                                        @foreach ($projects as $project)

                                                                           <option value="{{ $project['id'] }}"  @if ($item->code_id == $project['id']) selected @endif>{{ $project['project_number'] }}</option>

                                                                        @endforeach

                                                                     @endif

                                                                  </select>

                                                            </td>

                                                            <td><input type="text" name="labour[code_hour][{{$i}}][1][]" value="{{ $item->hour }}" required oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control " placeholder="Type"></td>

                                                            <td><i class="fa-solid remove_labour_code fas fa-trash-alt"></i></td>

                                                            <td></td>

                                                            <td></td>

                                                            <td></td>

                                                         </tr>

                                                      @endforeach

                                                      @endif

                                        

                                                @endforeach

                                             @endif

                                              </tbody>

                                          

                                         

                                         </table>

                                    </div><!-- end tableform_block -->						

                                    <a href="javascript:void(0)" class="next_row_btn"><i class="fa-solid fa-circle-plus add-row-t"></i></a>

                                 </div><!-- end tableform-maincontainer -->

                                 <div class="block2-btn-labourcolumns mt-4">

                                       <div class="fields_col"> 

                                          <textarea class="form-control required" name="notes" id="notes" rows="3" placeholder="DAY NOTES">@if($diarylabours) {{ $diarylabour->first()->notes ?? '' }} @endif</textarea>

                                       </div>

                                       <div class="fields_buttons"> 

                                          <input type="button" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">

                                          <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all neo labour">

                                       </div>

                                 </div>

                              </form>

                           </div>

                          

                        </section>

                        

                     </div>  

                     <div class="row">

                        <div class="form-group d-flex align-items-center justify-content-center">

                           <a class="btn btn-primary" href="{{ route('account.diary.list') }}">Back</a>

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

@section('flash')

@include('account.flash_message.message')

@endsection