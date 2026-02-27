@extends('layouts.construction_manager.master.master',['layout'=>'diary'])
@section('title', 'NEO Subcontractor Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Subcontractor Daily Diary Entry</h3>
      </div>
   </div>
</div>
<section class="content diary">

   <div class="row">
      <div class="row">
      <div class="col-md-2">
         <label>Date</label>
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ $date }}">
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
                     <div class="row">
                        <section class="dailydiaryentry-labour-section-plant mt-4">
                           <div class="title-labour-entry-page">
                              <h2 class="text-uppercase text-center">Subcontractor</h2>
                           </div>
                           <div class="tableform-maincontainer">
                              <div class="tableform_block mt-2 table-responsive">
                                 <table class="table show" id="labour_table">
                                    <thead class="table-light text-uppercase text-color">
                                       <tr>
                                          <th>Subcontractor</th>
                                          <th>Asset</th>
                                          <th>Work Type</th>
                                          <th>Unit</th>
                                          <th>Code</th>
                                          <th>Qty</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       @if($diarysubcontractors->count() > 0)
                                          @foreach ($diarysubcontractors as $diaryplant)
                                          <tr class="list_form_table">
                                             <td>
                                                <p class="info">{{ $diaryplant->subcontractor->name ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->asset->asset_number ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->workType->name ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->unit ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">
                                                   @if($diaryplant->hourqty->first()->code_id)
                                                      {{ getProjectCode($diaryplant->hourqty->first()->code_id) }}
                                                   @endif
                                                </p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->hourqty->first()->qty ?? '' }}</p>
                                             </td>
                                          </tr>
                                          @if($diaryplant->hourqty->count() > 1)
                                             @php
                                                $i = $loop->index;
                                             @endphp
                                             @foreach ($diaryplant->hourqty->skip(1)  as $item)
                                                <tr>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                   <td></td>
                                                   <td>
                                                   <p class="info"> {{ getProjectCode($item->code_id) }} </p>
                                                   </td>
                                                   <td>
                                                      <p class="info"> {{ $item->qty }} </p>
                                                   </td>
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
                              </div><!-- end tableform_block -->
                           </div><!-- end tableform-maincontainer -->
                           <div class="block2-btn-labourcolumns mt-4">
                              <div class="fields_col">
                                 @if($diarysubcontractors->count() > 0)
                                    @if($diarysubcontractors->first()->notes)
                                       <p class="info"> {{ $diarysubcontractors->first()->notes ?? '' }} </p>
                                    @endif
                                 @endif
                              </div>
                           </div>
                        </section>
                     </div>
                     <div class="row">
                        <div class="form-group text-center">
                           <a class="btn btn-primary back-btn" href="{{ route('construction.manager.diary.subcontractor.list',[$uid]) }}">Back</a>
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
@include('construction_manager.flash_message.message')
@endsection
