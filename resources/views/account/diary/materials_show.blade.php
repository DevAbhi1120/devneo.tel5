@extends('layouts.account.master.master',['layout'=>'diary'])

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

                                                <th>Product</th>

                                                <th>Unit</th>

                                                <th>Qty</th>

                                                <th>Code</th>

                                                <th>Docket File</th>

                                            </tr>

                                          </thead>

                                          <tbody>

                                             @if($diarymaterials->count() > 0)

                                                @foreach ($diarymaterials as $diarymaterial)

                                                   <tr class="list_form_table">

                                                      <td>

                                                         <p class="info">{{ $diarymaterial->supplier->name ?? '' }}</p>

                                                      </td>

                                                      <td>

                                                         <p class="info">{{ $diarymaterial->projectmaterial->item ?? '' }}</p>     

                                                      </td>

                                                      <td>

                                                         <p class="info">{{ $diarymaterial->unit ?? '' }}</p>     

                                                      </td>

                                                      <td>

                                                         <p class="info">{{ $diarymaterial->codeqty->first()->qty ?? '' }}</p>     

                                                      </td>

                                                      <td>

                                                         <p class="info">

                                                            @if($diarymaterial->codeqty->first()->code_id)

                                                               {{ getProjectCode($diarymaterial->codeqty->first()->code_id) }}

                                                            @endif

                                                         </p>   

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

                                                            <td>

                                                               <p class="info">{{ $item->qty }}</p>

                                                            </td>

                                                            <td>

                                                               <p class="info">{{ getProjectCode($item->code_id) }}</p>  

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

                                             <p class="info"> {{ $diarymaterials->first()->notes ?? '' }} </p> 

                                          @endif

                                       @endif

                                    </div>

                                 </div>

                           </div>

                        </section>

                     </div>

                     <div class="row">

                         <div class="form-group text-center">

                            <a class="btn btn-primary back-btn" href="{{ route('account.diary.material.list',[$uid]) }}">Back</a>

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