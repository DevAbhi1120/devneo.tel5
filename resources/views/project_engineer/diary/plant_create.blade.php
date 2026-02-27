@extends('layouts.project_engineer.master.master',['layout'=>'diary'])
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
      <div class="col-md-3">
         <label>Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
      </div>
      <div class="col-md-3">
         <label>Day</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-3">
         <label>Prepared By</label>
         <input type="text"  class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      <div class="col-md-3">
         <span>Use Copy Template</span>
         <input type="text" name="diary_date" id="diary_dry_plant_date" required class="form-select diary_labour_date" placeholder="SELECT DATE" />
      </div>
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                    @if($count == 0)
                     <div class="row">
                        <section class="dailydiaryentry-labour-section-plant mt-4">
                              <div class="title-labour-entry-page" style="position:relative; padding:15px 30px 15px 30px; border-radius: 10px">
                                 <h2 class="text-uppercase text-center">DRY PLANT</h2>
                                 {{-- <button class="btn btn-primary" id="fetchDryPlantLastRecord" style="text-align:left; border: 2px solid #5F6160; font-size: 13px; height: 35px; padding: 5px 9px; position: absolute; right: 40px; top: 10px; width: auto;">Use Copy Template</button> --}}
                              </div>
                              <form action="{{ route('project.engineer.diary.plant.store',[$date,$user_id,$uid]) }}" method="post" name="plant_diary_add" id="plant_diary_add" class="needs-validation" novalidate enctype="multipart/form-data">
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
                                            <tr class="main-row" data-row-id="1">
                                             <td> <i class="fa fa-qrcode"></i></td>
                                             <td>
                                                <select name="plant[supplier][0]" class="form-select select2" required>
                                                   <option value="">SELECT</option>
                                                   @if($suppliers)
                                                      @foreach ($suppliers as $supplier)
                                                         <option value="{{ $supplier['id'] }}">{{ $supplier['name']}}</option>
                                                      @endforeach
                                                   @endif
                                                </select>   
                                             </td>
                                             <td>
                                                <select name="plant[asset][]" class="form-select asset-select select2" required>
                                                   <option value="">SELECT</option>
                                                   @if($assets)
                                                      @foreach ($assets as $asset)
                                                         <option value="{{ $asset['id'] }}" data-description="{{ $asset['asset_name'] ?? '' }}">{{ $asset['asset_code']}}</option>
                                                      @endforeach
                                                   @endif
                                                </select>   
                                             </td>
                                             <td><input type="text" name="plant[description][]" class="form-control description-input" placeholder="TYPE" required /></td>
                                             <td>
                                                <select type="number" name="plant[type][]" class="form-control" required >
                                                   <option value="-1">Select Qty</option>
                                                   <option value="0">0</option>
                                                   <option value="0.5">0.5</option>
                                                   <option value="1">1</option>
                                                </select>
                                             </td>
                                             <td>
                                                <select name="plant[code][0][]" class="form-select select2" required>
                                                   <option value="">SELECT</option>
                                                   @if($labourLeaveCode)
                                                      @foreach ($labourLeaveCode as $LCode)
                                                      <option value="{{ $LCode['id'] }}">{{ $LCode['code'] }}</option>
                                                      @endforeach
                                                   @endif
                                                </select>
                                             </td>
                                             <td>
                                                <select type="number" name="plant[qty][0][1][]" class="form-control" required >
                                                   <option value="-1">Select Qty Per Code</option>
                                                   <option value="0">0</option>
                                                   <option value="0.25">0.25</option>
                                                   <option value="0.5">0.5</option>
                                                   <option value="0.75">0.75</option>
                                                   <option value="1">1</option>
                                                </select>
                                             </td>
                                             <td><i class="fa-solid fa-circle-plus add_more_plant_code" style="color:green; font-size:20px !important"></i><div class="error"></div></td>
                                             <td>
                                                <input type="file" name="plant[prestart][]"  accept=
                                                   "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                                             </td>
                                             <td><i class="fa-solid fa-message"></i></td>
                                            </tr>
                                          </tbody>
                                         </table>
                                    </div>					
                                    <a href="javascript:void(0)" class="dry_plant_add_row"><i class="fa-solid fa-circle-plus add-row-t clone-row" style="color:green;"></i></a>
                                 </div>
                                 <div class="block2-btn-labourcolumns mt-4">
                                       <div class="fields_col"> 
                                          <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="DAY NOTES"></textarea>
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
                     @else
                     <div class="row m-0">
                        <p class="info text-center">This date has been already diary plant added.</p>
                     </div>
                     <div class="row">
                        <div class="form-group d-flex align-items-center justify-content-center">
                           <a class="btn btn-primary" href="{{ route('project.engineer.diary.list') }}">Back</a>
                        </div>
                     </div>
                     @endif 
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
@include('project_engineer.flash_message.message')
@endsection