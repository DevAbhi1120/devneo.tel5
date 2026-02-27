@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Daily Diary Entry</h3>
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
                              <div class="tableform-maincontainer">
                                 <div class="tableform_block mt-2 table-responsive">
                                    <table class="table" id="labour_table">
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
                                          <th>Travel</th>
                                       </tr>
                                       </thead>
                                       <tbody>
                                       @if($diarylabours->count() > 0)
                                          @foreach ($diarylabours as $index => $diarylabour)
                                          <tr class="list_form_table" id="list_form_table_1">
                                             <td>
                                                <p class="info">{{ getHireUserName($diarylabour->employee_id) ?? '' }}</p>
                                             </td>
                                             <td>
                                                @if($diarylabour->supplier->count() > 0)
                                                   <p class="info">
                                                      {{ $diarylabour->supplier->name ?? '' }}
                                                   </p>
                                                @endif
                                             </td>
                                             <td>
                                                <p class="info">{{ $diarylabour->start_time ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diarylabour->break_time }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diarylabour->finish ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diarylabour->hour }}</p>
                                             </td>
                                             <td>
                                                <select class="form-select" disabled>
                                                   <option value="">SELECT</option>
                                                   @if($labourLeaveCode)
                                                      @foreach ($labourLeaveCode as $LCode)
                                                      <option value="{{ $LCode['id'] }}" @if($diarylabour->hourcode->count() > 0) @if ($diarylabour->hourcode->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code'] }}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                             </td>

                                             <td>
                                                <input type="text" value="{{ $diarylabour->hourcode->first()->hour }}" class="form-control"readonly>
                                             </td>
                                             <td>
                                                @if($diarylabour->travel == 1) <p class="info">Company </p>@endif
                                                @if($diarylabour->travel == 2) <p class="info">Private </p>@endif
                                             </td>
                                             @if($index == 0)
                                                <td>
                                                   <a href="{{ route('admin.diary.labour.edit',[$date,$user_id,$type,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
                                                </td>
                                             @endif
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
                                                         <select class="form-select" disabled>
                                                            <option value="">SELECT</option>
                                                               @foreach ($labourLeaveCode as $LCode)
                                                                  <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>
                                                                     {{ $LCode['code'] }}
                                                                  </option>
                                                               @endforeach
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <input type="text" value="{{ $item->hour }}" class="form-control" readonly>
                                                      </td>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                </tr>
                                             @endforeach
                                          @endif
                                          @endforeach
                                          @else
                                             <tr>
                                                <td colspan="7" class="text-center text-uppercase">No record found</td>
                                             </tr>
                                          @endif
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="block2-btn-labourcolumns mt-4">
                                    <div class="fields_col">
                                       <label for="">NOTES</label>
                                       <textarea readonly class="form-control required" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diarylabour->notes}}</textarea>
                                    </div>
                              </div>
                        </div>
                     </section>
                     </div>
                     <div class="row">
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
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection
