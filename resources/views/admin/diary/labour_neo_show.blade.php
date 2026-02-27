@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO  Daily Labour Neo Diary Entry')
@section('content')
<style>
   .select2-container--default {
      width: 150px !important;
   }
</style>
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Daily Labour Neo Diary Entry</h3>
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
                           <section class="dailydiaryentry-labour-section mt-4">
                                 <div class="title-labour-entry-page">
                                    <h2 class="text-uppercase text-center">NEO - Labour</h2>
                                 </div>
                                 <form action="{{route('admin.diary.labour.update',[$date,$user_id,$type,$uid])}}" method="post" name="labour_diary_add" id="labour_diary_add" class="needs-validation" novalidate >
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
                                                <th >Travel</th>
                                                <th>Action</th>
                                             </tr>
                                             </thead>
                                             <tbody>  
                                                @if($diarylabours)
                                                   @foreach ($diarylabours as $index => $diarylabour)
                                                      <tr class="main-row" data-row-id="{{$index+1}}">
                                                         <td>
                                                            <select disabled class="form-select employee_name select2" required>
                                                               <option value="">SELECT</option>
                                                               @if($employees)
                                                                  @foreach ($employees as $employee)
                                                                  <option value="{{ $employee->id }}" @if($diarylabour->employee_id == $employee->id) selected @endif>{{ $employee->name }}</option>
                                                                  @endforeach
                                                               @endif
                                                            </select>
                                                         </td>
                                                         <td>
                                                            <input type="text" disabled value="{{ $diarylabour->start_time }}" class="form-control start_time " placeholder="---" />
                                                         </td>
                                                         <td>
                                                            <input type="text" disabled value="{{ isset($diarylabour->break_time) && $diarylabour->break_time ? number_format($diarylabour->break_time, 1) : 0.5 }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control break_time" placeholder="---">
                                                         </td>
                                                         <td>
                                                            <input type="text" disabled value="{{ $diarylabour->finish }}" class="form-control finish_time " placeholder="---" />
                                                         </td>
                                                         <td>
                                                            <input type="text" disabled name="labour[hour][]" value="{{ isset($diarylabour->hour) && $diarylabour->hour ? $diarylabour->hour : 0 }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control total_time" placeholder="---">
                                                         </td>
                                                         @if($diarylabour->hourcode)
                                                            <td class="code_style">
                                                                  @php $firstCode = $diarylabour->hourcode->first(); @endphp
                                                                  <select disabled class="form-select select2">
                                                                     <option value="">SELECT</option>
                                                                     @foreach ($labourLeaveCode as $LCode)
                                                                        <option value="{{ $LCode['id'] }}" @if (isset($firstCode->code_id) && $firstCode->code_id == $LCode['id']) selected @endif>
                                                                              {{ $LCode['code'] }}
                                                                        </option>
                                                                     @endforeach
                                                                  </select>
                                                            </td>
                                                            <td class="code_style">
                                                                  <input type="text" disabled value="{{ isset($firstCode->hour) && $firstCode->hour ? $firstCode->hour : '' }}" class="form-control hours_per_code total_code_hour" placeholder="Type">
                                                            </td>
                                                         @endif
                                                         <td>
                                                            <div class="form-check">
                                                               <input type="checkbox" disabled @if($diarylabour->travel == 1) checked @endif value="1" class="form-check-input" id="labour_travel_{{$index}}_0" data-group="{{$index}}">
                                                               <label class="form-check-label" for="labour_travel_{{$index}}_0">Company</label>
                                                            </div>
                                                            <div class="form-check">
                                                               <input type="checkbox" disabled @if($diarylabour->travel == 2) checked @endif value="2" class="form-check-input" id="labour_travel_{{$index}}_1" data-group="{{$index}}">
                                                               <label class="form-check-label" for="labour_travel_{{$index}}_1">Private</label>
                                                            </div>
                                                         </td>
                                                         @if($index == 0)
                                                         <td>
                                                            <a href="{{ route('admin.diary.labour.edit',[$date,$user_id,$type,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
                                                         </td>
                                                         @endif
                                                      </tr>
                                                      @if($diarylabour->hourcode->count() > 1)
                                                         @php $i = $loop->index; @endphp
                                                         @foreach ($diarylabour->hourcode->skip(1) as $item)
                                                            <tr class="extra-code-row" data-row-id="{{ $index + 1 }}">
                                                                  <td colspan="5"></td>
                                                                  <td class="code_style">
                                                                     <select disabled class="form-select select2" >
                                                                        <option value="">SELECT</option>
                                                                        @foreach ($labourLeaveCode as $LCode)
                                                                              <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>
                                                                                 {{ $LCode['code'] }}
                                                                              </option>
                                                                        @endforeach
                                                                     </select>
                                                                  </td>
                                                                  <td class="code_style">
                                                                     <input type="text" disabled value="{{ $item->hour }}" class="form-control hours_per_code" placeholder="Type">
                                                                  </td>
                                                            </tr>
                                                         @endforeach
                                                      @endif
                                                   @endforeach
                                                @endif
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <div class="block2-btn-labourcolumns mt-4">
                                       <div class="fields_col">
                                          <label for="">NOTES</label>
                                          <textarea class="form-control" disabled id="notes" rows="3" placeholder="NOTES">{{$diarylabour->notes}}</textarea>
                                       </div>
                                    </div>
                                 </form>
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
   </div>
   {{-- <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                     <div class="box-body d-block px-0">
                        <div class="row">
                           <section class="dailydiaryentry-labour-section mt-4">
                              <div class="title-labour-entry-page">
                                 <h2 class="text-uppercase text-center">Labour - NEO</h2>
                              </div>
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
                                             <th>Travel</th>
                                             <th></th>
                                          </tr>
                                          </thead>
                                          <tbody>
                                          @if($diarylabours->count() > 0)
                                             @foreach ($diarylabours as $index => $diarylabour)
                                             <tr class="list_form_table" id="list_form_table_1">
                                                <td>
                                                   <p class="info">{{ getusername($diarylabour->employee_id) ?? '' }}</p>
                                                </td>
                                                <td>
                                                   <p class="info">{{ $diarylabour->start_time ?? '' }}</p>
                                                </td>
                                                <td>
                                                   <p class="info">{{ $diarylabour->break_time ?? '' }}</p>
                                                </td>
                                                <td>
                                                   <p class="info">{{ $diarylabour->finish ?? '' }}</p>
                                                </td>
                                                <td>
                                                   <p class="info">{{ $diarylabour->hour ?? '' }}</p>
                                                </td>
                                                @if($diarylabour->hourcode)
                                                   <td class="code_style">
                                                      @php $firstCode = $diarylabour->hourcode->first(); @endphp
                                                      <select class="form-select" disabled>
                                                         <option value="">SELECT</option>
                                                         @foreach ($labourLeaveCode as $LCode)
                                                            <option value="{{ $LCode['id'] }}" @if (isset($firstCode->code_id) && $firstCode->code_id ? $firstCode->code_id : '' == $LCode['id']) selected @endif>
                                                                  {{ $LCode['code'] }}
                                                            </option>
                                                         @endforeach
                                                      </select>
                                                   </td>
                                                   <td class="code_style">
                                                         <input value="{{ isset($firstCode->hour) && $firstCode->hour ? $firstCode->hour : '' }}" class="form-control" readonly>
                                                   </td>
                                                @endif
                                                <td>
                                                   @if($diarylabour->travel == 1) <p class="info">Company</p>@endif
                                                   @if($diarylabour->travel == 2) <p class="info">Private</p>@endif
                                                </td>
                                                @if($index == 0)
                                                <td>
                                                   <a href="{{ route('admin.diary.labour.edit',[$date,$user_id,$type,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
                                                </td>
                                                @endif
                                             </tr>
                                             
                                             @if($diarylabour->hourcode->count() > 1)
                                                @php $i = $loop->index; @endphp
                                                @foreach ($diarylabour->hourcode->skip(1) as $item)
                                                   <tr class="extra-code-row" data-row-id="{{ $index + 1 }}">
                                                         <td colspan="5"></td>
                                                         <td class="code_style">
                                                            <select class="form-select" disabled>
                                                               <option value="">SELECT</option>
                                                               @foreach ($labourLeaveCode as $LCode)
                                                                     <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>
                                                                        {{ $LCode['code'] }}
                                                                     </option>
                                                               @endforeach
                                                            </select>
                                                         </td>
                                                         <td class="code_style">
                                                            <input value="{{ $item->hour }}" class="form-control" readonly>
                                                         </td>
                                                   </tr>
                                                @endforeach
                                             @endif
                                             @endforeach
                                          @endif
                                          </tbody>
                                       </table>
                                    </div>
                                 </div>
                                 <div class="block2-btn-labourcolumns mt-4">
                                    <div class="fields_col">
                                       <textarea class="form-control" readonly name="notes" id="notes" rows="3" placeholder="DAY NOTES">{{$diarylabour->notes}}</textarea>
                                    </div>
                                 </div>
                        </section>
                        </div>
                        <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary" href="{{ route('admin.diary.list') }}">Back</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div> --}}
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection
