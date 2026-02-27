@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<style>
   .error-field {
      border: 2px solid red !important;
      background-color: #fff5f5 !important;
   }
   input[type="file"].error-field {
      outline: 2px solid red !important;
      border: 2px solid red !important;
   }
   .error-checkbox-td {
      outline: 1px solid red !important; /* thinner border */
      background-color: #fff5f5 !important;
      padding: 2px; /* optional, keeps some spacing */
      border-radius: 3px; /* optional, for smooth corners */
   }
   .error-select2 .select2-selection {
      border: 2px solid red !important;
      background-color: #fff5f5 !important;
   }

   input[type="file"].error-field {
      outline: 2px solid red !important;
      border: 2px solid red !important;
      background-color: #fff5f5 !important;
   }
   .file-wrapper.error-field {
      border: 2px solid red;
      padding: 2px;
      border-radius: 1px;
      background-color: #fff5f5;
   }

   span.select2.select2-container.select2-container--default{
      width: 100px !important;
   }

   .dropify-wrapper {
      width: 200px !important;
      height: 80px !important;
      border-radius: 5px;
   }

   .form-select{
      background-image: none !important;
   }
   .date-col-i-i{
      position: relative;
   }
   #clear_material_date{
      position:absolute; right:10px; top:2px; cursor:pointer; display:none; font-size:18px; color:#999;
   }
   .select2-container--default {
      width: 150px !important;
   }
</style>

<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
   </div>
</div>
<section class="content diary">

   <div class="row">
      <div class="col-md-3">
         <label class="text-uppercase text-color">Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-3">
         <label class="text-uppercase text-color">Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-3">
         <label class="text-uppercase text-color">Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      {{-- <div class="col-md-3">
         <span>Use Copy Template</span>
         <input type="text" name="diary_date" id="diary_material_date" required class="form-select diary_labour_date" placeholder="SELECT DATE" />
      </div> --}}
      <div class="col-md-3 position-relative">
         <span class="text-uppercase text-color">Use Copy Template</span>
         <div class="date-col-i-i">
         <input type="text" name="diary_date" id="diary_material_date" required 
               class="form-select diary_labour_date pe-5" placeholder="SELECT DATE" />
         <span id="clear_material_date">✕</span>
         </div>
      </div>
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                    @if($count == 0)
                        <div class="row">
                           <section class="dailydiaryentry-labour-section-materials mt-4">
                                 <div class="title-labour-entry-page" style="position:relative; padding:15px 30px 15px 30px; border-radius: 10px">
                                    <h2 class="text-uppercase text-center">MATERIALS</h2>
                           
                                    {{-- <button class="btn btn-primary" id="fetchMaterialLastRecord" style="text-align:left; border: 2px solid #5F6160; font-size: 13px; height: 35px; padding: 5px 9px; position: absolute; right: 40px; top: 10px; width: auto;">Use Copy Template</button> --}}
                                 </div>
                                 <form action="{{ route('admin.diary.material.store',[$date,$user_id,$uid]) }}" method="post" name="material_diary_add" id="material_diary_add" class="needs-validation" novalidate  enctype="multipart/form-data">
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
                                             <tr class="main-row" data-row-id="1">
                                                <td>
                                                   <select name="material[supplier][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($suppliers)
                                                         @foreach ($suppliers as $supplier)
                                                            <option value="{{ $supplier['id'] }}">{{ $supplier['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>

                                                 <td>
                                                    <select name="material[category][]" class="form-select categorySelect select2" id="categorySelect"  required>
                                                       <option value="">SELECT</option>
                                                       @if($productCategories)
                                                          @foreach ($productCategories as $productCategory)
                                                             <option value="{{ $productCategory['id'] }}">{{ $productCategory['name']}}</option>
                                                          @endforeach
                                                       @endif
                                                    </select>
                                                 </td>

                                                 <td>
                                                   <select name="material[product][]" class="form-select productSelect select2" id="productSelect" required>
                                                      <option value="">SELECT</option>
                                                   </select>
                                                </td>

                                                <td>
                                                   <select name="material[unit][]" class="form-select select-units select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($units)
                                                         @foreach ($units as $unit)
                                                            <option value="{{ $unit['id'] }}">{{ $unit['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                   <input type="text" name="material[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                                                </td>
                                                <td>
                                                   <input type="text" name="material[qty][0][1][]" required onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type">
                                                </td>
                                                <td>
                                                   <select name="material[code][0][]" required class="form-select select2">
                                                      <option value="">SELECT</option>
                                                      @if($labourLeaveCode)
                                                         @foreach ($labourLeaveCode as $LCode)
                                                         <option value="{{ $LCode['id'] }}">{{ $LCode['code_name'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>

                                                <td>
                                                   <i class="fa-solid fa-circle-plus add_more_material_code" style="color:green; font-size:20px !important"></i>
                                                   <div class="error"></div>
                                                </td>
                                                <td>
                                                   <input type="text" name="material[docket_number][]" required class="form-control" placeholder="Docket Number">
                                                </td>
                                                <td>
                                                   <div class="file-wrapper">
                                                      <input type="file" name="material[docket][]"  
                                                         accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" 
                                                         class="form-control docket" required />
                                                      <small class="error-message"></small>
                                                   </div>
                                                </td>
                                                {{-- <td>
                                                   <input type="file" name="material[docket][]"  accept=
                                                   "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                                                   <small class="error-message"></small>
                                                </td> --}}
                                                <td>
                                                    <div class="sub text-center">
                                                        <input type="checkbox" class="confirm_qty" id="confirm_qty"  name="material[confirm_qty][]" value="2" required>
                                                        <label for="confirm_qty" class="form-label"> </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="sub text-center">
                                                        <input type="checkbox" id="confirm_quality" class="confirm_quality"  name="material[confirm_quality][]" value="2" required>
                                                        <label for="confirm_quality" class="form-label"> </label>
                                                    </div>
                                                </td>
                                                {{-- <td>
                                                   <i class="fa-solid fa-message"></i>
                                                </td> --}}
                                             </tr>
                                             </tbody>
                                          </table>
                                       </div><!-- end tableform_block -->
                                       <a href="javascript:void(0)" class="next_row_btn" id="mrow"><i class="fa-solid fa-circle-plus add-row-t" style="color:green;"></i></a>
                                    </div><!-- end tableform-maincontainer -->
                                    <div class="block2-btn-labourcolumns mt-4">
                                          <div class="fields_col">
                                             <label for="">NOTES</label>
                                             <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES"></textarea>
                                          </div>
                                          <div class="fields_buttons">
                                             <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                                             <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all Materials">
                                          </div>
                                    </div>
                                 </form>
                              </div>
                           </section>
                           <div class="row mt-3">
                              <div class="form-group d-flex align-items-center justify-content-center">
                                 <!-- <button type="button" id="backAndSave" class="btn btn-primary">Back</button> -->

                                 <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                              
                              </div>
                           </div>
                        </div>
                     @else
                        <div class="row m-0">
                           <p class="info text-center">This date has been already diary material added.</p>
                        </div>
                        <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                           </div>
                        </div>
                     @endif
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
    let products = @json($products);
    let units = @json($units);
</script>
@section('flash')
@include('admin.flash_message.message')
@endsection
