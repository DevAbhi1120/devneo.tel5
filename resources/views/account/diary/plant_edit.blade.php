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

                        <section class="dailydiaryentry-labour-section-plant mt-4">

                              <div class="title-labour-entry-page">

                                 <h2 class="text-uppercase text-center">EDIT PLANT</h2>

                              </div>

                              <form action="{{ route('account.diary.plant.update',[$date,$user_id,$uid]) }}" method="post" name="plant_diary_add" id="plant_diary_add" class="needs-validation" novalidate >

                                 @csrf

                                 <div class="tableform-maincontainer">

                                    <div class="tableform_block mt-2 table-responsive">

                                        <table class="table" id="labour_table">

                                          <thead class="table-light text-uppercase text-color">

                                            <tr>

                                                <th>Supplier</th>

                                                <th>Asset</th>

                                                <th>Type</th>

                                                <th>Rate</th>

                                                <th>Code</th>

                                                <th>Qty</th>

                                                <th></th>

                                                <th></th>

                                            </tr>

                                          </thead>

                                          <tbody>

                                             @if($diaryplants)

                                               @foreach ($diaryplants as $diaryplant)

                                               <tr class="list_form_table" id="list_form_table_{{ $loop->iteration }}">

                                                   <td>

                                                      <select name="plant[supplier][]" class="form-select" required>

                                                         <option value="">SELECT</option>

                                                         @if($suppliers)

                                                            @foreach ($suppliers as $supplier)

                                                               <option value="{{ $supplier['id'] }}"  @if($diaryplant->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>   

                                                   </td>

                                                   <td>

                                                      <select name="plant[asset][]" class="form-select" required>

                                                         <option value="">SELECT</option>

                                                         @if($assets)

                                                            @foreach ($assets as $asset)

                                                               <option value="{{ $asset['id'] }}"  @if($diaryplant->asset_id == $asset['id']) selected @endif>{{ $asset['asset_number']}}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>   

                                                   </td>

                                                   <td>

                                                      <select name="plant[type][]" class="form-select" required>

                                                         <option value="">SELECT</option>

                                                         <option value="1" @if($diaryplant->type == 1) selected @endif>DRY-HIRE</option>

                                                         <option value="2" @if($diaryplant->type == 2) selected @endif>WET-HIRE</option>

                                                      </select>   

                                                   </td>

                                                   <td><input type="text" name="plant[rate][]" value="{{ $diaryplant->rate }}" oninput="if (parseFloat(this.value) > 99.99 || this.value ==0) this.value = '';" onkeypress="return (event.charCode >= 48 && event.charCode <= 57) || event.charCode === 46 || (event.charCode === 45 && this.value.length === 0) || (this.value.indexOf('.') !== -1 && (this.value.length - this.value.indexOf('.')) <= 3 && (this.value.indexOf('.') <= 2)) && this.value.length < 6" maxlength="5" class="form-control" placeholder="---" required /></td>

                                                   <td>

                                                      <select name="plant[code][{{ $loop->index }}][1][]" class="form-select" required>

                                                         <option value="">SELECT</option>

                                                         @if($projects)

                                                            @foreach ($projects as $project)

                                                            <option value="{{ $project['id'] }}" @if($diaryplant->hourqty->count() > 0) @if ($diaryplant->hourqty->first()->code_id == $project['id']) selected @endif @endif>{{ $project['project_number'] }}</option>

                                                            @endforeach

                                                         @endif

                                                      </select>

                                                   </td>

                                                   <td><input type="text" name="plant[qty][{{ $loop->index }}][1][]" value="{{ $diaryplant->hourqty->first()->qty }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required /></td>

                                                   <td><i class="fa-solid fa-circle-plus add_more_plant_code"></i></td>

                                                   <td>

                                                      <i class="fa-solid fa-message"></i>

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

                                                            <select name="plant[code][{{$i}}][1][]" class="form-select" required>

                                                               <option value="">SELECT</option>

                                                               @if($projects)

                                                                  @foreach ($projects as $project)

                                                                     <option value="{{ $project['id'] }}"  @if ($item->code_id == $project['id']) selected @endif>{{ $project['project_number'] }}</option>

                                                                  @endforeach

                                                               @endif

                                                            </select>

                                                      </td>

                                                      <td><input type="text" name="plant[qty][{{$i}}][1][]" value="{{ $item->qty }}" required  class="form-control" placeholder="Type"></td>

                                                      <td><i class="fa-solid remove_plant_code fas fa-trash-alt"></i></td>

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

                                          <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="DAY NOTES">@if($diaryplants) {{ $diaryplants->first()->notes ?? '' }} @endif</textarea>

                                       </div>

                                       <div class="fields_buttons"> 

                                          <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">

                                          <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all neo labour">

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