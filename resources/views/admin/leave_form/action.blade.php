@extends('layouts.admin.master.master',['layout'=>'leave'])

@section('title', 'NEO Action Leave Request Form')

@section('content')

<div class="content-header create-leave py-3" style="height: 80px !important;">
  <div class="container-fluid">
    <div class="row align-items-center justify-content-between">

      <!-- Left Side: Title + Breadcrumb -->
      <div class="col-md-8">
        <h3 class="page-title mb-2">Leave Request Form</h3>
        <nav>
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
              <a href="{{ route('admin.dashboard') }}">
                <i class="mdi mdi-home-outline"></i>
              </a>
            </li>
            <li class="breadcrumb-item">
              <a href="{{ route('admin.leave.list.index') }}">
                <i class="fa fa-file-text"></i> Leave Request Form List
              </a>
            </li>
          </ol>
        </nav>
      </div>

      <!-- Right Side: Back Button -->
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

                  <div class="box-body d-flex px-0">

                     <div class="col-7 user-col">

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

                                 @php $staff = 'Office'; @endphp

                                 @else

                                 @php $staff = 'Field'; @endphp

                                 @endif

                                 @else

                                 @php $staff = 'Office'; @endphp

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

                                 <p class="info">{{ $leave->leave_type === 1 ? "Annual Leave" : "Sick Leave" }}</p>

                              </div>

                           </div>

                           <div class="col-lg-4">

                              <div class="form-group">

                                 <label for="leave_date">Leave Start Date</label>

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

                                 <label for="reason" class="mb-2">Comments</label>

                                 <div class="reason-info"> {!! $leave->message ?? '' !!} </div>

                              </div>

                           </div>

                        </div>

                        <div class="row mt-3 mb-3">

                           {{-- <div class="col-lg-6">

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

                           </div> --}}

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
                           @if(isset($leave->signature) && file_exists(public_path($leave->signature)))
                           <div class="col-lg-6">

                              <div class="form-group">

                                 <label for="signature" class="mb-2">Signature</label>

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
                           @endif
                        </div>

                        {{-- <div class="row user_signature mb-3">

                           <div class="col-lg-6">

                              <div class="form-group">

                                 <label for="signature" class="mb-2">Signature</label>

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

                        </div> --}}

                     </div>

                     <!-- Manager action form -->

                     <div class="col-5 action-col">

                      <form name="action-leave" id="action-leave" method="post" action ="{{ route('admin.leave.user.insert.action',[$leave->id]) }}" enctype="multipart/form-data">

                        @csrf

                        <div class="row mr-0 ml-0">

                          <div class="col-12">

                            <div class="form-group">

                              <label for="date_recieved">Date Actioned <span class="danger">*</span></label>

                              <input type="text" name="date_recieved" id="date_recieved" class="form-control flatpickr" value="" />

                            </div>

                            <div class="form-group">

                              <label for="comment" class="mb-2">Add Comment <span class="danger">*</span></label>

                              <textarea name="comment" class="textarea form-control"  rows="10" cols="80" id="comment" placeholder="Type here"></textarea>

                              @if ($errors->has('comment'))

                                  <span class="text-danger error">{{ $errors->first('comment') }}</span>

                              @endif

                              <label id="comment-error" class="error" for="comment"></label>

                            </div>

                          </div>

                          

                        </div>

                        <div class="row user_signature mb-3">

                          <div class="col-lg-12">

                            <div class="form-group">

                              <label for="user_signature" class="mb-2">Signature <span class="danger">*</span></label>

                              <input type="file" name="user_signature"  id="user_signature" class="form-control" value="" />

                              <label id="user_signature-error" class="error" for="user_signature"></label>

                            </div>

                            @if ($errors->has('user_signature'))

                                <span class="text-danger error">{{ $errors->first('user_signature') }}</span>

                            @endif

                          </div>

      

                        </div>

                        <div class="row ">

                          <div class="form-group text-center">

                            <input type="submit" class="btn btn-primary" name="submit" value="APPROVE">

                            <input type="submit" class="btn btn-danger" name="reject" value="REJECT">

                            <!-- <input type="submit" class="btn btn-secondary" name="save_draft" value="SAVE DRAFT"> -->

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