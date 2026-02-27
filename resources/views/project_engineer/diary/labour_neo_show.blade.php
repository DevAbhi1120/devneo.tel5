@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
@section('title', 'NEO  Daily Labour Neo Diary Entry')
@section('content')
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
                                                   <a href="{{ route('project.engineer.diary.labour.edit',[$date,$user_id,$type,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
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
                              <a class="btn btn-primary" href="{{ route('project.engineer.diary.list') }}">Back</a>
                           </div>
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
@include('project_engineer.flash_message.message')
@endsection
