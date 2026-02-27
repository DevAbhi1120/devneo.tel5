@extends('layouts.hr.master.master',['layout'=>'newForm'])
@section('title', 'NEO Company Induction List')
@section('content')

<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage Company Induction</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('create.new.induction') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Add New Induction</a>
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
                  <th>Induction Date</th>
                  <th>Commencement Date</th>
                  <th>Conducted By</th>                 
                  <th>Action</th>                  
                </tr>
              </thead>
              <tbody> 
                  @if($allInductions)
                  @foreach($allInductions as $value)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ Str::title($value->employee_name) }}</td>
                      <td>{{ ($value->employee_email) ?? '' }}</td>
                      <td>{{ date('d-m-Y', strtotime($value->date_of_induction))  ?? '' }}</td>
                      <td>{{ date('d-m-Y', strtotime($value->emp_com_date)) ?? '' }}</td>
                      <td>{{ ($value->induction_conducted_by) ?? '' }}</td>                  
                      <td class="action">
                            <a href="{{ route('hr.edit.induction',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Edit Notice" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('hr.induction.view',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="View Notice"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('hr.induction.delete',[$value->id]) }}" class="action-tooltip" data-toggle="tooltip" data-placement="top" title="Delete Notice" onclick="confirm('Are you sure delete this Company Induction?')"><i class="fa fa-trash"></i></a>
                      </td> 
                    </tr>
                  @endforeach
                @else
                  <tr> <td colspan="9">No Induction Found!</td></tr>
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