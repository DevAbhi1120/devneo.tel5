@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<style>
   .error-field {
      border: 2px solid red !important;
      border-radius: 4px;
   }
  
   .form-select{
      background-image: none !important;
   }
   .date-col-i-i{
      position: relative;
   }
   #clear_subcontractor_date{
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
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ $day }}">
      </div>
      <div class="col-md-3">
         <label class="text-uppercase text-color">Prepared By</label>
         <input type="text" class="form-control" name="dairy_date" readonly value="{{ $user->name }}">
      </div>
      <div class="col-md-3 position-relative">
         <span class="text-uppercase text-color">Use Copy Template</span>
         <div class="date-col-i-i">
         <input type="text" name="diary_date" id="diary_subcontractor_date"
               class="form-select diary_labour_date pe-5" placeholder="SELECT DATE" />
         <span id="clear_subcontractor_date">✕</span>
         </div>
      </div>
      {{-- <div class="col-md-3">
         <span>Use Copy Template</span>
         <input type="text" name="diary_date" id="diary_subcontractor_date" required class="form-select diary_labour_date" placeholder="SELECT DATE" />
      </div> --}}
        <div class="col-xl-12 col-12">
           <div class="row align-items-start">
              <div class="col-12">
                 <div class="box">
                    <div class="box-body d-block px-0">
                       <div class="row">
                          <section class="dailydiaryentry-labour-section-plant mt-4">
                                <div class="title-labour-entry-page" style="position:relative; padding:15px 30px 15px 30px; border-radius: 10px">
                                   <h2 class="text-uppercase text-center">SUBCONTRACTORS / WET HIRE</h2>
                                   {{-- <button class="btn btn-primary" id="fetchSubcontractorLastRecord" style="text-align:left; border: 2px solid #5F6160; font-size: 13px; height: 35px; padding: 5px 9px; position: absolute; right: 40px; top: 10px; width: auto;">Use Copy Template</button> --}}
                                </div>
                                <form action="{{ route('admin.diary.subcontractor.store',[$date,$user_id,$uid]) }}" method="post" name="subcontractor_diary_add" id="subcontractor_diary_add" class="needs-validation" enctype="multipart/form-data" novalidate >
                                   @csrf
                                   <div class="tableform-maincontainer">
                                      <div class="tableform_block mt-2 table-responsive">
                                          <table class="table" id="subcontractor_table">
                                            <thead class="table-light text-uppercase text-color">
                                              <tr>
                                                  <th>Subcontractor</th>
                                                  <th>Asset Id (IF APPLICABLE)</th>
                                                  <th>Work Type</th>
                                                  <th>Unit</th>
                                                  <th>Code</th>
                                                  <th>Qty</th>
                                                  <th></th>
                                                  <th>Docket Number</th>
                                                  <th>Dockets</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <tr class="main-row" data-row-id="1">
                                               <td>
                                                  <select name="subcontractor[subcont][]" class="form-select select2" required>
                                                     <option value="">SELECT</option>
                                                     @if($business_names)
                                                        @foreach ($business_names as $value)
                                                        <option value="{{ $value['id'] }}">{{ $value['name'] }}</option>
                                                        @endforeach
                                                     @endif
                                                  </select>
                                               </td>
                                               <td>
                                                  <select name="subcontractor[asset][]" class="form-select select2" required>
                                                     <option value="">SELECT</option>
                                                     @if($assets)
                                                      @foreach ($assets as $asset)
                                                         <option value="{{ $asset['id'] }}">{{ $asset['asset_code']}}</option>
                                                      @endforeach
                                                   @endif
                                                  </select>
                                               </td>
                                               <td>
                                                  <select name="subcontractor[work_type][]" class="form-select select2" required>
                                                     <option value="">SELECT</option>
                                                     @if($type_works)
                                                        @foreach ($type_works as $value)
                                                            <option value="{{ $value['id'] }}">{{ $value['name'] }}</option>
                                                        @endforeach
                                                    @endif
                                                  </select>
                                                </td>
                                                <td>
                                                   <select name="subcontractor[unit][]" class="form-select select2 select-units" required>
                                                      <option value="">SELECT</option>
                                                      @if($units)
                                                         @foreach ($units as $unit)
                                                            <option value="{{ $unit['id'] }}">{{ $unit['name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                   <input type="text" name="subcontractor[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                                                </td>
                                                <td>
                                                   <select name="subcontractor[code][0][1][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if(isset($labourLeaveCode) && $labourLeaveCode)
                                                         @foreach ($labourLeaveCode as $LCode)
                                                         <option value="{{ $LCode['id'] }}">{{ $LCode['code'] }}</option>
                                                         @endforeach
                                                      @endif
                                                  </select>
                                               </td>
                                               <td>
                                                  <input type="text" name="subcontractor[qty][0][1][]" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required />
                                                  <small class="error-message"></small>
                                               </td>
                                               <td><i class="fa-solid fa-circle-plus add_more_subcontractor" style="color:green; font-size:20px;"></i><div class="error"></div></td>
                                               <td>
                                                  <input type="text" name="subcontractor[docket_number][]" class="form-control" placeholder="---" required />
                                                  <small class="error-message"></small>
                                               </td>
                                                <td>
                                                   <input type="file" name="subcontractor[docket][]" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required />
                                                   <small class="error-message"></small>
                                                </td>
                                               <td>
                                                  {{-- <i class="fa-solid fa-message"></i> --}}
                                               </td>
                                              </tr>
                                            </tbody>
                                          </table>
                                      </div>
                                      <a href="javascript:void(0)" class="next_row_btn" id="srow"><i class="fa-solid fa-circle-plus add-row-t" style="color:green;"></i></a>
                                   </div><!-- end tableform-maincontainer -->
                                   <div class="block2-btn-labourcolumns mt-4">
                                         <div class="fields_col">
                                            <label for="">NOTES</label>
                                            <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES"></textarea>
                                         </div>
                                         <div class="fields_buttons">
                                            <input type="submit" name="save_draft" id="save_draft" class="text-uppercase savedraft_btn" value="Save Draft">
                                            <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all subcontractors">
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
<script type="text/javascript">
   let labourLeaveCode = @json($labourLeaveCode);
   let businessNames = @json($business_names);
   let assets = @json($assets);
   let worksType = @json($type_works);
   let units = @json($units);
</script>
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection