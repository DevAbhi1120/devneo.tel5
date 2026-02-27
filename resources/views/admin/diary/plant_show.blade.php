@extends('layouts.admin.master.master',['layout'=>'diary'])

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
                                          <th>Plant Prestart</th>
                                          <th>Actions</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       @if($diaryplants && $diaryplants->count() > 0)
                                          @foreach ($diaryplants as $index => $diaryplant)
                                             <tr class="main-row" data-row-id="{{ $loop->iteration }}">
                                                <td><i class="fa fa-qrcode"></i> OR ENTER</td>
                                                <td>
                                                   <select disabled class="form-select select2">
                                                      <option value="">SELECT</option>
                                                      @foreach($suppliers ?? [] as $supplier)
                                                         <option value="{{ $supplier['id'] }}"
                                                            {{ $diaryplant->supplier_id == $supplier['id'] ? 'selected' : '' }}>
                                                            {{ $supplier['name'] }}
                                                         </option>
                                                      @endforeach
                                                   </select>
                                                </td>
                                                <td>
                                                   <select disabled class="form-select asset-select select2">
                                                      <option value="">SELECT</option>
                                                      @foreach($assets ?? [] as $asset)
                                                         <option value="{{ $asset['id'] }}"
                                                            data-description="{{ $asset['asset_name'] ?? '' }}"
                                                            {{ $diaryplant->asset_id == $asset['id'] ? 'selected' : '' }}>
                                                            {{ $asset['asset_code'] }}
                                                         </option>
                                                      @endforeach
                                                   </select>
                                                </td>
                                                <td>
                                                   <input type="text" disabled class="form-control description-input"
                                                      placeholder="TYPE" value="{{ $diaryplant->description ?? '' }}" />
                                                </td>
                                                <td>
                                                   <select disabled class="form-control">
                                                      <option value="-1" {{ ($diaryplant->qty ?? -1) == -1 ? 'selected' : '' }}>Select Qty</option>
                                                      <option value="0"   {{ ($diaryplant->qty ?? null) == 0   ? 'selected' : '' }}>0</option>
                                                      <option value="0.25" {{ ($diaryplant->qty ?? null) == 0.25 ? 'selected' : '' }}>0.25</option>
                                                      <option value="0.5"  {{ ($diaryplant->qty ?? null) == 0.5  ? 'selected' : '' }}>0.5</option>
                                                      <option value="0.75" {{ ($diaryplant->qty ?? null) == 0.75 ? 'selected' : '' }}>0.75</option>
                                                      <option value="1"    {{ ($diaryplant->qty ?? null) == 1    ? 'selected' : '' }}>1</option>
                                                   </select>
                                                </td>
                                                <td>
                                                   <select disabled class="form-select select2">
                                                      <option value="">SELECT</option>
                                                      @foreach($labourLeaveCode ?? [] as $LCode)
                                                         <option value="{{ $LCode['id'] }}"
                                                            @if($diaryplant->hourqty->count() > 0 && $diaryplant->hourqty->first()->code_id == $LCode['id']) selected @endif>
                                                            {{ $LCode['code'] }}
                                                         </option>
                                                      @endforeach
                                                   </select>
                                                </td>
                                                <td>
                                                   @php
                                                      $firstHourQty = $diaryplant->hourqty->first();
                                                      $selectedQty = $firstHourQty ? $firstHourQty->qty : null;
                                                   @endphp
                                                   <select disabled class="form-control">
                                                      <option value="-1" {{ $selectedQty == -1 ? 'selected' : '' }}>Select Qty Per Code</option>
                                                      <option value="0"   {{ $selectedQty == 0   ? 'selected' : '' }}>0</option>
                                                      <option value="0.25" {{ $selectedQty == 0.25 ? 'selected' : '' }}>0.25</option>
                                                      <option value="0.5"  {{ $selectedQty == 0.5  ? 'selected' : '' }}>0.5</option>
                                                      <option value="0.75" {{ $selectedQty == 0.75 ? 'selected' : '' }}>0.75</option>
                                                      <option value="1"    {{ $selectedQty == 1    ? 'selected' : '' }}>1</option>
                                                   </select>
                                                </td>
                                                <td>
                                                   @if(!empty($diaryplant->prestart))
                                                      <a href="{{ asset('storage/diary/plant/prestart/' . $diaryplant->prestart) }}"
                                                         target="_blank" style="text-decoration: none;">
                                                         📂 View Existing File
                                                      </a>
                                                   @endif
                                                </td>
                                                <td>
                                                   @if($loop->first)
                                                      <a href="{{ route('admin.diary.plant.edit', [
                                                         'date'      => $date,
                                                         'id'        => $user_id,
                                                         'identifier'=> $uid
                                                      ]) }}">
                                                         <i class="fa-sharp fa-solid fa-pen-to-square"></i>
                                                      </a>
                                                   @endif
                                                </td>
                                             </tr>

                                             <!-- Additional hourqty rows (sub-rows) -->
                                             @if($diaryplant->hourqty->count() > 1)
                                                @foreach($diaryplant->hourqty->skip(1) as $item)
                                                   <tr>
                                                      <td></td>
                                                      <td></td>
                                                      <td></td>
                                                      <td></td>
                                                      <td></td>
                                                      <td>
                                                         <select disabled class="form-select">
                                                            <option value="">SELECT</option>
                                                            @foreach($labourLeaveCode ?? [] as $LCode)
                                                               <option value="{{ $LCode['id'] }}"
                                                                  {{ $item->code_id == $LCode['id'] ? 'selected' : '' }}>
                                                                  {{ $LCode['code'] }}
                                                               </option>
                                                            @endforeach
                                                         </select>
                                                      </td>
                                                      <td>
                                                         <input type="text" disabled class="form-control"
                                                            value="{{ $item->qty ?? '' }}" placeholder="Type">
                                                      </td>
                                                      <td></td>
                                                      <td></td>
                                                   </tr>
                                                @endforeach
                                             @endif

                                          @endforeach
                                       @else
                                          <tr>
                                             <td colspan="9" class="text-center text-uppercase py-4">
                                                No plant records found for this entry
                                             </td>
                                          </tr>
                                       @endif
                                    </tbody>
                                 </table>
                              </div><!-- end tableform_block -->
                           </div><!-- end tableform-maincontainer -->

                           <div class="block2-btn-labourcolumns mt-4">
                              <div class="fields_col">
                                 @if($diaryplants->count() > 0 && $diaryplants->first()->notes)
                                    <textarea class="form-control" name="notes" readonly id="notes" rows="3"
                                       placeholder="NOTES">{{ $diaryplants->first()->notes }}</textarea>
                                 @endif
                              </div>
                           </div>
                        </section>
                     </div>

                     <div class="row mt-4">
                        <div class="form-group text-center">
                           <a class="btn btn-primary back-btn me-2"
                              href="{{ route('admin.diary.create', [$date, $user_id, $uid]) }}">
                              <i class="fa fa-arrow-left text-white"></i> Back
                           </a>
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