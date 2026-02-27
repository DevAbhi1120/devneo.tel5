@extends('layouts.admin.master.master',['layout'=>'diary'])
@section('title', 'NEO Create Daily Diary Entry')
@section('content')
<div class="content-header">
   @if(CountDiaryLabourCount($date, $user_id, 1,$uid) > 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) > 0 && CountDiaryPlant($date,$user_id,$uid) > 0 && CountDiaryMaterial($date,$user_id,$uid) > 0)
      <div class="d-flex align-items-center justify-content-center">
         <div>
            <h3 class="page-title">
               {{ Carbon\Carbon::parse($date)->format('l, jS \of F Y') }}
            </h3>
         </div>
      </div>
   @else
      <div class="d-flex align-items-center">
         <div class="me-auto">
            <h3 class="page-title">Create Daily Diary Entry</h3>
         </div>
      </div>
   @endif
</div>

<section class="content diary">
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <div class="box-body d-block px-0">
                     <div class="row">
                        @if(CountDiaryLabourCount($date, $user_id, 1,$uid) > 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) > 0 && CountDiaryPlant($date,$user_id,$uid) > 0 && CountDiaryMaterial($date,$user_id,$uid) > 0)
                           @else
                              <div class="box-heading">
                                 <h5>ADD NEW DAILY DIARY</h5>
                              </div>
                           @endif
                        <section class="dailydiaryentry-section">
                           @if(CountDiaryLabourCount($date, $user_id, 1,$uid) > 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) > 0 && CountDiaryPlant($date,$user_id,$uid) > 0 && CountDiaryMaterial($date,$user_id,$uid) > 0)
                           @else
                              <div class="filter_sort_block mt-4 mb-4">
                                 <div class="left_fields">
                                    <div class="group-fields">
                                       <div class="group-fields-inner">
                                          <label class="text-uppercase d-block text-color mb-2">Project Name</label>
                                          <p class="info">{{ $project_name }}</p>
                                       </div>
                                    </div>
                                    <div class="group-fields">
                                       <div class="group-fields-inner">
                                          <label class="text-uppercase d-block text-color mb-2">Daily Diary Date</label>
                                          <p class="info">{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</p>
                                       </div>
                                    </div>
                                    <div class="group-fields">
                                       <div class="group-fields-inner">
                                          <label class="text-uppercase d-block text-color mb-2">Prepared By</label>
                                          <p class="info">{{$userDetails->first_name.' '.$userDetails->last_name}}</p>
                                       </div>
                                    </div>
                                    @if(!in_array(Auth::user()->roles->first()->id, $assigned_user_roles))
                                       <div class="search_bar">
                                          <label class="text-uppercase d-block text-color mb-2">Assigned To</label>
                                          <p class="info">{{  getUserName($user_id) }}</p>
                                       </div>
                                    @endif
                                 </div>
                                 <div class="clearfix"></div>
                              </div>
                           @endif
                           <div class="boxes-four-x mt-1 mb-3">
                              <div class="row">

                                 @if(DiaryFormsCount($date, $user_id,$uid) == 0 && DiaryFormsCount($date, $user_id,$uid) == 0)
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                       <a href="{{ route('admin.diary.form.create',[$date,$user_id,$uid]) }}">
                                           <div class="block_01 text-center">
                                           <div class="plus_icon">
                                               <i class="fa-sharp fa-solid fa-plus"></i>
                                           </div>
                                           <h3 class="text-uppercase mt-4">Diary Form</h3>
                                           </div>
                                       </a>
                                   </div>
                                 @else

                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <a href="javascript:void(0)">
                                        <div class="block_03 text-center">
                                        <div class="plus_icon">
                                            <i class="fa-sharp fa-solid fa-check"></i>
                                        </div>
                                        <h3 class="text-uppercase mt-4">Diary Form</h3>
                                        </div>
                                    </a>
                                </div>

                                 @endif

                                 @if(CountDiaryLabourCount($date, $user_id, 1,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 1,$uid) == 0)
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                       <a href="{{ route('admin.diary.labour.create',[$date,$user_id,1,$uid])}}">
                                           <div class="block_01 text-center">
                                           <div class="plus_icon">
                                               <i class="fa-sharp fa-solid fa-plus"></i>
                                           </div>
                                           <h3 class="text-uppercase mt-4">NEO-LABOUR</h3>
                                           </div>
                                       </a>
                                   </div>
                                 @else

                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <a href="javascript:void(0)">
                                        <div class="block_03 text-center">
                                        <div class="plus_icon">
                                            <i class="fa-sharp fa-solid fa-check"></i>
                                        </div>
                                        <h3 class="text-uppercase mt-4">NEO-LABOUR</h3>
                                        </div>
                                    </a>
                                </div>

                                 @endif
                                 
                                 @if(CountDiaryLabourCount($date, $user_id, 2,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) == 0)
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                       <a href="{{ route('admin.diary.labour.create',[$date,$user_id,2,$uid])}}">
                                           <div class="block_01 text-center">
                                           <div class="plus_icon">
                                               <i class="fa-sharp fa-solid fa-plus"></i>
                                           </div>
                                           <h3 class="text-uppercase mt-4">LABOUR-HIRE</h3>
                                           </div>
                                       </a>
                                   </div>
                                 @else

                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <a href="javascript:void(0)">
                                        <div class="block_03 text-center">
                                        <div class="plus_icon">
                                            <i class="fa-sharp fa-solid fa-check"></i>
                                        </div>
                                        <h3 class="text-uppercase mt-4">LABOUR-HIRE</h3>
                                        </div>
                                    </a>
                                </div>

                                 @endif
                                 <!-- <div class="col-xl-4 col-lg-4 col-md-4	col-sm-6 col-12">
                                    @if(CountDiaryLabourCount($date, $user_id, 1, $uid) == 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) == 0)
                                       <a href="javascript:void(0)" class="add-labour-modal">
                                          <div class="block_01 text-center">
                                          <div class="plus_icon">
                                             <i class="fa-sharp fa-solid fa-plus"></i>
                                          </div>
                                          <h3 class="text-uppercase mt-4">Labour Type</h3>
                                          </div>
                                       </a>
                                    @elseif(CountDiaryLabourCount($date, $user_id, 1,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 2,$uid) > 0)
                                       <a href="javascript:void(0)">
                                          <div class="block_03 text-center">
                                          <div class="plus_icon">
                                             <i class="fa-sharp fa-solid fa-check"></i>
                                          </div>
                                          <h3 class="text-uppercase mt-4">Labour Type</h3>
                                          </div>
                                       </a>
                                    @elseif(CountDiaryLabourCount($date, $user_id, 2,$uid) == 0 && CountDiaryLabourCount($date, $user_id, 1,$uid) > 0)
                                       <a href="javascript:void(0)">
                                          <div class="block_03 text-center">
                                          <div class="plus_icon">
                                             <i class="fa-sharp fa-solid fa-check"></i>
                                          </div>
                                          <h3 class="text-uppercase mt-4">Labour Type</h3>
                                          </div>
                                       </a>
                                    @else
                                       <a href="javascript:void(0)">
                                          <div class="block_03 text-center">
                                          <div class="plus_icon">
                                             <i class="fa-sharp fa-solid fa-check"></i>
                                          </div>
                                          <h3 class="text-uppercase mt-4">Labour Type</h3>
                                          </div>
                                       </a>
                                    @endif
                                 </div> -->
                              </div>
                           </div>

                           <div class="boxes-four-x mt-1 mb-3">
                            <div class="row">
                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    @if(CountDiaryMaterial($date,$user_id,$uid) == 0)
                                       <a href="{{ route('admin.diary.material.create',[$date,$user_id,$uid]) }}">
                                          <div class="block_01 text-center">
                                             <div class="plus_icon">
                                                <i class="fa-sharp fa-solid fa-plus"></i>
                                             </div>
                                             <h3 class="text-uppercase mt-4">Materials</h3>
                                          </div>
                                       </a>
                                    @else
                                       <a href="javascript:void(0)">
                                          <div class="block_03 text-center">
                                             <div class="plus_icon">
                                                <i class="fa-sharp fa-solid fa-check"></i>
                                             </div>
                                             <h3 class="text-uppercase mt-4">Materials</h3>
                                          </div>
                                       </a>
                                    @endif
                                 </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                 @if(CountDiaryMinorPlant($date,$user_id,$uid) == 0)
                                    <a href="{{ route('admin.diary.minor.plant.create',[$date,$user_id,$uid]) }}">
                                        <div class="block_01 text-center">
                                        <div class="plus_icon">
                                            <i class="fa-sharp fa-solid fa-plus"></i>
                                        </div>
                                        <h3 class="text-uppercase mt-4">Minor Plant</h3>
                                        </div>
                                    </a>
                                 @else
                                    <a href="javascript:void(0)">
                                       <div class="block_03 text-center">
                                          <div class="plus_icon">
                                             <i class="fa-sharp fa-solid fa-check"></i>
                                          </div>
                                          <h3 class="text-uppercase mt-4">Minor Plant</h3>
                                       </div>
                                    </a>
                                 @endif
                                 </div>

                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    @if(CountDiaryPlant($date,$user_id,$uid) == 0)
                                       <a href="{{ route('admin.diary.plant.create',[$date,$user_id,$uid]) }}">
                                          <div class="block_01 text-center">
                                             <div class="plus_icon">
                                                <i class="fa-sharp fa-solid fa-plus"></i>
                                             </div>
                                             <h3 class="text-uppercase mt-4">Dry Plant</h3>
                                          </div>
                                       </a>
                                    @else
                                       <a href="javascript:void(0)">
                                          <div class="block_03 text-center">
                                             <div class="plus_icon">
                                                <i class="fa-sharp fa-solid fa-check"></i>
                                             </div>
                                             <h3 class="text-uppercase mt-4"><i>Dry Plant</i></h3>
                                          </div>
                                       </a>
                                    @endif
                                 </div>
                            </div>
                          </div>

                          <div class="boxes-four-x mt-1 mb-3">
                            <div class="row">
                              @if(DiarySubcontractorsCount($date, $user_id,$uid) == 0 && DiarySubcontractorsCount($date, $user_id,$uid) == 0)
                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                       <a href="{{ route('admin.diary.subcontractor.create',[$date,$user_id,$uid]) }}">
                                           <div class="block_01 text-center">
                                           <div class="plus_icon">
                                               <i class="fa-sharp fa-solid fa-plus"></i>
                                           </div>
                                           <h3 class="text-uppercase mt-4">Subcontractors</h3>
                                           </div>
                                       </a>
                                   </div>
                                 @else
                                 <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                    <a href="javascript:void(0)">
                                        <div class="block_03 text-center">
                                        <div class="plus_icon">
                                            <i class="fa-sharp fa-solid fa-check"></i>
                                        </div>
                                        <h3 class="text-uppercase mt-4">Subcontractors</h3>
                                        </div>
                                    </a>
                                 </div>
                                 @endif
                                 
                            </div>
                          </div>
                           <div class="list-daily-diary-entry text-center pt-3 pb-3 ps-3 pe-3 d-none">
                              <ul class="list-inline">
                                 <li class="list-inline-item"><a href="#" class="text-uppercase text-decoration-none">New Labour</a></li>
                                 <li class="list-inline-item"><a href="#" class="text-uppercase text-decoration-none">Labour Hire</a></li>
                                 <li class="list-inline-item"><a href="#" class="text-uppercase text-decoration-none">Materials</a></li>
                                 <li class="list-inline-item"><a href="#" class="text-uppercase text-decoration-none">Plant</a></li>
                                 <li class="list-inline-item"><a href="#" class="text-uppercase text-decoration-none">Forms</a></li>
                              </ul>
                           </div>

                        </section>
                     </div>
                     @if(CountDiaryLabourCount($date, $user_id, 1,$uid) > 0 || CountDiaryLabourCount($date, $user_id, 2,$uid) > 0 && CountDiaryPlant($date,$user_id,$uid) > 0 && CountDiaryMaterial($date,$user_id,$uid) > 0 && $count == 0)
                        <form name="submit-diary" id="submit-diary" method="POST" action="{{ route('admin.diary.save',[$date,$user_id,$uid]) }}" enctype="multipart/form-data">
                           @csrf
                           <div class="row signature">
                              <div class="form-group">
                                 <label for="signature">Signature</label>
                                 <input type="file" name="signature" id="signature" class="form-control" />
                              </div>
                              <label id="signature-error" class="error" for="signature"></label>
                              @if ($errors->has('signature'))
                                 <span class="text-danger error">{{ $errors->first('signature') }}</span>
                              @endif
                           </div>
                           <div class="row">
                              <div class="form-group d-flex align-items-center justify-content-center">
                                 <input type="submit" name="submit" id="submit" class="btn btn-primary" value="SUBMIT DIARY" />
                              </div>
                           </div>
                        </form>
                        @else
                         @if($count > 0)
                           <p class="info text-center">The diary for this date has already been submitted</p>
                         @endif
                        <div class="row">
                           <div class="form-group d-flex align-items-center justify-content-center">
                              <a class="btn btn-primary" href="{{ route('admin.diary.list') }}"> <i class="fa fa-arrow-left text-white"></i> Back</a>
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
@include('admin.diary.modal.labour_type_modal',['date'=>$date,'user_id'=>$user_id,'uid'=>$uid])
@endsection
@section('flash')
@include('admin.flash_message.message')
@endsection
