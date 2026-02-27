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

                        <section class="dailydiaryentry-labour-section-materials mt-4">

                              <div class="title-labour-entry-page">

                                 <h2 class="text-uppercase text-center">MATERIALS</h2>

                              </div>

                              <form action="{{ route('account.diary.material.update',[$date,$user_id,$uid]) }}" method="post" name="material_diary_add" id="material_diary_add" class="needs-validation" novalidate  enctype="multipart/form-data">

                                 @csrf

                                 <div class="tableform-maincontainer">

                                    <div class="tableform_block mt-2 table-responsive">

                                        <table class="table" id="labour_table">

                                          <thead class="table-light text-uppercase text-color">

                                            <tr>

                                                <th>Supplier</th>

                                                <th>Product</th>

                                                <th>Unit</th>

                                                <th>Qty</th>

                                                <th></th>

                                                <th>Code</th>

                                                <th>Dockets</th>

                                                <th>Docket File</th>

                                                <th></th>

                                            </tr>

                                          </thead>

                                          <tbody>

                                             @if($diarymaterials)

                                                @foreach ($diarymaterials as $diarymaterial)

                                                   <tr class="list_form_table" id="list_form_table_{{ $loop->iteration }}">

                                                      <td>

                                                         <select name="material[supplier][]" class="form-select" required>

                                                            <option value="">SELECT</option>

                                                            @if($suppliers)

                                                               @foreach ($suppliers as $supplier)

                                                                  <option value="{{ $supplier['id'] }}" @if($diarymaterial->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>

                                                               @endforeach

                                                            @endif

                                                         </select>   

                                                      </td>

                                                      <td>

                                                         <select name="material[product][]" class="form-select" required>

                                                            <option value="">SELECT</option>

                                                            @if($products)

                                                               @foreach ($products as $product)

                                                                  <option value="{{ $product['id'] }}" @if($diarymaterial->product_id == $product['id']) selected @endif>{{ $product['item']}}</option>

                                                               @endforeach

                                                            @endif

                                                         </select>   

                                                      </td>

                                                      <td>

                                                         <select name="material[unit][]" class="form-select" required>

                                                            <option value="">SELECT</option>

                                                            @if($products)

                                                               @foreach ($units as $unit)

                                                                  <option value="{{ $unit['id'] }}" @if($diarymaterial->unit == $unit['id']) selected @endif>{{ $unit['name']}}</option>

                                                               @endforeach

                                                            @endif

                                                         </select>  

                                                      </td>

                                                      <td><input type="text" name="material[qty][{{ $loop->index }}][1][]" required value="{{ $diarymaterial->codeqty->first()->qty }}"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type"></td>

                                                      <td><i class="fa-solid fa-circle-plus add_more_material_code"></i></td>

                                                      <td>

                                                         <select name="material[code][{{ $loop->index }}][1][]" required class="form-select">

                                                            <option value="">SELECT</option>

                                                            @if($projects)

                                                               @foreach ($projects as $project)

                                                               <option value="{{ $project['id'] }}" @if($diarymaterial->codeqty->count() > 0) @if ($diarymaterial->codeqty->first()->code_id == $project['id']) selected @endif @endif>{{ $project['project_number'] }}</option>

                                                               @endforeach

                                                            @endif

                                                         </select>

                                                      </td>

                                                  

                                                      <td>

                                                         <input type="file" name="material[docket][]"  accept=

                                                         "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket"  />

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

                                                      <td>

                                                         <i class="fa-solid fa-message"></i>

                                                      </td>

                                                      <input type="hidden" name="material[mid][]" id="mid_{{ $diarymaterial->id }}" value="{{ $diarymaterial->id }}" />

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

                                                         <td><input type="text" name="material[qty][{{ $i }}][1][]" required value="{{ $item->qty }}"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type"></td>

                                                         <td><i class="fa-solid remove_material_code fas fa-trash-alt"></i></td>

                                                         <td>

                                                            <select name="material[code][{{ $i }}][1][]" required class="form-select">

                                                               <option value="">SELECT</option>

                                                               @if($projects)

                                                                  @foreach ($projects as $project)

                                                                     <option value="{{ $project['id'] }}"  @if ($item->code_id == $project['id']) selected @endif>{{ $project['project_number'] }}</option>

                                                                  @endforeach

                                                               @endif

                                                            </select>

                                                         </td>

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

                                       <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="DAY NOTES">@if($diarymaterials) {{ $diarymaterials->first()->notes ?? '' }} @endif</textarea>

                                    </div>

                                    <div class="fields_buttons"> 

                                       <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">

                                       <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all Materials">

                                    </div>

                                 </div>

                              </form>

                           </div>

                        </section>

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