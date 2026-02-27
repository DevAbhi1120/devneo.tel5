@extends('layouts.construction_manager.master.master',['layout'=>'leave'])

@section('title', 'NEO Edit Leave Request Form')

@section('content')

<div class="content-header edit leave">

  <div class="d-block">

    <div class="float-start pb-2">

      <h3 class="page-title">Edit Leave Request Form</h3>

      <div class="d-inline-block align-items-center">

        <nav>

          <ol class="breadcrumb">

            <li class="breadcrumb-item"><a href="{{ route('construction.manager.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

            <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.dashboard.index') }}"><i

                  class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>

            <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.leave.list.index') }}"><i

                  class="fa fa-file-text"></i> Leave Request Form List </a></li>

            <li class="breadcrumb-item active" aria-current="page"></i> Edit Leave Request Form</li>

          </ol>

        </nav>

      </div>

    </div>

  </div>

</div>

<section class="content">

  <div class="row">

    <div class="col-xl-12 col-12">

      <div class="row align-items-start">

        <div class="col-12">

          <div class="box">

            <div class="box-body d-flex px-0">

              <form name="edit-leave" id="edit-leave" method="post" action ="{{ route('construction.manager.leave.user.update',['id'=>$leave->id]) }}" enctype="multipart/form-data">

                @csrf

                <div class="col-12">

                  <div class="row">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="employee_name">Employee Name</label>

                        <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ getUserName($leave->user_id) }}" disabled readonly />

                      </div>

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="apply_date">Date <span class="danger">*</span></label>

                        <input type="text" name="apply_date" id="apply_date" class="form-control flatpickr" value="{{ (!empty($leave)) ?  $leave->apply_date: '' }}" />

                        @if ($errors->has('apply_date'))

                            <span class="text-danger error">{{ $errors->first('apply_date') }}</span>

                        @endif

                      </div>

                    </div>

                  </div>

                  <div class="row">

                    <div class="col-lg-6">

                      <div class="form-group">

                        @if(!empty($user) && !empty($user->contract))

                        @if($user->contract->staff == 1)

                          @php $staff = 'Office'; @endphp

                        @else

                          @php $staff = 'Field'; @endphp

                        @endif

                    @else

                        @php $staff = ''; @endphp

                    @endif

                        <label for="field_office">Field/Office</label>

                        <input type="text" name="staff" id="staff" class="form-control" value="{{ $staff }}" readonly disabled />

                      </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="form-group">

                          <label for="assigned_to">Assigned to <span class="danger">*</span></label>

                          <select  name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Manager" style="width: 100%;" tabindex="-1" aria-hidden="true">

                            <option value="">Select Manager</option>

                            @if($project_managers)

                              @foreach($project_managers as $manager)

                                <option value="{{ $manager->id }}" @if($leave->assigned_to == $manager->id) selected @endif >{{ $manager->name }}</option>

                              @endforeach

                            @endif

                          </select>

                          <label id="assigned_to-error" class="error" for="assigned_to"></label>

                          @if ($errors->has('assigned_to'))

                              <span class="text-danger error">{{ $errors->first('assigned_to') }}</span>

                          @endif

                        </div>

                    </div>

                  </div>

                  <div class="row">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="leave_type">Type of leave <span class="danger">*</span></label>

                        <select name="leave_type" id="leave_type" class="form-select">

                            <option value="">Select Type</option>

                            <option value="1" @if($leave->leave_type == 1) selected @endif>Annual Leave</option>

                            <option value="2" @if($leave->leave_type == 2) selected @endif>Personal Leave</option>

                            <option value="3" @if($leave->leave_type == 3) selected @endif>Carers Leave</option>

                            <option value="4" @if($leave->leave_type == 4) selected @endif>Leave Without Pay</option>
                        </select>

                        @if ($errors->has('leave_type'))

                            <span class="text-danger error">{{ $errors->first('leave_type') }}</span>

                        @endif

                      </div>

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="leave_date">Leave Date <span class="danger">*</span></label>

                        <input type="text" name="leave_date" id="leave_date" class="form-control flatpickr_leave_date"  value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y'): '' }}"  />

                      </div>

                        @if ($errors->has('leave_date'))

                            <span class="text-danger error">{{ $errors->first('leave_date') }}</span>

                        @endif

                    </div>

                  </div>



                  <div class="row mb-3">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="return_date">Return Date <span class="danger">*</span></label>

                        <input type="text" name="return_date" id="return_date" class="form-control edit_flatpickr flatpickr_return_date" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') : '' }}"  placeholder="Please fill leave date first" />

                      </div>

                        @if ($errors->has('return_date'))

                            <span class="text-danger error">{{ $errors->first('return_date') }}</span>

                        @endif

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="no_of_day">No. Of days <span class="danger">*</span></label>

                        <input type="text" name="no_of_day" id="no_of_day" class="form-control" readonly value="{{ (!empty($leave)) ?  $leave->no_of_days: '' }}" />

                      </div>

                      @if ($errors->has('no_of_day'))

                          <span class="text-danger error">{{ $errors->first('no_of_day') }}</span>

                      @endif

                    </div>

                  </div>

                  <div class="row">

                    <div class="col-lg-12">

                      <div class="form-group">

                        <label for="reason" class="mb-2">Reason <span class="danger">*</span></label>

                        <textarea name="reason" class="textarea form-control"  rows="10" cols="80" id="reason" placeholder="Type here">{{ (!empty($leave)) ?  $leave->message: '' }}</textarea>

                        @if ($errors->has('reason'))

                              <span class="text-danger error">{{ $errors->first('reason') }}</span>

                          @endif

                          <label id="reason-error" class="error" for="reason"></label>

                      </div>

                    </div>

                  </div>

               

                  @if($leave->certificates->count() > 0)

                  <div class="row mt-3 mb-3 leave-attachment">

                    <div class="col-lg-12">

                      <div class="form-group">

                        <label for="attachment-certificate-view" class="mb-3">Attach Certificate </label>

                        <div class="table-responsive">

                          <table class="table b-1 border-success">

                            <thead class="bg-success">

                              <tr>

                                <th>#</th>

                                <th>View Certificate</th>

                                <th>Action</th>

                              </tr>

                            </thead>

                            <tbody>

                              @foreach ($leave->certificates as $certificate)

                                @php 

                                  $fileName   = 'leave_form_'.$leave->user_id.'/'.$certificate->file_path;

                                  $url        = Storage::url($fileName); 

                                @endphp

                                <tr>

                                  <td>{{ $loop->iteration }}</td>

                                  <td><a href="{{ $url }}" target="_blank"> View Certificate</a></td>

                                  <td><a href="{{ route('leave.user.certificate.delete',['id'=>$certificate->id])}}" onclick="return confirm('Are you sure delete this certificate.?')"><i class="fa fa-trash"></i></a></td>

                                </tr>

                              @endforeach

                            </tbody>

                          </table>

                        </div>

                         {{-- <a class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Certificate" href="#"><i class="fa fa-eye"></i></a>

                         <a class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Certificate" href="#"><i class="fa fa-trash"></i></a> --}}

                      </div>

                    </div>

                  </div>

                  @endif

                  <div class="row mt-3 mb-3">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <div class="media pt-0 d-block ">

                        <p class="pb-1 pt-1 mt-1 mb-1"><strong> Annual Leave: </strong> Less than or to 25 days, 1 weeks notice is required

                          Greater than 5 days, 22 weeks notice is required</p>

                          <p class="pb-1 pt-1 mt-1 mb-1"><strong> Rostered Day Off: </strong> Minimum of 2 days notice is required.</p>

                          <p class="pb-1 pt-1 mt-1 mb-1"><strong> Sick Leave: </strong> 1 or more days' sick, a doctor's certificate is required otherwise RDO or Annual Leave hours will be used

                          </p>

                          <p class="pb-1 pt-1 mt-1 mb-1">Sick leave taken before or after a public holiday you will require a doctor certificate

                            otherwise leave without pay will be for all days taken.</p>

                        </div>



                      </div>

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <input type="file" name="attach_certificate[]" id="attach_certificate" class="dropify" multiple  />

                        <label id="attach_certificate-error" class="error" for="attach_certificate"></label>

                      </div>

                      @if ($errors->has('attach_certificate'))

                          <span class="text-danger error">{{ $errors->first('attach_certificate') }}</span>

                      @endif

                    </div>

                  </div>



                  <div class="row user_signature mb-3">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="no_of_day" class="mb-2">Signature </label>

                        <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />

                        <label id="user_signature-error" class="error" for="user_signature"></label>

                      </div>

                      @if ($errors->has('user_signature'))

                          <span class="text-danger error">{{ $errors->first('user_signature') }}</span>

                      @endif

                      <div class="box box-widget widget-user">

                        <div class="widget-user-image">

                          @php 

                            $fileName            = 'leave_form_'.$leave->user_id.'/'.$leave->signature;

                            $signature_url        = Storage::url($fileName); 

                          @endphp

                          <img  src="{{ $signature_url }}" alt="Signature">

                        </div>

                      </div>

                    </div>



                  </div>

                  <div class="row ">

                    <div class="form-group text-center">

                      <input type="submit" class="btn btn-primary" name="submit" value="Submit">

                      <input type="submit" class="btn btn-secondary" name="save_draft" value="Save Draft">

                    </div>

                  </div>

                </div>

              </form>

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

  @include('project_manager.leave_form.flash_message.message')

@endsection