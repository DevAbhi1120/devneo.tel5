@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Contract Adjustment List')
@section('content')

<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Contract Adjustment</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('create.new.contract') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Contract</a>
    </div>
  </div>
</div>
<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="table-responsive mt-3">
            <table id="contract_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Employee Name</th>
                  <th>Proposed Effective Date</th>
                  <th>Payment Type</th>
                  <th>Revised Amount</th>
                  <th>Proposed BY</th>
                  <th>To Be Approved By</th>
                  <th>Action</th>                  
                </tr>
              </thead>
              <tbody> 
                @if($allAdjustments)
                  @foreach($allAdjustments as $value)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ Str::title($value->employee_name) }}</td>
                      <td>{{ date('d-m-Y', strtotime($value->effective_date)) ?? '' }}</td>
                      <td>
                        @if(isset($value->payment_type) && $value->payment_type == 'salery')
                        {{-- {{ ucwords($value->payment_type) }} --}}
                          Salary
                        @else
                          Hourly Rate
                        @endif
                      </td>
                      <td>${{ ($value->revised_payment) ?? '0' }}</td>
                      <td>{{ ($value->proposed_by_id) ?? '' }}</td>
                      <td>{{ ($value->to_be_approved_id) ?? '' }}</td>
                      <td class="action">
                            <a href="{{ route('hr.edit.contract',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Client" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('hr.contract.view',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Client"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('hr.contract.delete',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Client" onclick="confirm('Are you sure delete this client?')"><i class="fa fa-trash"></i></a>
                      </td> 
                    </tr>
                  @endforeach
                @else
                  <tr> <td colspan="9">No Client Found!</td></tr>
                @endif 
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
@endsection

@section('flash')
  @include('hr.new_form.flash_message.message')
@endsection