@extends('layouts.field.master.master',['layout'=>'leave'])
@section('title', 'NEO Leave Request Form List')
@section('content')
<div class="content-header py-3">
  <div class="d-flex flex-wrap align-items-center justify-content-between">
    
    <h3 class="page-title mb-3 mb-md-0">Leave Register</h3>
    
    <div class="button-group text-end">
      <a href="{{ url()->previous() }}" class="btn me-2 text-white" style="background-color: #799B3E;">
        <i class="fa fa-arrow-left"></i> Back
      </a>

      <a href="{{ route('leave.user.add') }}" class="btn btn-primary text-uppercase me-2">
        <i class="fa-solid fa-plus"></i> Add Leave Request
      </a>

      <a href="{{ route('leave.user.export', ['id' => $id]) }}" class="btn btn-primary">
        <i class="fa fa-file-excel"></i> Export Data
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
                    <th>Employee Name</th>
                    <th>Type Of Leave</th>
                    <th>Leave Start Date</th>
                    <th>Return Date</th>
                    <th>No. Of Working Days</th>
                    <th>Assigned To</th>
                    <th>Comments</th>
                    <th>Request Status</th>
                    <th>Action</th>
                  </tr>
                 </thead>
                 <tbody>
                  @if($leaves)
                    @foreach ($leaves as $leave)
                       @php
                          $status = ($leave->status == 0) ? "Pending" : (($leave->status == 1) ? "Amended" : (($leave->status == 2) ? "Approved" : (($leave->status == 3) ? "Rejected" : (($leave->status == 5) ? "Waiting For Approval" :(($leave->status == 6) ? "Accepted" : (($leave->status == 4) ? "Processed" : ""))))));

                          $leaveType = ($leave->leave_type == 1) ? "Annual Leave" : (($leave->leave_type == 2) ? "Personal Leave" : (($leave->leave_type == 3) ? "Carers Leave" : (($leave->leave_type == 4) ? "Leave Without Pay" : "")));
                       @endphp
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                            <td>{{ getUserName($leave->user_id) }}</td>
                           <td>{{ $leaveType }}</td>
                           <td>{{ Carbon\Carbon::parse($leave->leave_date)->format('d-m-Y') }}</td>
                           <td>{{ Carbon\Carbon::parse($leave->leave_return_date)->format('d-m-Y') }}</td>    
                           <td>{{ $leave->no_of_days }}</td>                       
                           <td>{{ App\Http\Traits\LeaveTrait::getMangerName($leave->assigned_to) }}</td>
                           <td>
                          @if($leave->certificates->count() > 0)
                          <a href="javascript:void(0)" data-leaveId="{{ $leave->id }}" data-assignedTo={{ $leave->assigned_to }}  data-action="{{ route('admin.leave.user.certificates',[$leave->id]) }}" class="view_certificate">Certificate Attached</a>
                          @else 
                          {!! Str::limit($leave->message, 50) !!} 
                          @endif
                        </td>
                           <td class="{{ Str::slug($status) }}"><span class="status">{{ $status }} </span></td>
                           <td>
                              @if($leave->is_publish == 0)
                                  <a href="{{ route('leave.user.edit',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave Edit"><i class="fa fa-pencil"></i></a>
                                  <a href="{{ route('leave.user.show',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave View"><i class="fa fa-eye"></i></a>
                                  <a href="{{ route('leave.delete',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave Delete" onclick="return confirm('Are you sure delete this leave?')"><i class="fa fa-trash"></i></a>
                                @else
                                  <a href="{{ route('leave.user.edit',[$leave->id])}}" class="action-tooltip {{ in_array($leave->status, [0,1,5]) ? '' : 'd-none' }}" data-toggle="tooltip" data-placement="top" title="Leave Action"><i class="fa fa-pencil"></i></a>
                                  <a href="{{ route('leave.user.show',[$leave->id])}}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Leave View"><i class="fa fa-eye"></i></a>
                              @endif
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
@include('field.leave_form.modal.show_certificates_modal')
@endsection

@section('flash')
  @include('field.leave_form.flash_message.message')
@endsection
