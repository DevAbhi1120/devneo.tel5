@extends('layouts.construction_manager.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Create Daily Diary Entry</h3>
      </div>
   </div>
</div>
<section class="content diary">

   <div class="row">
      <div class="col-md-2">
         <label>Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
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
                    @if($count == 0)
                        <div class="row">
                           <section class="dailydiaryentry-labour-section-materials mt-4">
                                 <div class="title-labour-entry-page">
                                    <h2 class="text-uppercase text-center">MATERIALS</h2>
                                 </div>
                                 <form action="{{ route('construction.manager.diary.material.store',[$date,$user_id,$uid]) }}" method="post" name="material_diary_add" id="material_diary_add" class="needs-validation" novalidate  enctype="multipart/form-data">
                                    @csrf
                                    <div class="tableform-maincontainer">
                                       <div class="tableform_block mt-2 table-responsive">
                                          <table class="table" id="labour_table">
                                             <thead class="table-light text-uppercase text-color">
                                             <tr>
                                                <th>Supplier</th>
                                                <th>Category</th>
                                                <th>Product</th>
                                                <th>Unit</th>
                                                <th>Qty</th>
                                                <th></th>
                                                <th>Code</th>
                                                <th>Dockets</th>
                                                <th>Confirm Qty</th>
                                                <th>Confirm Quality</th>
                                                <th></th>
                                             </tr>
                                             </thead>
                                             <tbody>
                                             <tr class="list_form_table" id="list_form_table_1">
                                                <td>
                                                   <select name="material[supplier][]" class="form-select" required>
                                                      <option value="">SELECT</option>
                                                      @if($suppliers)
                                                         @foreach ($suppliers as $supplier)
                                                            <option value="{{ $supplier['id'] }}">{{ $supplier['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>
                                                <td>
                                                    <select name="material[category][]" class="form-select" id="categorySelect"  required>
                                                       <option value="">SELECT</option>
                                                       @if($productCategories)
                                                          @foreach ($productCategories as $productCategory)
                                                             <option value="{{ $productCategory['id'] }}">{{ $productCategory['name']}}</option>
                                                          @endforeach
                                                       @endif
                                                    </select>
                                                 </td>
                                                <td>
                                                   <select name="material[product][]" class="form-select" id="productSelect" required>
                                                      <option value="">SELECT</option>
                                                      @if($products)
                                                         @foreach ($products as $product)
                                                            <option value="{{ $product['id'] }}">{{ $product['item']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>

                                                <td>
                                                   <select name="material[unit][]" class="form-select" required>
                                                      <option value="">SELECT</option>
                                                      @if($units)
                                                         @foreach ($units as $unit)
                                                            <option value="{{ $unit['id'] }}">{{ $unit['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>

                                                <td><input type="text" name="material[qty][0][1][]" required onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="Type"></td>
                                                <td><i class="fa-solid fa-circle-plus add_more_material_code"></i></td>
                                                <td>
                                                   <select name="material[code][0][1][]" required class="form-select">
                                                      <option value="">SELECT</option>
                                                      @if($projects)
                                                         @foreach ($projects as $project)
                                                         <option value="{{ $project['id'] }}">{{ $project['project_number'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>

                                                <td>
                                                   <input type="file" name="material[docket][]"  accept=
                                                   "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                                                </td>
                                                <td>
                                                    <div class="sub text-center">
                                                        <input type="checkbox" id="confirm_qty"  name="material[confirm_qty][]" value="2" required>
                                                        <label for="confirm_qty" class="form-label"> </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="sub text-center">
                                                        <input type="checkbox" id="confirm_quality"  name="material[confirm_quality][]" value="2" required>
                                                        <label for="confirm_quality" class="form-label"> </label>
                                                    </div>
                                                </td>
                                                <td>
                                                   <i class="fa-solid fa-message"></i>
                                                </td>
                                             </tr>
                                             </tbody>


                                          </table>
                                       </div><!-- end tableform_block -->
                                       <a href="javascript:void(0)" class="next_row_btn"><i class="fa-solid fa-circle-plus add-row-t"></i></a>
                                    </div><!-- end tableform-maincontainer -->
                                    <div class="block2-btn-labourcolumns mt-4">
                                          <div class="fields_col">
                                             <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="DAY NOTES"></textarea>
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
                     @else
                        <div class="row m-0">
                           <p class="info text-center">This date has been already diary material added.</p>
                        </div>
                        <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary" href="{{ route('construction.manager.diary.list') }}">Back</a>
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
    var getProductUrl="{{ route('get-products-withCategory') }}";
</script>
@section('flash')
@include('construction_manager.flash_message.message')
@endsection
