@extends('layouts.admin.master.master',['layout'=>'project'])
@section('title', 'NEO - Manage Projects')
@section('content')
<div class="content-header project">
  <div class="d-flex align-items-center justify-content-between flex-wrap">
    <div class="me-auto">
      <h3 class="page-title">Manage Projects</h3>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.project.create') }}" class="btn btn-primary text-uppercase">
        <i class="fa-solid fa-plus"></i> Add New Project
      </a>
      <a class="btn btn-primary" href="{{ route('admin.project.export') }}" alt="Checklist Export">
        <i class="fa fa-file-excel"></i> Export Data
      </a>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <table id="project_list_table" class="table table-striped table-bordered display" data-count="{{ App\Models\Projects::count() }}" data-action="{{ route('admin.project.datatable') }}">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Project Name</th>
                  <th>Project No.</th>
                  <th>Project Code</th>
                  <th>Project Region</th>
                  <th>Project Client</th>
                  <th>Construction Manager</th>
                  <th>Project Manager</th>
                  <th>Supervisor</th>
                  <th>Project Engineer</th>
                  <th>Contract Admin</th>
                  <th>Date Commenced</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection