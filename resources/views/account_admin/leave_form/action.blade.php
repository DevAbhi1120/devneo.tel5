@extends('layouts.account_admin.master.master',['layout'=>'leave'])
@section('title', 'NEO Action Leave Request Form')
@section('content')
<style>
   .wysihtml5-sandbox{
      height: 201.5px !important;
   }
</style>
<div class="content-header create-leave py-3" style="height: 80px !important;">
  <div class="container-fluid">
    <div class="row align-items-center justify-content-between">

      <!-- Left: Page Title & Breadcrumb -->
      <div class="col-md-8">
        <h3 class="page-title mb-2">Leave Request Form</h3>
        <nav>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('account.admin.dashboard') }}">
                <i class="mdi mdi-home-outline"></i>
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('account.admin.leave.list.index') }}">
                <i class="fa fa-file-text"></i> Leave Request Form List
              </a>
            </li>
          </ol>
        </nav>
      </div>

      <!-- Right: Optional Add/Back Button -->
      <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('account.admin.leave.list.index') }}" class="btn btn-sm text-white" style="background-color: #799B3E;">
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
                     <div class="col-12 user-col">
                        <div class="row">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="employee_name">Employee Name</label>
                                 <p class="info">{{ getUserName($leave->user_id) }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 @if(!empty($user) && !empty($user->contract))
                                 @if($user->contract->staff == 1)
                                    @php 
                                       $staff = 'Office'; 
                                    @endphp
                                 @else
                                    @php 
                                       $staff = 'Field'; 
                                    @endphp
                                 @endif
                                 @else
                                    @php 
                                       $staff = ''; 
                                    @endphp
                                 @endif
                                 <label for="field_office">Field/Office</label>
                                 <p class="info">{{ $staff ?? ''}}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="apply_date">Date</label>
                                 <p class="info">{{ \Carbon\Carbon::parse($leave->apply_date)->format('d-m-Y') ?? ''}}</p>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="leave_type">Type of leave</label>
                                 @php
                                    $leaveTypes = [
                                       1 => "Annual Leave",
                                       2 => "Personal Leave",
                                       3 => "Carers Leave",
                                       4 => "Leave Without Pay",
                                    ];
                                 @endphp

                                 <p class="info">{{ $leaveTypes[$leave->leave_type] ?? "Other Leave" }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="leave_date">Leave Date</label>
                                 <p class="info">{{ \Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y') ?? '' }}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="return_date">Return Date</label>
                                 <p class="info">{{ \Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') ?? '' }}</p>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="assigned_to">Assigned To</label>
                                 <p class="info">{{ Str::title($leave->manager->name) ?? ''}}</p>
                              </div>
                           </div>
                           <div class="col-lg-4">
                              <div class="form-group">
                                 <label for="no_of_day">No. Of Leave days</label>
                                 <p class="info">{{ $leave->no_of_days ?? ''}}</p>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="form-group">
                                 <label for="reason" class="mb-2">Purpose for Leave</label>
                                 <div class="reason-info"> {!! $leave->message ?? '' !!} </div>
                              </div>
                           </div>
                        </div>
                        <div class="row mt-3 mb-3">
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <div class="media pt-0 d-block ">
                                    <p class="pb-1 pt-1 mt-1 mb-1"><strong> Annual Leave: </strong> Less than or to 25 days, 1 weeks notice is required
                                       Greater than 5 days, 22 weeks notice is required
                                    </p>
                                    <p class="pb-1 pt-1 mt-1 mb-1"><strong> Rostered Day Off: </strong> Minimum of 2 days notice is required.</p>
                                    <p class="pb-1 pt-1 mt-1 mb-1"><strong> Sick Leave: </strong> 1 or more days' sick, a doctor's certificate is required otherwise RDO or Annual Leave hours will be used
                                    </p>
                                    <p class="pb-1 pt-1 mt-1 mb-1">Sick leave taken before or after a public holiday you will require a doctor certificate
                                       otherwise leave without pay will be for all days taken.
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-6">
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
                                                </tr>
                                                @endforeach
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              @endif
                           </div>
                        </div>
                        <div class="row user_signature mb-3">
                           <div class="col-lg-6">
                              <div class="form-group">
                                 <label for="signature" class="mb-2">Signature</label>
                                 <div class="box box-widget widget-user">
                                    <div class="widget-user-image-view">
                                       @php 
                                          $fileName = 'leave_form_' . $leave->user_id . '/' . $leave->signature;
                                          $signature_url = Storage::url($fileName); 
                                          $fileExt = strtolower(pathinfo($leave->signature, PATHINFO_EXTENSION));
                                       @endphp

                                       @if(in_array($fileExt, ['jpg', 'jpeg', 'png']))
                                          <img src="{{ $signature_url }}" alt="Signature" style="max-width: 80px; height: auto;">
                                       
                                       @elseif($fileExt === 'pdf')
                                          <iframe src="{{ $signature_url }}" style="width: 100%; height: 300px;" frameborder="0"></iframe>
                                       
                                       @elseif(in_array($fileExt, ['doc', 'docx']))
                                          <a href="{{ $signature_url }}" class="btn btn-primary" download>📥 Download Word Document</a>
                                       
                                       @else
                                          <p>Unsupported file type.</p>
                                       @endif
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-12 action-col">
                        <form name="action-leave" id="action-leave" method="post" action="{{ route('account.admin.leave.user.insert.action', [$leave->id]) }}" enctype="multipart/form-data">
                           @csrf
                           <div class="row mr-0 ml-0">

                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="date_recieved">Date Received</label>
                                    <input type="text" disabled placeholder="dd-mm-yyyy" class="form-control" value="{{ optional(optional($leave->leavestatus)->date_recieved) ? \Carbon\Carbon::parse($leave->leavestatus->date_recieved)->format('d-m-Y') : '' }}" />
                                 </div>
                              </div>

                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="approved_by">Approved By</label>
                                    <div class="d-flex gap-2">
                                       <select id="approved_by" disabled class="form-control">
                                          <option value="{{ optional($leave->manager)->action_by }}">{{ optional($leave->manager)->name }}</option>
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="status">Status</label>
                                    <div class="d-flex gap-2">
                                       <select id="status" disabled class="form-control">
                                          <option value="0" {{ isset($leave->status) && $leave->status == 0 ? 'selected' : '' }}>Pending</option>
                                          <option value="1" {{ isset($leave->status) && $leave->status == 1 ? 'selected' : '' }}>Amended</option>
                                          <option value="2" {{ isset($leave->status) && $leave->status == 2 ? 'selected' : '' }}>Approved</option>
                                          <option value="3" {{ isset($leave->status) && $leave->status == 3 ? 'selected' : '' }}>Rejected</option>
                                          <option value="4" {{ isset($leave->status) && $leave->status == 4 ? 'selected' : '' }}>Processed</option>
                                          <option value="5" {{ isset($leave->status) && $leave->status == 5 ? 'selected' : '' }}>Approval</option>
                                          <option value="6" {{ isset($leave->status) && $leave->status == 6 ? 'selected' : '' }}>Accepted</option>
                                       </select>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-lg-6" id="remove_div_file"></div>

                              <div class="col-lg-6">
                                 <div class="form-group">
                                    <label for="comment" class="mb-2">Add Comment</label>
                                    <textarea class="form-control" disabled rows="10" cols="80">{{ optional($leave->leavestatus)->comment ? strip_tags($leave->leavestatus->comment) : '' }}</textarea>
                                    @if ($errors->has('comment'))
                                          <span class="text-danger error">{{ $errors->first('comment') }}</span>
                                    @endif
                                    <label id="comment-error" class="error" for="comment"></label>
                                 </div>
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
                           <div class="row">
                                 <div class="form-group text-center">
                                    <input type="submit" class="btn btn-primary" name="submit" value="Processed">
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