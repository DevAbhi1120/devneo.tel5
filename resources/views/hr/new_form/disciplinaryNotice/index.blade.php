@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Disciplinary Notice List')
@section('content')

<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Disciplinary Notice</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('create.new.notice') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Notice</a>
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
                  <th>Employee Email</th>
                  <th>Date</th>
                  <th>Discliplinary Action</th>
                  <th>Reviewed By</th>                 
                  <th>Action</th>                  
                </tr>
              </thead>
              <tbody> 
                @if($allNotices)
                  @foreach($allNotices as $value)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ Str::title($value->employee_name) }}</td>
                      <td>{{ ($value->employee_email) ?? '' }}</td>
                      <td>{{ date('d-m-Y', strtotime($value->date)) ?? '' }}</td>
                      <td>{{ ($value->disciplinary_action_by) ?? '' }}</td>
                      <td>{{ ($value->to_be_reviewed_by) ?? '' }}</td>                  
                      <td class="action">
                            <a href="{{ route('hr.edit.notice',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Notice" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('hr.notice.view',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Notice"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('hr.notice.delete',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Notice" onclick="confirm('Are you sure delete this Notice?')"><i class="fa fa-trash"></i></a>
                      </td> 
                    </tr>
                  @endforeach
                @else
                  <tr> <td colspan="9">No Notice Found!</td></tr>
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