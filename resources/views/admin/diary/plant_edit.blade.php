@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Edit Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Edit Daily Diary Entry</h3>
      </div>
         <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
   </div>
</div>
<section class="content diary">
   <div class="row">
      <div class="col-md-2">
         <label class="text-uppercase text-color">Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-2">
         <label class="text-uppercase text-color">Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-2">
         <label class="text-uppercase text-color">Prepared By</label>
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
                                 <h2 class="text-uppercase text-center">DRY PLANT</h2>
                              </div>
                              <form action="{{ route('admin.diary.plant.update',[$date,$user_id,$uid]) }}" method="post" name="plant_diary_add" id="plant_diary_add" class="needs-validation" novalidate enctype="multipart/form-data">
                                 @csrf
                                 <div class="tableform-maincontainer">
                                    <div class="tableform_block mt-2 table-responsive">
                                       <table class="table" id="labour_plant_table">
                                          <thead class="table-light text-uppercase text-color">
                                            <tr>
                                                <th>Scan QR</th>
                                                <th>Supplier</th>
                                                <th>Asset Id</th>
                                                <th>Description</th>
                                                <th>Qty</th>
                                                <th>Code</th>
                                                <th>Qty Per Code</th>
                                                <th></th>
                                                <th>Plant Prestart</th>
                                                <th></th>
                                            </tr>
                                          </thead>
                                          <tbody>
                                             @if($diaryplants)
                                                @foreach ($diaryplants as $index => $diaryplant)
                                                <tr class="main-row" data-row-id="1">
                                                   <td> <i class="fa fa-qrcode"></i> OR ENTER </td>
                                                   <td>
                                                      <select name="plant[supplier][{{$index}}]" class="form-select select2" required>
                                                         <option value="">SELECT</option>
                                                         @if($suppliers)
                                                            @foreach ($suppliers as $supplier)
                                                               <option value="{{ $supplier['id'] }}" @if($diaryplant->supplier_id == $supplier['id']) selected @endif>{{ $supplier['name']}}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>   
                                                   </td>
                                                   <td>
                                                      <select name="plant[asset][]" class="form-select asset-select select2" required>
                                                         <option value="">SELECT</option>
                                                         @if($assets)
                                                            @foreach ($assets as $asset)
                                                               <option value="{{ $asset['id'] }}" data-description="{{ $asset['asset_name'] ?? '' }}" @if($diaryplant->asset_id == $asset['id']) selected @endif>{{ $asset['asset_code']}}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>   
                                                   </td>
                                                   <td><input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" value="{{ $diaryplant->description }}" required /></td>
                                                   <td>
                                                      <select name="plant[type][]" class="form-control" required>
                                                         <option value="-1" {{ isset($diaryplant->qty) && $diaryplant->qty == -1 ? 'selected' : '' }}>Select Qty</option>
                                                         <option value="0" {{ isset($diaryplant->qty) && $diaryplant->qty == 0 ? 'selected' : '' }}>0</option>
                                                         <option value="0.25" {{ isset($diaryplant->qty) && $diaryplant->qty == 0.25 ? 'selected' : '' }}>0.25</option>
                                                         <option value="0.50" {{ isset($diaryplant->qty) && $diaryplant->qty == 0.50 ? 'selected' : '' }}>0.5</option>
                                                         <option value="1.00" {{ isset($diaryplant->qty) && $diaryplant->qty == 1.00 ? 'selected' : '' }}>1.00</option>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select name="plant[code][{{$index}}][]" class="form-select select2" required>
                                                         <option value="">SELECT</option>
                                                         @if($labourLeaveCode)
                                                            @foreach ($labourLeaveCode as $LCode)
                                                            <option value="{{ $LCode['id'] }}" @if($diaryplant->hourqty->count() > 0) @if ($diaryplant->hourqty->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code'] }}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>
                                                   </td>
                                                   <td>
                                                         @php
                                                             $selectedQty = optional($diaryplant->hourqty->first())->qty;
                                                         @endphp

                                                         <select name="plant[qty][{{$index}}][1][]" class="form-control" required>
                                                             <option value="-1" {{ $selectedQty == -1 ? 'selected' : '' }}>Select Qty Per Code</option>
                                                             <option value="0" {{ $selectedQty == 0 ? 'selected' : '' }}>0</option>
                                                             <option value="0.25" {{ $selectedQty == 0.25 ? 'selected' : '' }}>0.25</option>
                                                             <option value="0.50" {{ $selectedQty == 0.50 ? 'selected' : '' }}>0.50</option>
                                                             <option value="0.75" {{ $selectedQty == 0.75 ? 'selected' : '' }}>0.75</option>
                                                             <option value="1.00" {{ $selectedQty == 1.00 ? 'selected' : '' }}>1.00</option>
                                                         </select>
                                                      </td>
                                                   <td>
                                                      <i class="fa-solid fa-circle-plus edit_more_plant_code" style="color:green; font-size:20px !important"></i><div class="error"></div>
                                                   </td>
                                                   <td>
                                                      @if (!empty($diaryplant->prestart))
                                                          <a href="{{ asset('storage/diary/plant/prestart/' . $diaryplant->prestart) }}" target="_blank" style="text-decoration: none;">
                                                            📂View Existing File
                                                          </a>
                                                          @php $fileRequired = ''; @endphp
                                                      @else
                                                          @php $fileRequired = 'required'; @endphp
                                                      @endif
                                                      <input type="file" name="plant[prestart][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf, image/*" class="form-control" {{ $fileRequired }} />
                                                   </td>
                                                   @if($index !== 0)
                                                      <td>
                                                         <i class="fa fa-trash-alt"></i>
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
                                                               <select name="plant[code][{{$i}}][]" class="form-select" required>
                                                                  <option value="">SELECT</option>
                                                                  @if($labourLeaveCode)
                                                                     @foreach ($labourLeaveCode as $LCode)
                                                                        <option value="{{ $LCode['id'] }}"  @if ($item->code_id == $LCode['id']) selected @endif>{{ $LCode['code'] }}</option>
                                                                     @endforeach
                                                                  @endif
                                                               </select>
                                                            </td>
                                                            <td><input type="text" name="plant[qty][{{$i}}][1][]" value="{{ $item->qty }}" required  class="form-control" placeholder="Type"></td>
                                                            <td><i class="fa-solid fa-circle-minus remove_plant_code" style="color:red"></i></td>
                                                            <td></td>
                                                            <td></td>
                                                         </tr>
                                                      @endforeach
                                                   @endif
                                                @endforeach
                                             @endif
                                          </tbody>
                                       </table>
                                    </div>					
                                    <a href="javascript:void(0)" class="dry_plant_edit_row"><i class="fa-solid fa-circle-plus add-row-t clone-row" style="color:green;"></i></a>
                                 </div>
                                 <div class="block2-btn-labourcolumns mt-4">
                                       <div class="fields_col"> 
                                         <label for="">NOTES</label>
                                          <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diaryplant->notes}}</textarea>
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
    <script>
      let labourLeaveCode = @json($labourLeaveCode);
      let assets = @json($assets);
      let suppliers = @json($suppliers);
   </script>
</section>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection