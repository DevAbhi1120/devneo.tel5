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

                       <div class="row">
                          <section class="dailydiaryentry-labour-section-plant mt-4">
                                <div class="title-labour-entry-page">
                                   <h2 class="text-uppercase text-center">SUBCONTRACTORS/WET HIRE</h2>
                                </div>
                                <form action="{{ route('construction.manager.diary.subcontractor.store',[$date,$user_id,$uid]) }}" method="post" name="plant_diary_add" id="plant_diary_add" class="needs-validation" novalidate >
                                   @csrf
                                   <div class="tableform-maincontainer">
                                      <div class="tableform_block mt-2 table-responsive">
                                          <table class="table" id="labour_table">
                                            <thead class="table-light text-uppercase text-color">
                                              <tr>
                                                  <th>Subcontractor</th>
                                                  <th>Asset Id</th>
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
                                              <tr class="list_form_table" id="list_form_table_1">
                                               <td>
                                                  <select name="subcontractor[subcont][]" class="form-select" required>
                                                     <option value="">SELECT</option>
                                                     @if($business_names)
                                                        @foreach ($business_names as $value)
                                                        <option value="{{ $value['id'] }}">{{ $value['name'] }}</option>
                                                        @endforeach
                                                     @endif

                                                  </select>
                                               </td>
                                               <td>
                                                  <select name="subcontractor[asset][]" class="form-select" required>
                                                     <option value="">SELECT</option>
                                                     @if($assets)
                                                      @foreach ($assets as $asset)
                                                         <option value="{{ $asset['id'] }}">{{ $asset['asset_number']}}</option>
                                                      @endforeach
                                                   @endif
                                                  </select>
                                               </td>
                                               <td>
                                                  <select name="subcontractor[work_type][]" class="form-select" required>
                                                     <option value="">SELECT</option>
                                                     @if($type_works)
                                                        @foreach ($type_works as $value)
                                                            <option value="{{ $value['id'] }}">{{ $value['name'] }}</option>
                                                        @endforeach
                                                    @endif
                                                  </select>
                                               </td>
                                               <td><input type="text" name="subcontractor[unit][]" onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="---" required /></td>
                                               <td>
                                                  <select name="subcontractor[code][0][1][]" class="form-select" required>
                                                     <option value="">SELECT</option>
                                                     @if($projects)
                                                        @foreach ($projects as $project)
                                                        <option value="{{ $project['id'] }}">{{ $project['project_number'] }}</option>
                                                        @endforeach
                                                     @endif
                                                  </select>
                                               </td>
                                               <td><input type="text" name="subcontractor[qty][0][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required /></td>
                                               <td><i class="fa-solid fa-circle-plus add_more_plant_code"></i></td>
                                               <td><input type="text" name="subcontractor[docket_number][]"  class="form-control" placeholder="---" required /></td>
                                               <td><input type="file" name="subcontractor[docket][]"  accept=
                                                "application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" required /></td>
                                               <td>
                                                  {{-- <i class="fa-solid fa-message"></i> --}}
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
                                            <input type="submit" name="submit" id="submit" class="text-uppercase submit-btn" value="submit all subcontractors">
                                         </div>
                                   </div>
                                </form>
                             </div>
                          </section>

                       </div>

                       {{-- <div class="row m-0">
                          <p class="info text-center">This date has been already diary plant added.</p>
                       </div>
                       <div class="row">
                          <div class="form-group d-flex align-items-center justify-content-center">
                             <a class="btn btn-primary" href="{{ route('construction.manager.diary.list') }}">Back</a>
                          </div>
                       </div> --}}

                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>
</section>
@endsection
@section('flash')
@include('construction_manager.flash_message.message')
@endsection
