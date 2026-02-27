@extends('layouts.field.master.master',['layout'=>'leave'])

@section('title', 'NEO Edit Leave Request Form')

@section('content')

<div class="content-header edit-leave py-3" style="height: 80px !important;">
  <div class="container-fluid">
    <div class="row align-items-center justify-content-between">

      <!-- Left Section: Title + Breadcrumb -->
      <div class="col-md-8">
        <h3 class="page-title mb-2">Edit Leave Request Form</h3>
        <nav>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('profile.dashboard.index') }}">
                <i class="mdi mdi-view-dashboard"></i> Profile Dashboard
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('leave.list.index') }}">
                <i class="fa fa-file-text"></i> Leave Request Form List
              </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
              Edit Leave Request Form
            </li>
          </ol>
        </nav>
      </div>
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

            <div class="box-body px-0">

              <form name="edit-leave" id="edit-leave" method="post" action ="{{ route('leave.user.update',['id'=>$leave->id]) }}" enctype="multipart/form-data">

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

                        <input type="text" name="apply_date" id="apply_date_edi" class="form-control flatpickr_date" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->apply_date)->format('d-m-Y'): '' }}" />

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

                          <label for="assigned_to">Assigned To <span class="danger">*</span></label>

                          <select  name="assigned_to" id="assigned_to" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Assigned To" style="width: 100%;" tabindex="-1" aria-hidden="true" @if(isset($leave->status) && $leave->status == 5) disabled @endif>

                            <option value="">Select Assigned to</option>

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

                        <select name="leave_type" id="leave_type" class="form-select" @if(isset($leave->status) && $leave->status == 5) disabled @endif>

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

                        <label for="leave_date">Leave Start Date<span class="danger">*</span></label>

                        <input type="text" name="leave_date" id="leave_date" class="form-control flatpickr_leave_date"  value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y'): '' }}" @if(isset($leave->status) && $leave->status == 5) disabled @endif />

						</div>

							@if ($errors->has('leave_date'))

								<span class="text-danger error">{{ $errors->first('leave_date') }}</span>

							@endif

						</div>

                  </div>

                  <div class="row mb-3">

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="return_date">Return Date<span class="danger">*</span></label>

                        <input type="text" name="return_date" id="return_date" class="form-control edit_flatpickr flatpickr_return_date" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') : '' }}"  placeholder="Please fill leave date first" @if(isset($leave->status) && $leave->status == 5) disabled @endif/>

                      </div>

                        @if ($errors->has('return_date'))

                            <span class="text-danger error">{{ $errors->first('return_date') }}</span>

                        @endif

                    </div>

                    <div class="col-lg-6">

                      <div class="form-group">

                        <label for="no_of_day">No. Of Working days <span class="danger">*</span></label>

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

                        <label for="reason" class="mb-2">Comments <span class="danger">*</span></label>

                        <textarea name="reason" class="textarea form-control"  rows="10" cols="80" id="reason" placeholder="Type here" @if(isset($leave->status) && $leave->status == 5) disabled @endif>{{ (!empty($leave)) ?  $leave->message: '' }}</textarea>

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

                   <!--  <div class="col-lg-6">

                      <div class="form-group">

                        <div class="media pt-0 d-block ">

                        <p class="pb-1 pt-1 mt-1 mb-1"><strong> Annual Leave: </strong> Less than or to 25 days, 1 weeks notice is required

                          Greater than 5 days, 22 weeks notice is required</p>

                          <p class="pb-1 pt-1 mt-1 mb-1"><strong> Rostered Day Off: </strong> Minimum of 2 days notice is required.</p>

                          <p class="pb-1 pt-1 mt-1 mb-1"><strong> Sick Leave: </strong> 1 or more days' sick, a doctor's certificate is required otherwise RDO or Annual Leave hours will be used

                          </p>

                          <p class="pb-1 pt-1 mt-1 mb-1">Sick leave taken before or after a public holiday you will require a doctor certificate otherwise leave without pay will be for all days taken.</p>

                        </div>

                      </div>

                    </div> -->

                
                    @if (isset($leave->status) && $leave->status != 5)
              
                    <div class="col-lg-6">

                      <div class="form-group">

                        <input type="file" name="attach_certificate[]" id="attach_certificate" class="dropify" multiple  />

                        <label id="attach_certificate-error" class="error" for="attach_certificate"></label>

                      </div>

                      @if ($errors->has('attach_certificate'))

                          <span class="text-danger error">{{ $errors->first('attach_certificate') }}</span>

                      @endif

                    </div>
                    @endif

                </div>

                <div class="row user_signature mb-3">

                    <div class="col-lg-6">


                    @if (isset($leave->status) && $leave->status != 5)
						<div class="form-group">

							<label for="no_of_day" class="mb-2">Signature </label>

							<input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />
							<label id="user_signature-error" class="error" for="user_signature"></label>
						</div>
            @endif

						@if ($errors->has('user_signature'))
							<span class="text-danger error">{{ $errors->first('user_signature') }}</span>
						@endif
						@php
							$fileName = 'leave_form_' . $leave->user_id . '/' . $leave->signature;
							$fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
							$signature_url = Storage::url($fileName);
						@endphp
						<input type="hidden" name="existing_signature_path" id="existing_signature_path" value="{{ $leave->signature }}">
						<div class="box box-widget widget-user">
							<div class="widget-user-image {{ isset($leave->status) && $leave->status == 5 ? 'mt-60' : '' }}">
								{{-- @if(in_array(strtolower($fileExt), ['jpg','jpeg','png']))
									<img src="{{ $signature_url }}" alt="Signature" style="max-width: 100%; height: auto;">
								@elseif(in_array(strtolower($fileExt), ['pdf']))
									<a href="{{ $signature_url }}" target="_blank">📄 View PDF</a>
								@elseif(in_array(strtolower($fileExt), ['doc','docx']))
									<a href="{{ $signature_url }}" target="_blank">📄 View Word Document</a>
								@else
									
								@endif --}}
								@if(in_array(strtolower($fileExt), ['jpg','jpeg','png']))
									<img src="{{ $signature_url }}" alt="Signature" style="max-width: 50%; height: auto;">
								@elseif(strtolower($fileExt) == 'pdf')
									<iframe src="{{ $signature_url }}" style="width: 100%; height: 200px;" frameborder="0"></iframe>
								@elseif(in_array(strtolower($fileExt), ['doc', 'docx']))
									<a href="{{ $signature_url }}" target="_blank">📄 Document Download</a>
								@else
									
								@endif
							</div>
						</div>
                    </div>
					
				</div>
				@if(isset($leave->status) && $leave->status != 5)
					@if(isset($leave->leavestatus) && $leave->leavestatus)
						<button type="button" id="show_leave_action_btn" class="btn btn-primary">
							Show Leave Action
						</button>
						<div class="col-12 action-col" id="leave_action_section" style="display: none;">
							<div class="row mr-0 ml-0">
								<div class="col-lg-6">
									<div class="form-group">
									<label for="date_recieved">Date Received</label>
									<input type="text" disabled placeholder="dd-mm-yyyy" class="form-control" value="{{ \Carbon\Carbon::parse($leave->date_recieved)->format('d-m-Y') ?? ''}}" />
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
									<label for="approved_by">Approved By</label>
									<div class="d-flex gap-2">
										<select id="approved_by" disabled class="form-control">
											<option value="{{$user->id}}">{{ optional($leave->manager)->name }}</option>
										</select>
									</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
									<label for="status">Status</label>
									<div class="d-flex gap-2">
										<select id="status" disabled class="form-control">
											<option value="0" {{isset($leave->status) && $leave->status == 0 ? 'selected' : ''}}>Pending</option>
											<option value="1" {{isset($leave->status) && $leave->status == 1 ? 'selected' : ''}}>Amended</option>
											<option value="2" {{isset($leave->status) && $leave->status == 2 ? 'selected' : ''}}>Approved</option>
											<option value="3" {{isset($leave->status) && $leave->status == 3 ? 'selected' : ''}}>Rejected</option>
											<option value="4" {{isset($leave->status) && $leave->status == 4 ? 'selected' : ''}}>Processed</option>
										</select>
									</div>
									</div>
								</div>
								<div class="col-lg-6" id="remove_div_file">
								</div>
								<div class="col-lg-6">
									<div class="form-group">
									<label for="comment" class="mb-2">Add Comment</label>
									<textarea class="form-control" disabled rows="10" cols="80" >{{strip_tags($leave->leavestatus->comment ?? '')}}</textarea>
								</div>
									@php
									$signature = optional($leave->leavestatus)->signature;
									$assignedTo = $leave->assigned_to;
									$filePath = 'public/leave_action/media/' . $assignedTo . '/' . $signature;
									$fileExt = strtolower(pathinfo($signature, PATHINFO_EXTENSION));
									@endphp
									
									@if($signature && Storage::exists($filePath))
									<div class="col-lg-6" id="signature_field">
									<div class="form-group" id="existing_signature" style="margin-top: 25px;">
										@php
											$signatureUrl = Storage::url($filePath);
										@endphp

										@if(in_array($fileExt, ['jpg', 'jpeg', 'png']))
											<img src="{{ $signatureUrl }}" style="height: 222.5px; width: 100%;" alt="User Signature">
										@elseif($fileExt === 'pdf')
											<iframe src="{{ $signatureUrl }}" style="width: 100%; height: 300px;" frameborder="0"></iframe>
										@elseif(in_array($fileExt, ['doc', 'docx']))
											<a href="{{ $signatureUrl }}" class="btn btn-primary" download>📥 Download Word Document</a>
										@else
											<p>Unsupported file format.</p>
										@endif
									</div>
								</div>
								@endif
							</div>
						</div>
					@endif
				@endif
				</div>
				<div class="row ">
                    <div class="form-group text-center" style="margin-top: 10px;">
						@if(isset($leave->status) && $leave->status != 5)
							@if(isset($leave->leavestatus) && $leave->leavestatus->status == 1)
								<input type="submit" class="btn btn-primary" name="submit" value="Re-Submit">
							@else
								<input type="submit" class="btn btn-primary" name="submit" value="Update">
							@endif
						@endif
						{{-- @if(isset($leave->status) && $leave->status == 0)
							<input type="submit" class="btn btn-secondary" name="save_draft" value="Save Draft">
						@endif --}}
					
                    </div>

                  </div>

                </div>

              </form>
              @if(isset($leave->status) && $leave->status == 5)
                <form action="{{ route('leave.user.accept', $leave->id) }}" method="POST">
                  @csrf
                  <button type="submit" name="submit" value="accept_leave" class="btn btn-primary">Accept</button>
                </form>
            @endif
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

  @include('field.leave_form.flash_message.message')

@endsection