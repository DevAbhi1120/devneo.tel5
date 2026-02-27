@extends('layouts.contract.master.master',['layout'=>'leave'])
@section('title', 'NEO Leave Request Register')
@section('content')
<div class="content-header">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Leave Request Register</h3>
    </div>
    <div class="float-end pb-2">
      <a href="{{ route('contract.leave.user.add') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Leave Request
      </a>
    </div>
  </div>
</div>
<section class="content leave">
  <div class="row">
    <div class="col-xl-12 col-12">
      <div class="row align-items-start">
        <div class="col-12">
          <div class="box">
            <div class="box-body d-block px-0">
              <table class="table table-responsive" id="leave_list_table">
                 <thead class="table-light">
                  <tr>
                    <th>S.No.</th>
                    <th>Form Type</th>
                    <th>Leave Date</th>
                    <th>Return Date</th>
                    <th>Details</th>
                    <th>No. of Day</th>
                    <th>Assigned to</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                 </thead>
                 <tbody>
                  @if($leaves)
                    @foreach ($leaves as $leave)

                       @php
                          $status  = (($leave->status == 0) ? "Pending" :(($leave->status == 1) ? "Approved" :(($leave->status == 2) ? "Reject" :(($leave->status == 3) ? "Pending to manager" : ""))));
                       @endphp
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                           <td>{{ $leave->leave_type == 1 ? 'Annual' : 'Sick' }}</td>
                           <td>{{ Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y') }}</td>
                           <td>{{ Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') }}</td>
                           <td>@if($leave->certificates->count() > 0) <a href="javascript:void(0)" data-leaveId="{{ $leave->id }}" data-assignedTo={{ $leave->assigned_to }}  data-action="{{ route('manager.leave.user.certificates',[$leave->id]) }}" class="view_certificate">Certificate Attached</a> @else {!! Str::limit($leave->message, 50) !!} @endif</td>
                           <td>{{ $leave->no_of_days }}</td>
                           <td>{{ App\Http\Traits\LeaveTrait::getMangerName($leave->assigned_to) }}</td>
                           <td class="{{ Str::slug($status) }}"><span class="status">{{ $status }} </span></td>
                           <td>
                              <!-- <a href="{{ route('contract.leave.user.action',[$leave->id])}}" class="action-tooltip {{ ($leave->status == 0) ? "d-block" : (($leave->status == 3)  ? "d-block" : "d-none") }}" data-toggle="tooltip" data-placement="top" title="Leave Action"><i class="fa-solid fa-list-check"></i></a> -->
                              <a href="{{ route('contract.leave.user.show',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave View"><i class="fa fa-eye"></i></a>
                           </td>
                        </tr>
                    @endforeach
                    @else
                      <tr>
                        <td colspan="9" class="text-center">No Leave Found!</td>
                      </tr>
                  @endif
                 </tbody>
              </table>
              @if($leaves->count() > 0)
                {!! $leaves->withQueryString()->links('pagination::bootstrap-5') !!}
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@include('contract.leave_form.modal.show_certificates_modal')
@endsection

@section('flash')
  @include('contract.leave_form.flash_message.message')
@endsection



