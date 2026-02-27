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
      <div class="col-md-2">
         <label class="text-uppercase text-color">Daily Diary Date</label>
         <input type="text" class="form-control" name="dairy_date" placeholder="dd-mm-yyyy" readonly value="{{ date('d-m-Y',strtotime($date)) }}">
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
                                   <h2 class="text-uppercase text-center">SUBCONTRACTORS / WET HIRE</h2>
                                </div>
                                <form action="{{ route('admin.diary.subcontractor.update',[$date,$user_id,$uid]) }}" method="post" name="subcontractor_diary_add" id="subcontractor_diary_add" class="needs-validation" enctype="multipart/form-data" novalidate >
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
                                                @foreach($diarysubcontractors as $index => $diarysubcontractor)
                                                <tr class="main-row" data-row-id="{{$index}}">
                                                <td>
                                                   <select name="subcontractor[subcont][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($business_names)
                                                         @foreach ($business_names as $value)
                                                         <option value="{{ $value['id'] }}" @if($diarysubcontractor['subcontractor_id'] == $value['id']) selected @endif >{{ $value['name'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>
                                                <td>
                                                   <select name="subcontractor[asset][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($assets)
                                                         @foreach ($assets as $asset)
                                                            <option value="{{ $asset['id'] }}" @if($diarysubcontractor['assets_id'] == $asset['id']) selected @endif>{{ $asset['asset_code']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </td>
                                                <td>
                                                   <select name="subcontractor[work_type][]" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($type_works)
                                                         @foreach ($type_works as $value)
                                                               <option value="{{ $value['id'] }}" @if($diarysubcontractor['workType']['id'] == $value['id']) selected @endif>{{ $value['name'] }}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                   </td>
                                                   <td>
                                                      <select name="subcontractor[unit][]" class="form-select select2 select-units" required>
                                                         <option value="">SELECT</option>
                                                         @if($units)
                                                            @foreach ($units as $unit)
                                                               <option value="{{ $unit['id'] }}" @if($diarysubcontractor['unit'] == $unit['id']) selected @endif>{{ $unit['name']}}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>
                                                      <input type="text" name="subcontractor[other][]" class="form-control other-unit-input" placeholder="Type" style="display: none;">
                                                   </td>
                                                   <td>
                                                      <select name="subcontractor[code][{{$index}}][]" class="form-select select2" required>
                                                         <option value="">SELECT</option>
                                                         @if(isset($labourLeaveCode) && $labourLeaveCode)
                                                            @foreach ($labourLeaveCode as $LCode)
                                                            <option value="{{ $LCode['id'] }}" @if($diarysubcontractor->hourqty->count() > 0) @if ($diarysubcontractor->hourqty->first()->code_id == $LCode['id']) selected @endif @endif>{{ $LCode['code'] }}</option>
                                                            @endforeach
                                                         @endif
                                                   </select>
                                                </td>
                                                <td><input type="text" value="{{ $diarysubcontractor->hourqty->first()->qty ?? '' }}" name="subcontractor[qty][{{$index}}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required /></td>
                                                <td>
                                                   <i class="fa-solid fa-circle-plus edit_more_subcontractor" style="color: green; font-size:20px"></i>
                                                   <div class="error"></div>
                                                </td>
                                                <td><input type="text" value="{{ $diarysubcontractor->docket ?? '' }}" name="subcontractor[docket_number][]"  class="form-control" placeholder="---" required /></td>
                                                   <td>
                                                      @if (!empty($diarysubcontractor->docket_file))
                                                            <a href="{{ asset('storage/diary/subcontractor/dockets/' . $diarysubcontractor->docket_file) }}" target="_blank">
                                                               View Existing File
                                                            </a>
                                                            @php $fileRequired = ''; @endphp
                                                      @else
                                                            @php $fileRequired = 'required'; @endphp
                                                      @endif
                                                      <input type="file" name="subcontractor[docket][]"  accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint,text/plain, application/pdf, image/*" class="form-control docket" />
                                                      <small class="error-message"></small>
                                                   </td>
                                                <td>
                                                   {{-- <i class="fa-solid fa-message"></i> --}}
                                                </td>
                                                @if($index !== 0)
                                                <td>
                                                   <i class="fa fa-trash-alt"></i>
                                                </td>
                                                @endif
                                             </tr>
                                                @if($diarysubcontractor->hourqty->count() > 1)
                                                   @php 
                                                      $i = $loop->index;
                                                   @endphp
                                                   @foreach ($diarysubcontractor->hourqty->skip(1)  as $item)
                                                   <tr class="extra-code-row" data-row-id="1">
                                                      <td></td>
                                                      <td></td>
                                                      <td></td>
                                                      <td></td>
                                                      <td>
                                                         <select name="subcontractor[code][{{ $i }}][]" required class="form-select select2">
                                                            <option value="">SELECT</option>
                                                            @if($labourLeaveCode)
                                                               @foreach ($labourLeaveCode as $LCode)
                                                               <option value="{{ $LCode['id'] }}" @if ($item->code_id == $LCode['id']) selected @endif>{{ $LCode['code'] }}</option>
                                                               @endforeach
                                                            @endif
                                                         </select>
                                                      </td>
                                                      <td><input type="text" value="{{ $item->qty ?? '' }}" name="subcontractor[qty][{{ $i }}][1][]"  onkeypress="return event.charCode >= 8 && event.charCode <= 57" class="form-control" placeholder="TYPE" required /></td>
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
                                            </tbody>


                                           </table>
                                      </div><!-- end tableform_block -->
                                      <a href="javascript:void(0)" class="next_row_btn" id="sEditRow"><i class="fa-solid fa-circle-plus add-row-t" style="color: green"></i></a>
                                   </div><!-- end tableform-maincontainer -->
                                   <div class="block2-btn-labourcolumns mt-4">
                                         <div class="fields_col">
                                             <label for="">NOTES</label>
                                            <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="NOTES">{{$diarysubcontractor->notes}}</textarea>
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
                       <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary back-btn me-2" href="{{ route('admin.diary.create',[$date,$user_id,$uid]) }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                           </div>
                        </div>
                       {{-- <div class="row m-0">
                          <p class="info text-center">This date has been already diary plant added.</p>
                       </div>
                       <div class="row">
                          <div class="form-group d-flex align-items-center justify-content-center">
                             <a class="btn btn-primary" href="{{ route('admin.diary.list') }}">Back</a>
                          </div>
                       </div> --}}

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
