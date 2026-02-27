@extends('layouts.construction_manager.master.master',['layout'=>'leave'])

@section('title', 'NEO View Leave')

@section('content')

<div class="content-header view leave">

   <div class="d-block">

      <div class="float-start pb-2">

         <h3 class="page-title">View Leave</h3>

         <div class="d-inline-block align-items-center">

            <nav>

               <ol class="breadcrumb">

                  <li class="breadcrumb-item"><a href="{{ route('construction.manager.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>

                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('construction.manager.leave.list.index') }}"><i

                     class="fa fa-file-text"></i> Leave List </a></li>

                  <li class="breadcrumb-item active" aria-current="page"></i> View Leave</li>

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

                  <div class="box-body">

                     <div class="row">

                        <div class=" @if($leave->leavestatus()->exists())col-7 user-col view @else col-12 @endif">

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-4">

                                    <div class="info info-author">

                                       <h4>Employee Name</h4>

                                       <p class="pl-2"> {{ getUserName($leave->user_id) }}</p>

                                    </div>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>Field/Office</h4>

                                    @if(!empty($user) && !empty($user->contract))

                                       @if($user->contract->staff == 1)

                                          @php $staff = 'Office'; @endphp

                                       @else

                                          @php $staff = 'Field'; @endphp

                                       @endif

                                       @else

                                          @php $staff = ''; @endphp

                                    @endif

                                    <p class="pl-2"> {{ $staff }}</p>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>Assigned To </h4>

                                    @if($leave->manager->count() > 0)

                                    <p class="pl-2"> {{ $leave->manager->name ?? ''}}</p>

                                    @endif

                                 </div>

                              </div>

                           </div>

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-4">

                                    <div class="info info-author">

                                       <h4>Date</h4>

                                       <p class="pl-2">{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->apply_date)->format('d-m-Y'): '' }}

                                       </p>

                                    </div>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>Type of leave</h4>

                                    @php
                                       $leaveTypes = [
                                          1 => "Annual Leave",
                                          2 => "Personal Leave",
                                          3 => "Carers Leave",
                                          4 => "Leave Without Pay",
                                       ];
                                    @endphp

                                    <p class="info">{{ $leaveTypes[$leave->leave_type] ?? "" }}</p>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>Leave Status </h4>

                                    <p class="pl-2">@if($leave->status == 0) Pending @elseif($leave->status == 1) Approved @elseif($leave->status == 2) Reject @elseif($leave->status == 3) Pending For Manager side @else Pending  @endif

                                 </div>

                              </div>

                           </div>

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-4">

                                    <div class="info info-author">

                                       <h4>Leave Date</h4>

                                       <p class="pl-2">{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y'): '' }}

                                       </p>

                                    </div>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>Return Date</h4>

                                    <p class="pl-2">{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y'): '' }}

                                    </p>

                                 </div>

                                 <div class="col-lg-4">

                                    <h4>No. of @if($leave->no_of_days > 0) Days @else Day @endif </h4>

                                    <p class="pl-2">{{ (!empty($leave)) ?  $leave->no_of_days: '' }}

                                    </p>

                                 </div>

                              </div>

                           </div>

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <h4>Reason </h4>

                                       <p class="pl-2">{!! (!empty($leave)) ?  $leave->message: '' !!}</p>

                                    </div>

                                 </div>

                              </div>

                           </div>

                           @if($leave->certificates->count() > 0)

                           <div class="post">

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <h4>Attach Certificate </h4>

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

                                       <h4>Signature</h4>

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

                                    <div class="text-center">

                                       <a class="btn btn-primary" href="{{ route('construction.manager.leave.list.index') }}">Back</a>

                                    </div>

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

                                       <h4>Received Date</h4>

                                       <p class="pl-2">{{ (!empty($leave)) ?  \Carbon\Carbon::parse($leave->leavestatus->received_date)->format('d-m-Y'): '' }}

                                       </p>

                                    </div>

                                 </div>

                              </div>

                              <div class="row">

                                 <div class="col-lg-12">

                                    <div class="info info-author">

                                       <h4>Comment</h4>

                                       <p class="pl-2">{!! (!empty($leave)) ?  $leave->leavestatus->comment: '' !!}</p>

                                    </div>

                                 </div>

                              </div>

                              <div class="row">

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <h4>Manager Name</h4>

                                       <p class="pl-2">{{ (!empty($leave)) ?  $leave->manager->name: '' }}</p>

                                    </div>

                                 </div>

                                 <div class="col-lg-6">

                                    <div class="info info-author">

                                       <h4>Manager Signature</h4>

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

                                <div class="text-center">

                                  <a class="btn btn-primary" href="{{ route('manager.leave.list.index') }}">Back</a>

                                </div>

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