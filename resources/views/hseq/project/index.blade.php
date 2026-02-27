@extends('layouts.hseq.master.master',['layout'=>'project'])

@section('title', 'NEO - Manage Projects')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Manage Projects</h3>

    </div>

    <div class="float-end">

      <a href="{{ route('hseq.project.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Project</a>

    </div>

  </div>

</div>

<section class="content project list">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">
            <table id="project_list_table" class="table table-striped table-bordered" data-count="{{ App\Models\Projects::count() }}" data-action="{{ route('hseq.project.datatable') }}">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Project Name</th>
                  <th>Project No.</th>
                  <th>Project Region</th>
                  <th>Client</th>
                  <th>Project Manager</th>
                  <th>Supervisor</th>
                  <th>Project Engineer</th>
                  <th>Contract hseq</th>
                  <th>Construction Manager</th>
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
    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->

@endsection



@section('flash')

  @include('hseq.flash_message.message')

@endsection