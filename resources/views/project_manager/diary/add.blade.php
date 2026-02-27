@extends('layouts.project_manager.master.master',['layout'=>'diary'])
@section('title', 'NEO Daily Diary Entry')
@section('content')
<div class="content-header">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Daily Diary Entry List</h3>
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
                        <div class="box-heading">
                            <h5>ADD NEW DAILY DIARY</h5>
                        </div>
                        <section class="dailydiaryentry-section">
                           <div class="filter_sort_block mt-4 mb-4">
                              <div class="left_fields">
                                 <form method="post" name="add-new-diary" id="add-new-diary">
                                    @csrf
                                    @if(in_array(Auth::user()->roles->first()->id,$assigned_user_roles))
                                       {{-- <div class="row">
                                          <div class="col-lg-6">
                                             <div class="group-fields">
                                                <div class="group-fields-inner">
                                                   <label class="text-uppercase d-block text-color mb-2">Daily Diary Date</label>
                                                   <input type="text" name="diary_date" id="diary_date" required class="form-select" placeholder="SELECT DATE" />
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-6">
                                             <div class="form-group mt-4">
                                                <a class="btn btn-primary add-new-diary"  data-action="manager" data-userid="{{ Auth::user()->id }}" data-uid="{{ $uuid }}" href="javascript:void(0)">
                                                   ADD NEW DIARY
                                                </a>
                                             </div>
                                          </div>
                                       </div> --}}
                                       <div class="row">
                                          <div class="col-lg-3">
                                             <div class="group-fields">
                                                <div class="group-fields-inner">
                                                   <label class="text-uppercase d-block text-color mb-2">Project<span class="error">*</span></label>
                                                   <select name="project_id" id="project_id" class="form-select select2" required>
                                                      <option value="">SELECT</option>
                                                      @if($project_data)
                                                         @foreach ($project_data as $project)
                                                            <option value="{{ $project['id'] }}">{{ $project['project_name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3">
                                             <div class="group-fields">
                                                <div class="group-fields-inner">
                                                   <label class="text-uppercase d-block text-color mb-2">Daily Diary Date<span class="error">*</span></label>
                                                   <input type="text" name="diary_date" id="diary_date" required class="form-select" placeholder="SELECT DATE" />
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-3">
                                             <div class="search_bar">
                                                <label class="text-uppercase d-block text-color mb-2">Assigned To<span class="error">*</span></label>

                                                   <select name="submitted_by" id="submitted_by" class="form-select select2 form-control" required>
                                                      <option value="">SELECT</option>
                                                      @if($assigned_to)
                                                         @foreach ($assigned_to as $assign)
                                                            <option value="{{ $assign['id'] }}">{{ $assign['first_name']}}</option>
                                                         @endforeach
                                                      @endif
                                                   </select>
                                                <!-- <input type="text" id="submitted_by" required data-route="{{ route('project.manager.diary.submitted.user') }}" name="submitted_by" class="form-control" placeholder="TYPE..."> -->
                                             </div>
                                          </div>
                                          <div class="col-lg-3">
                                             <div class="form-group mt-4">
                                                <a class="btn btn-primary add-new-diary disabled"  data-uid="{{ $uuid }}" href="javascript:void(0)">
                                                   ADD NEW DIARY
                                                </a>
                                             </div>
                                          </div>
                                       </div>
                                       @else
                                          <div class="row">
                                             <div class="col-lg-3">
                                                <div class="group-fields">
                                                   <div class="group-fields-inner">
                                                      <label class="text-uppercase d-block text-color mb-2">Project<span class="error">*</span></label>
                                                      <select name="project_id" id="project_id" class="form-select select2" required>
                                                         <option value="">SELECT</option>
                                                         @if($project_data)
                                                            @foreach ($project_data as $project)
                                                               <option value="{{ $project['id'] }}">{{ $project['project_name']}}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="group-fields">
                                                   <div class="group-fields-inner">
                                                      <label class="text-uppercase d-block text-color mb-2">Daily Diary Date<span class="error">*</span></label>
                                                      <input type="text" name="diary_date" id="diary_date" required class="form-select" placeholder="SELECT DATE" />
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="search_bar">
                                                   <label class="text-uppercase d-block text-color mb-2">Assigned To<span class="error">*</span></label>

                                                      <select name="submitted_by" id="submitted_by" class="form-select select2 form-control" required>
                                                         <option value="">SELECT</option>
                                                         @if($assigned_to)
                                                            @foreach ($assigned_to as $assign)
                                                               <option value="{{ $assign['id'] }}">{{ $assign['first_name']}}</option>
                                                            @endforeach
                                                         @endif
                                                      </select>
                                                   <!-- <input type="text" id="submitted_by" required data-route="{{ route('project.manager.diary.submitted.user') }}" name="submitted_by" class="form-control" placeholder="TYPE..."> -->
                                                </div>
                                             </div>
                                             <div class="col-lg-3">
                                                <div class="form-group mt-4">
                                                   <a class="btn btn-primary add-new-diary disabled"  data-uid="{{ $uuid }}" href="javascript:void(0)">
                                                      ADD NEW DIARY
                                                   </a>
                                                </div>
                                             </div>
                                          </div>
                                       @endif

                                 </form>


                              </div><!--- end left_fields -->
                              <div class="right_fields d-none">
                                 <div class="copy_template_date">
                                    <div class="group-fields">
                                       <label class="text-uppercase text-color mb-2 text-end">Use copy template<br> Apply to All</label>
                                       <button class="btn  btn-sm dropdown-toggle text-uppercase text-color calender-btn rounded-0 " type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                          Select date
                                       </button>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#">Filter 01</a></li>
                                          <li><a class="dropdown-item" href="#">Filter 01</a></li>
                                          <li><a class="dropdown-item" href="#">Filter 01</a></li>
                                       </ul>
                                    </div>
                                 </div>
                              </div>
                              <div class="clearfix"></div><!--- end right_fields -->

                           </div><!-- end filter_sort_block -->

                           <div class="list-daily-diary-entry text-left pt-3 pb-3 ps-3 pe-3">
                              <ul class="list-inline">
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.labour.list',[1,$uuid]) }}" class="text-uppercase text-decoration-none">All Labour Neo List</a></li>
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.labour.list',[2,$uuid]) }}" class="text-uppercase text-decoration-none">All Labour Hire List</a></li>
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.material.list',[$uuid]) }}" class="text-uppercase text-decoration-none">All Materials List</a></li>
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.plant.list',[$uuid]) }}" class="text-uppercase text-decoration-none">All Plant List</a></li>
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.subcontractor.list',[$uuid]) }}" class="text-uppercase text-decoration-none">All Subcontractor List</a></li>
                                 <li class="list-inline-item"><a href="{{ route('project.manager.diary.form.list')}}" class="text-uppercase text-decoration-none">All Forms List</a></li>
                              </ul>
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
@include('project_manager.flash_message.message')
@endsection
