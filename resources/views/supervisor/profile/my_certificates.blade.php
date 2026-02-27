@extends('layouts.supervisor.master.master',['layout'=>'profile'])

@section('title', 'NEO My Certificates & Qualifications')

@section('content')

<div class="content-header create profile">

  <div class="d-block">

    <div class="float-start pb-2">

      <h3 class="page-title">My Certificates & Qualifications</h3>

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

                  <div class="col-md-12">

                    <div class="float-end">

                      <a class="btn btn-certificates" data-bs-toggle="modal" data-bs-target="#certificates-qualifications-modal">Add Certificates/Qualifications</a>

                    </div>

                    <div class="certificates_success_msg" id="certificates_success_msg"></div>

                    <div class="table">

                        <table class="table">

                          <thead>

                            <th>#</th>

                            <th>Title</th>

                            <th>Expiry</th>

                            <th>Status</th>

                            <th>Attachment</th>

                          </thead>

                          <tbody id="certificates">

                            @if(!empty($user->certificates))

                               @foreach ($user->certificates as $certificate)

                                    <tr class="certificate_{{ $certificate->id }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ Str::title($certificate->title) }}</td>

                                    <td>{{ Carbon\Carbon::parse($certificate->expiry_date)->format('d-m-Y') }}</td>
                                    
                                    <td>
                                        @php
                                          $expiryDate = \Carbon\Carbon::parse($certificate->expiry_date);
                                          $today = \Carbon\Carbon::today();
                                        @endphp
                                        @if ($expiryDate->gte($today))
                                            <span class="badge bg-success">Current</span>
                                        @else
                                            <span class="badge bg-danger">Expired</span>
                                        @endif
                                    </td>
                                    
                                    <td>

                                      <a href="javascript:void(0)" class="edit_certificate" data-userID="{{ $user->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('supervisor.user.edit.certificate',['id'=>$certificate->id]) }}" title="Edit Certificate"><i class="fa-solid fa-pencil"></i></a>

                                      <a href="javascript:void(0)" class="view_attachment" data-userID="{{ $user->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('supervisor.user.view.attachment') }}" title="View Attachment"><i class="fa-solid fa-eye"></i></a>

                                      {{-- <a href="javascript:void(0)" class="add_attachment" data-userID="{{ $user->id }}" data-cid="{{ $certificate->id }}" title="Add Attachment"><i class="fa-solid fa-plus"></i></a> --}}

                                      <a href="javascript:void(0)" class="delete_certificate" data-userID="{{ $user->id }}" data-cid="{{ $certificate->id }}" data-action="{{ route('supervisor.user.certificate.delete',['id'=>$certificate->id]) }}" title="Delete Certificate"><i class="fa-solid fa-trash"></i></a>

                                    </td>

                                   </tr>

                               @endforeach

                             @else

                             <tr>

                              <td colspan="4" class="text-center no-record">No certificates and qualifications are available</td>

                            </tr>

                            @endif

                              

                          </tbody>

                        </table>

                    </div>

                  </div>

                </div>

                  

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  </div>

</section>

@include('supervisor.profile.modal.certificates_qualifications_modal',['user'=>$user])

@include('supervisor.profile.modal.edit_certificates_qualifications_modal')

@include('supervisor.profile.modal.show_attachment_modal')

@include('supervisor.profile.modal.add_attachment_modal')

@endsection

@section('flash')

  @include('supervisor.flash_message.message')

@endsection