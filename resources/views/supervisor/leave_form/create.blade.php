@extends('layouts.supervisor.master.master',['layout'=>'leave'])

@section('title', 'NEO Create Leave Request Form')

@section('content')

<div class="content-header create-leave py-3" style="height: 80px !important;">
  <div class="container-fluid">
    <div class="row align-items-center justify-content-between">

      <!-- Left side: Title + Breadcrumb -->
      <div class="col-md-8">
        <h3 class="page-title mb-2">Create Leave Request Form</h3>
        <nav>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('supervisor.dashboard') }}">
                <i class="mdi mdi-home-outline"></i>
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('supervisor.dashboard') }}">
                <i class="mdi mdi-view-dashboard"></i> Profile Dashboard
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('supervisor.leave.list.index') }}">
                <i class="fa fa-file-text"></i> Leave Request Form List
              </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              Create Leave Request Form
            </li>
          </ol>
        </nav>
      </div>

      <!-- Right side: Back Button -->
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ url()->previous() }}" class="btn text-white" style="background-color: #799B3E;">
          <i class="fa fa-arrow-left"></i> Back
        </a>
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
            <div class="box-body">
              <form name="add-leave" id="add-leave" method="post" action ="{{ route('supervisor.leave.user.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="col-12">
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="employee_name">Employee Name</label>
                        <input type="text" name="employee_name" id="employee_name" class="form-control" value="{{ (!empty($user) && !empty($user->name)) ?  $user->name: '' }}" disabled readonly />
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="apply_date">Date <span class="danger">*</span></label>
                        <input type="text" placeholder="dd-mm-yyyy" name="apply_date" id="apply_date" class="form-control flatpickr" value="" />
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
                                <option value="{{ $manager->id }}">{{ $manager->name }}</option>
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
                            <option value="1">Annual Leave</option>
                            <option value="2">Personal Leave</option>
                            <option value="2">Carers Leave</option>
                            <option value="2">Leave Without Pay</option>
                        </select>
                        @if ($errors->has('leave_type'))
                            <span class="text-danger error">{{ $errors->first('leave_type') }}</span>
                        @endif
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="leave_date">Leave Date <span class="danger">*</span></label>
                        <input type="text" placeholder="dd-mm-yyyy" name="leave_date" id="leave_date" class="form-control flatpickr_leave_date" value="" />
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
                        <input type="text" name="return_date" id="return_date" class="form-control flatpickr_return_date" disabled value="" placeholder="Please fill leave date first" />
                      </div>
                        @if ($errors->has('return_date'))
                            <span class="text-danger error">{{ $errors->first('return_date') }}</span>
                        @endif
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="no_of_day">No. Of days <span class="danger">*</span></label>
                        <input type="text" name="no_of_day" id="no_of_day" class="form-control" readonly value="" />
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
                        <textarea name="reason" class="textarea form-control"  rows="10" cols="80" id="reason" placeholder="Type here"></textarea>
                        @if ($errors->has('reason'))
                            <span class="text-danger error">{{ $errors->first('reason') }}</span>
                        @endif
                        <label id="reason-error" class="error" for="reason"></label>
                      </div>

                    </div>
                  </div>
                  <div class="row mt-3 mb-3">
                    {{-- <div class="col-lg-6">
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
                    </div> --}}
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="no_of_day" class="mb-2">Attach Certificate</label>
                        <input type="file" name="attach_certificate[]" id="attach_certificate" class="dropify" multiple />
                        <label id="attach_certificate-error" class="error" for="attach_certificate"></label>
                      </div>
                      @if ($errors->has('attach_certificate'))
                          <span class="text-danger error">{{ $errors->first('attach_certificate') }}</span>
                      @endif
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="no_of_day" class="mb-2">Signature <span class="danger">*</span></label>
                        <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />
                        <label id="user_signature-error" class="error" for="user_signature"></label>
                      </div>
                      @if ($errors->has('user_signature'))
                          <span class="text-danger error">{{ $errors->first('user_signature') }}</span>
                      @endif
                    </div>
                  </div>

                  {{-- <div class="row user_signature mb-3">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label for="no_of_day" class="mb-2">Signature <span class="danger">*</span></label>
                        <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />
                        <label id="user_signature-error" class="error" for="user_signature"></label>
                      </div>
                      @if ($errors->has('user_signature'))
                          <span class="text-danger error">{{ $errors->first('user_signature') }}</span>
                      @endif
                    </div>

                  </div> --}}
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