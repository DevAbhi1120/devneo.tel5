@extends('layouts.admin.master.master',['layout'=>'diary'])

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
                              <form action="{{ route('admin.diary.material.update',[$date,$user_id,$uid]) }}" method="post" name="material_diary_add" id="material_diary_add" class="needs-validation" novalidate  enctype="multipart/form-data">
                                 @csrf
                                 <div class="tableform-maincontainer">
                                    <div class="tableform_block mt-2 table-responsive">
                                       <table class="table" id="material_labour_table">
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
                                                <th>Confirm Qty</th>
                                                <th>Confirm Quality</th>
                                                <th></th>
                                          </tr>
                                          </thead>
                                          <tbody>
                                          @if($diarymaterials)

                                          @foreach ($diarymaterials as $index => $diarymaterial)
                                          <tr class="main-row" data-row-id="{{$index}}">
                                             <td>
                                                <select name="material[supplier][]" class="form-select select2" required>
                                                   <option value="">SELECT</option>
                                                   @if($suppliers)
                                                      @foreach ($suppliers as $supplier)
                                                         <option value="{{ $supplier['id'] }}" @if($diarymaterial->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                             </td>

                                              <td>
                                                 <select name="material[category][]" class="form-select categorySelect select2" id="categorySelect"  required>
                                                    <option value="">SELECT</option>
                                                    @if($productCategories)
                                                       @foreach ($productCategories as $productCategory)
                                                          <option value="{{ $productCategory['id'] }}" @if($diarymaterial->category_id == $productCategory['id']) selected @endif>{{ $productCategory['name']}}</option>
                                                       @endforeach
                                                    @endif
                                                 </select>
                                              </td>
                                              
                                              <td>
                                                <select name="material[product][]" class="form-select productSelect select2" id="productSelect" required>
                                                   <option value="">SELECT</option>
                                                   @if($products)
                                                       @foreach ($products as $product)
                                                          <option value="{{ $product['id'] }}" @if($diarymaterial->product_id == $product['id']) selected @endif>{{ $product['name']}}</option>
                                                       @endforeach
                                                    @endif
                                                </select>
                                             </td>

                                             <td>
                                                <select name="material[unit][]" class="form-select select-units select2" required>
                                                   <option value="">SELECT</option>
                                                   @if($units)
                                                      @foreach ($units as $unit)
                                                         <option value="{{ $unit['id'] }}" @if($diarymaterial->unit == $unit['id']) selected @endif>{{ $unit['name']}}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                                <input type="text" value="{{$diarymaterial->other}}" name="material[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                                             </td>
                                             <td>
                                                <input type="text" value="{{ $diarymaterial->codeqty->first()->qty ?? '' }}" name="material[qty][{{$index}}][1][]" required onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type">
                                             </td>
                                             
                                             <td>
                                                <select name="material[code][{{$index}}][]" required class="form-select select2">
                                                   <option value="">SELECT</option>
                                                   @if($labourLeaveCode)
                                                      @foreach ($labourLeaveCode as $LCode)
                                                      <option value="{{ $LCode['id'] }}" @if($diarymaterial->codeqty->count() > 0) @if ($diarymaterial->codeqty->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code_name'] }}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                             </td>

                                             <td>
                                                <i class="fa-solid fa-circle-plus edit_more_material_code" style="color:green; font-size:20px !important"></i>
                                                <div class="error"></div>
                                             </td>
                                             <td>
                                                <input type="text" value="{{$diarymaterial->docket_number}}" name="material[docket_number][]" required class="form-control" placeholder="Docket Number">
                                             </td>
                                             <td>
                                                @if (!empty($diarymaterial->docket_file))
                                                      <a href="{{ asset('storage/diary/material/dockets/' . $diarymaterial->docket_file) }}" target="_blank">
                                                         View Existing File
                                                      </a>
                                                      @php $fileRequired = ''; @endphp
                                                @else
                                                      @php $fileRequired = 'required'; @endphp
                                                @endif
                                                <input type="file" name="material[docket][]"  accept=
                                                "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" {{$fileRequired}} />
                                                <small class="error-message"></small>
                                             </td>
                                             <td>
                                                 <div class="sub text-center">
                                                     <input type="checkbox" class="confirm_qty" id="confirm_qty_{{$index}}" @if($diarymaterial->confirm_qty == 1) checked @endif name="material[confirm_qty][]" value="2" required>
                                                     <label for="confirm_qty_{{$index}}" class="form-label"> </label>
                                                 </div>
                                             </td>
                                             <td>
                                                 <div class="sub text-center">
                                                     <input type="checkbox" id="confirm_quality_{{$index}}" class="confirm_quality" @if($diarymaterial->confirm_quality == 1) checked @endif name="material[confirm_quality][]" value="2" required>
                                                     <label for="confirm_quality_{{$index}}" class="form-label"> </label>
                                                 </div>
                                             </td>
                                             @if($index !== 0)
                                             <td>
                                                <i class="fa fa-trash-alt"></i>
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
                                                   <td><input type="text" name="material[qty][{{ $i }}][1][]" required value="{{ $item->qty }}"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type"></td>
                                                   <td>
                                                      <select name="material[code][{{ $i }}][]" required class="form-select select2">
                                                         <option value="">SELECT</option>
                                                         @if($labourLeaveCode)
                                                            @foreach ($labourLeaveCode as $LCode)
                                                            <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>{{ $LCode['code_name'] }}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <i class="fa-solid fa-circle-minus remove-extra-row-btn remove-btn" style="color:red"></i>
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
                                    <a href="javascript:void(0)" class="next_row_btn" id="mEditRow"><i class="fa-solid fa-circle-plus add-row-t" style="color:green;"></i></a>
                                 </div><!-- end tableform-maincontainer -->
                                 <div class="block2-btn-labourcolumns mt-4">
                                       <div class="fields_col">
                                          <label for="">NOTES</label>
                                          <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diarymaterial->notes}}</textarea>
                                       </div>
                                       <div class="fields_buttons">
                                          @if(isset($diarymaterial->status) && $diarymaterial->status != 7 && $diarymaterial->status != 1)
                                             <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                                          @endif
                                          <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all Materials">
                                       </div>
                                 </div>
                              </form>
                           </div>
                        </section>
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

   </div>

</section>

@endsection
<script>
   var getProductUrl="{{ route('get-admin-products-withCategory') }}";
   let labourLeaveCode = @json($labourLeaveCode);
   let suppliers = @json($suppliers);
   let productCategories = @json($productCategories);
   let units = @json($units);
</script>
@section('flash')

@include('admin.flash_message.message')

@endsection