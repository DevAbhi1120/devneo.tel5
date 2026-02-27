@extends('layouts.admin.master.master',['layout'=>'diary'])

@section('title', 'NEO Material Daily Diary Entry')

@section('content')

<div class="content-header">

   <div class="d-flex align-items-center">

      <div class="me-auto">

         <h3 class="page-title">Material Daily Diary Entry</h3>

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

                        <section class="dailydiaryentry-labour-section-materials mt-4">

                              <div class="title-labour-entry-page">

                                 <h2 class="text-uppercase text-center">MATERIALS</h2>

                              </div>

                                 <div class="tableform-maincontainer">

                                    <div class="tableform_block mt-2 table-responsive">

                                        <table class="table show" id="labour_table">

                                          <thead class="table-light text-uppercase text-color">
                                            <tr>
                                                <th>Supplier</th>
                                                <th>Category</th>
                                                <th>Product</th>
                                                <th>Unit</th>
                                                <th>Qty Per Code</th>
                                                <th>Code</th>
                                                <th></th>
                                                <th>Docket Number</th>
                                                <th>Dockets</th>
                                            </tr>
                                          </thead>

                                          <tbody>
                                             @if($diarymaterials->count() > 0)
                                                @foreach ($diarymaterials as $index => $diarymaterial)

                                                   <tr class="list_form_table">

                                                      <td>

                                                         <p class="info">{{ $diarymaterial->supplier->name ?? '' }}</p>

                                                      </td>
                                                      <td>

                                                         <p class="info">{{      $diarymaterial->diaryProductCategories->name ?? '' }}</p>     

                                                      </td>
                                                      <td>

                                                         <p class="info">{{      $diarymaterial->projectmaterial->name ?? '' }}</p>     

                                                      </td>
                                                      
                                                      <td>

                                                         <p class="info">{{      $diarymaterial->units->name ?? '' }}</p>     

                                                      </td>
                                                      <td>
                                                            <p class="info">{{     $diarymaterial->codeqty->first()->qty ?? '' }}</p> 
                                                      </td>
                                                      <td>
                                                         <select class="form-control" disabled>
                                                            @if($labourLeaveCode)

                                                               @foreach ($labourLeaveCode as $LCode)

                                                               <option value="{{ $LCode['id'] }}" @if($diarymaterial->codeqty->count() > 0) @if ($diarymaterial->codeqty->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code_name'] }}</option>

                                                               @endforeach

                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td></td>
                                                      <td>

                                                         <p class="info">{{ $diarymaterial->docket_number ?? '' }}</p>     

                                                      </td>

                                                      <td>

                                                         @if(!empty($diarymaterial->docket_file))

                                                         @php 

                                                            $fileName        = 'diary/material/dockets/'.$diarymaterial->docket_file;

                                                            $file_url        = Storage::url($fileName); 

                                                         @endphp

                                                            <a href="{{ $file_url }}" target="_blank">View File</a>

                                                         @endif

                                                      </td>
                                                       @if($index == 0)
                                                      <td>
                                                         <a href="{{ route('admin.diary.material.edit',[$date,$user_id,$uid]) }}"><i class="fa-sharp fa-solid fa-pen-to-square"></i></a>
                                                      </td>
                                                   @endif

                                                   </tr>

                                                   @if($diarymaterial->codeqty->count() > 1)

                                                      @php 

                                                         $i = $loop->index;

                                                      @endphp

                                                      @foreach ($diarymaterial->codeqty->skip(1)  as $item)

                                                         <tr>

                                                            <td></td>

                                                            <td></td>

                                                            <td></td>

                                                            <td></td>

                                                            <td>

                                                               <p class="info">{{ $item->qty }}</p>

                                                            </td>
                                                            
                                                            <td>

                                                               <select class="form-control" disabled>
                                                                     
                                                                  @if($labourLeaveCode)
                                                                     @foreach ($labourLeaveCode as $LCode)
                                                                        <option value="{{ $LCode['id'] }}" 
                                                                           @if($item->code_id == $LCode['id']) selected @endif>
                                                                           {{ $LCode['code_name'] }}
                                                                        </option>
                                                                     @endforeach
                                                                  @endif
                                                               </select>
                                                            </td>

                                                            <td></td>

                                                         </tr>

                                                      @endforeach

                                                   @endif

                                               @endforeach

                                               @else

                                               <tr>

                                                  <td colspan="6" class="text-center text-uppercase">No record found</td>

                                               </tr>

                                             @endif

                                          </tbody>

                                         </table>

                                    </div><!-- end tableform_block -->						

                                 </div><!-- end tableform-maincontainer -->

                                 <div class="block2-btn-labourcolumns mt-4">

                                    <div class="fields_col"> 

                                       @if($diarymaterials->count() > 0)

                                          @if($diarymaterials->first()->notes)
                                             <label for="">NOTES</label>
                                             <textarea class="form-control" name="notes" readonly id="notes" rows="3" placeholder="NOTES">{{ $diarymaterials->first()->notes ?? '' }}</textarea>
                                             {{-- <p class="info"> {{ $diarymaterials->first()->notes ?? '' }} </p>  --}}

                                          @endif

                                       @endif

                                    </div>

                                 </div>

                           </div>

                        </section>

                     </div>

                     <div class="row">

                         <div class="form-group text-center">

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