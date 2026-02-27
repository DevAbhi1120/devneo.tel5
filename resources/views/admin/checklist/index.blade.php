@extends('layouts.admin.master.master',['layout'=>'checklist'])
@section('title', 'NEO - Manage checklists')
@section('content')
<div class="content-header view client">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title text-uppercase">Manage CheckList</h3>
    </div>
    <div class="float-end">
      <a href="{{ route('admin.checklist.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i> Checklist Add</a>
      <a class="btn btn-primary" href="{{ route('admin.checklist.download') }}" alt="Checklist Export"><i class="fa fa-file-excel"></i> Export Data</a>
    </div>
  </div>
</div>
<section class="content client list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
          <div class="row mb-3">
            <div class="col-md-4 offset-md-8">
              <input type="text" id="checklistSearch" class="form-control" placeholder="Search..." style="width: 250px;">
            </div>
          </div>
          <div class="table-responsive mt-3">
            <table id="checklist_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Employee First Name</th>
                  <th>Employee last Name</th>
                  <th>Date</th>
                  <th>Survey First Name</th>
                  <th>Survey last Name</th>
                  <th>Survey Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if($checklists)
                  @foreach ($checklists as $client)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $client->user->first_name }}</td>
                        <td>{{ $client->last_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($client->emp_date)->format('d-m-Y') }}</td>
                        <td>{{ $client->completed_by_first_name }}</td>
                        <td>{{ $client->completed_by_last_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($client->completed_by_date)->format('d-m-Y') }}</td>
                        <td class="action">
                            <a href="{{ route('admin.checklist.edit',[$client->id]) }}" data-placement="top" title="Edit Checklist" ><i class="fa fa-pencil"></i></a>
                            <a href="{{ route('admin.checklist.view',[$client->id]) }}" data-placement="top" title="View Checklist"><i class="fa fa-eye"></i></a>
                        </td>
                     </tr>
                  @endforeach
                @else
                    <tr> <td colspan="9">No Client Found!</td></tr>
                @endif
              </tbody>
            </table>
            @if($checklists->count() > 0)
              {!! $checklists->withQueryString()->links('pagination::bootstrap-5') !!}
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection
