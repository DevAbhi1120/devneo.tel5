@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Edit Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Edit Daily Diary Entry</h3>
      </div>
      <div class="float-end">
          {{-- <a href="javascript:history.back()" class="btn btn-primary text-uppercase">Back</a> --}}
      </div>
   </div>
</div>
<section class="content diary">
   <div class="row">
      <div class="col-md-2">
         <label class="text-uppercase text-color">Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-2">
         <label class="text-uppercase text-color">Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-2">
         <label class="text-uppercase text-color">Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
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
                                 <form action="{{ route('admin.diary.labour.update',[$date,$user_id,$type,$uid]) }}" method="post" name="labour_hire_diary_edit" id="labour_hire_diary_edit" class="needs-validation" novalidate >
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
                                             @if($diarylabours)
                                                @foreach ($diarylabours as $index => $diarylabour)
                                                   <tr class="main-row" data-row-id="{{$index}}">
                                                      <td>
                                                         <select name="labour[name][]" class="form-select employee_name select2" required>
                                                            <option value="">SELECT</option>
                                                            @if($employees)
                                                               @foreach ($employees as $employee)
                                                               <option value="{{ $employee['id'] }}"  @if($diarylabour->employee_id == $employee['id']) selected @endif>{{ $employee['name'] }}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <select name="labour[supplier][]" class="form-select select2" required>
                                                            <option value="">SELECT</option>
                                                            @if($suppliers)
                                                               @foreach ($suppliers as $supplier)
                                                                  <option value="{{ $supplier['id'] }}" @if($diarylabour->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <input type="time" name="labour[start_time][]" value="{{ $diarylabour->start_time }}" class="form-control start_time" placeholder="---" required>
                                                      </td>
                                                      <td>
                                                         <input type="text" name="labour[break_time][]" value="{{ isset($diarylabour->break_time) && $diarylabour->break_time ? number_format($diarylabour->break_time, 1) : 0.5 }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control break_time" placeholder="---" required>
                                                      </td>
                                                      <td>
                                                         <input type="time" name="labour[finish][]"  class="form-control finish_time" value="{{ $diarylabour->finish }}" placeholder="---" required>
                                                      </td>
                                                      <td>
                                                         <input type="text" value="{{ $diarylabour->hour }}" name="labour[hour][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---" required>
                                                      </td>
                                                      <td>
                                                         <select name="labour[code][{{$index}}][]" class="form-select select2" required>
                                                            <option value="">SELECT</option>
                                                            @if($labourLeaveCode)
                                                               @foreach ($labourLeaveCode as $LCode)
                                                               <option value="{{ $LCode['id'] }}" @if($diarylabour->hourcode->count() > 0) @if ($diarylabour->hourcode->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code'] }}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>

                                                      <td>
                                                         <input type="text" value="{{ $diarylabour->hourcode->first()->hour }}" name="labour[code_hour][{{$index}}][1][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code total_code_hour" placeholder="Type" required>
                                                      </td>
                                                      <td>
                                                         <i class="fa-solid fa-circle-plus labour-hire-edit_more" style="color:green; font-size:20px !important"></i><div class="error"></div>
                                                      </td>
                                                      <td>
                                                         <div class="form-check">
                                                            <input type="checkbox" name="labour[travel][]" @if($diarylabour->travel == 1) checked @endif value="1" class="form-check-input" id="labour_travel_{{$index}}_0" data-group="{{$index}}">
                                                            <label class="form-check-label" for="labour_travel_{{$index}}_0">Company</label>
                                                         </div>
                                                         <div class="form-check">
                                                            <input type="checkbox" name="labour[travel][]" @if($diarylabour->travel == 2) checked @endif value="2" class="form-check-input" id="labour_travel_{{$index}}_1" data-group="{{$index}}">
                                                            <label class="form-check-label" for="labour_travel_{{$index}}_1">Private</label>
                                                         </div>
                                                      </td>
                                                      </td>
                                                      @if($index !== 0)
                                                            <td>
                                                               <i class="fa fa-trash-alt"></i>
                                                            </td>
                                                         @endif
                                                      {{-- <td>
                                                         <i class="fa-solid fa-message"></i>
                                                      </td> --}}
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
                                                               <td></td>
                                                               <td>
                                                                  <td>
                                                                     <select name="labour[code][{{$index}}][]" class="form-select select2" required>
                                                                        <option value="">SELECT</option>
                                                                           @foreach ($labourLeaveCode as $LCode)
                                                                              <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>
                                                                                 {{ $LCode['code'] }}
                                                                              </option>
                                                                           @endforeach
                                                                     </select>
                                                                  </td>
                                                                  <td><input type="text" value="{{ $item->hour }}" name="labour[code_hour][{{$index}}][1][]" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control hours_per_code" placeholder="Type" required></td>
                                                               <td><i class="fa-solid fa-circle-minus remove_labour_code" style="color: red"></i></td>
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
                                       </div>
                                       <a href="javascript:void(0)" class="labour_hire_edit_row"><i class="fa-solid fa-circle-plus add-row-t" style="color:green"></i></a>
                                    </div>
                                    <div class="block2-btn-labourcolumns mt-4">
                                          <div class="fields_col">
                                             <label for="">NOTES</label>
                                             <textarea class="form-control required" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diarylabour->notes}}</textarea>
                                          </div>
                                          <div class="fields_buttons">
                                             {{-- <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft"> --}}
                                             @if(isset($diarylabour->status) && $diarylabour->status != 7 && $diarylabour->status != 1)
                                                <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft" disabled>
                                             @endif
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
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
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