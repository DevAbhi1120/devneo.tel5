@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
@section('title', 'NEO Plant Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Plant Daily Diary Entry</h3>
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
                        <section class="dailydiaryentry-labour-section-plant mt-4">
                           <div class="title-labour-entry-page">
                              <h2 class="text-uppercase text-center">DRY PLANT</h2>
                           </div>
                           <div class="tableform-maincontainer">
                              <div class="tableform_block mt-2 table-responsive">
                                 <table class="table show" id="labour_table">
                                    <thead class="table-light text-uppercase text-color">
                                       <tr>
                                          <th>Scan QR</th>
                                          <th>Supplier</th>
                                          <th>Asset Id</th>
                                          <th>Description</th>
                                          <th>Qty</th>
                                          <th>Code</th>
                                          <th>Qty Per Code</th>
                                          <th>Plant Prestart</th>
                                          <th></th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       @if($diaryplants->count() > 0)
                                          @foreach ($diaryplants as $index => $diaryplant)
                                          <tr class="list_form_table">
                                             <td> <i class="fa fa-qrcode"></i></td>
                                             <td>
                                                <p class="info">{{ $diaryplant->supplier->name ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->asset->asset_name ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->description }}</p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->qty ?? '' }}</p>
                                             </td>
                                             <td>
                                                <p class="info">
                                                   {{'SD'}}
                                                </p>
                                             </td>
                                             <td>
                                                <p class="info">{{ $diaryplant->hourqty->first()->qty ?? '' }}</p>
                                             </td>
                                             <td>
                                                <a href="{{ asset('storage/diary/plant/prestart/' . $diaryplant->prestart) }}" target="_blank">
                                                   View File
                                               </a>
                                             </td>
                                              @if($index == 0)
                                                <td>
                                                   <a href="{{ route('project.engineer.diary.plant.edit',[$date,$user_id,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
                                                </td>
                                                @endif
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
                                                   <td></td>
                                                   <td>
                                                   <p class="info"> {{ 'SD' }} </p>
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
                                 @if($diaryplants->count() > 0)
                                    @if($diaryplants->first()->notes)
                                       <p class="info"> {{ $diaryplants->first()->notes ?? '' }} </p>
                                    @endif
                                 @endif
                              </div>
                           </div>
                        </section>
                     </div>
                     <div class="row">
                        <div class="form-group text-center">
                           <a class="btn btn-primary back-btn" href="{{ route('project.engineer.diary.plant.list',[$uid]) }}">Back</a>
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
