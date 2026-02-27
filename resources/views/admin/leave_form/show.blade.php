@extends('layouts.admin.master.master',['layout'=>'leave'])

@section('title', 'NEO View Leave')

@section('content')

<div class="content-header view-leave py-3" style="height: 80px !important;">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between">
            <div class="col-md-8">
                <h3 class="page-title mb-2">View Leave Request Form</h3>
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
                        <li class="breadcrumb-item active" aria-current="page">
                            Leave Request Form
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

                  <div class="box-body">

                     <div class="row">

                        <div class=" @if($leave->leavestatus()->exists())col-7 user-col view @else col-12 @endif">

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <span>EMPLOYEE NAME</span>
                                       <input type="text" class="form-control" value="{{ getUserName($leave->user_id) }}" disabled>
                                    </div>

                                 </div>

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <span>DATE</span>
                                          <input type="text" class="form-control" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->apply_date)->format('d-m-Y'): '' }}" disabled>
                                    </div>

                                 </div>

                              </div>

                           </div>

                           <div class="post">

                              <div class="row">


                                 <div class="col-lg-6">

                                    <span>FIELD/OFFICE</span>

                                    @if(!empty($user) && !empty($user->contract))

                                       @if($user->contract->staff == 1)

                                          @php $staff = 'Office'; @endphp

                                       @else

                                          @php $staff = 'Field'; @endphp

                                       @endif

                                       @else

                                          @php $staff = 'Office'; @endphp

                                    @endif

                                    
                                    <input type="text" class="form-control" value="{{ $staff }}" disabled>

                                 </div>

                                 <div class="col-lg-6">

                                    <span>ASSIGNED TO</span>

                                    @if($leave->manager->count() > 0)
                                    <input type="text" class="form-control" value="{{ $leave->manager->name ?? '' }}" disabled>
                                    @endif

                                 </div>
                                 

                              </div>

                           </div>

                           <div class="post">

                              <div class="row">

                                    <div class="col-lg-6">

                                    <span>TYPE OF LEAVE</span>
                                       <input type="text" class="form-control" value="@if($leave->leave_type == 1) Annual Leave @else Sick Leave @endif" disabled>


                                 </div>


                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <span>LEAVE START DATE</span>

                                       <input type="text" class="form-control" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y'): '' }}" disabled>

                                    </div>

                                 </div>

                                 
                              </div>

                           </div>

                           <div class="post">

                              <div class="row">


                                 <div class="col-lg-6">

                                    <span>RETURN DATE</span>

                                

                                    <input type="text" class="form-control" value="{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y'): '' }}" disabled>

                                 </div>

                                 <div class="col-lg-6">

                                    <span>NO. OF LEAVE DAYS</span>

                                    <input type="text" class="form-control" value="{{ (!empty($leave)) ?  $leave->no_of_days: '' }}" disabled>

                                 </div>



                              </div>

                           </div>



                           <div class="post">

                              <div class="row">


                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <span>COMMENTS</span>
                                       <input type="text" class="form-control" value="{{ !empty($leave) ? e(html_entity_decode(strip_tags($leave->message))) : '' }}" disabled>
                                    </div>

                                 </div>

                              </div>

                           </div>


                           @if($leave->certificates->count() > 0)

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <span>ATTACH CERTIFICATE </span>

                                       <div class="table-responsive">

                                          <table class="table b-1 border-success">

                                             <thead class="bg-success">

                                                <tr>

                                                   <th class="w-50">#</th>

                                                   <th class="w-50">View Certificate</th>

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

                           </div>

                           @endif

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="col-lg-4">

                                       <span>SIGNATURE</span>

                                       @php 

                                       $fileName            = 'leave_form_'.$leave->user_id.'/'.$leave->signature;

                                       $signature_url        = Storage::url($fileName); 

                                       @endphp

                                       <div class="signature"><img  src="{{ $signature_url }}" alt="Signature" /></div>

                                    </div>

                                 </div>

                              </div>

                           </div>

                           @if($leave->leavestatus()->doesntExist())

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    

                                 </div>

                              </div>

                           </div>

                           @endif

                        </div>

                        @if($leave->leavestatus()->exists())

                        <div class="col-5 action-col view">

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <span>Received Date</span>

                                       <p class="pl-2">{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leavestatus->received_date)->format('d-m-Y'): '' }}

                                       </p>

                                    </div>

                                 </div>

                              </div>

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <span>Comment</span>

                                       <p class="pl-2">{!! (!empty($leave)) ?  $leave->leavestatus->comment: '' !!}</p>

                                    </div>

                                 </div>

                              </div>

                              <div class="row">

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <span>Manager Name</span>

                                       <p class="pl-2">{{ (!empty($leave)) ?  $leave->manager->name: '' }}</p>

                                    </div>

                                 </div>

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <span>Manager Signature</span>

                                       @php 

                                       $fileName            = 'leave_action/media/'.$leave->assigned_to.'/'.$leave->leavestatus->signature;

                                       $signature_url        = Storage::url($fileName); 

                                       @endphp

                                       <div class="signature"><img  src="{{ $signature_url }}" alt="Signature" /></div>

                                    </div>

                                 </div>

                              </div>

                           </div>

                        </div>

                        @endif

                     </div>

                     @if($leave->leavestatus()->exists())

                        <div class="post mt-3 mb-3">

                          <div class="row">

                            <div class="col-lg-12">

                                

                            </div>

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

@endsection