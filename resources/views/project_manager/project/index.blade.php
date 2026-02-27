@extends('layouts.project_manager.master.master',['layout'=>'project'])

@section('title', 'NEO - Manage Projects')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Manage Projects</h3>

    </div>

    <div class="float-end">

      <a href="{{ route('project.manager.project.create') }}" class="btn btn-primary text-uppercase"><i class="fa-solid fa-plus"></i>Add New Project</a>

    </div>

  </div>

</div>

<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <table id="project_list_table" class="table table-striped table-bordered" data-count="{{ App\Models\Projects::count() }}" data-action="{{ route('project.manager.project.datatable') }}">

              <thead>

               <tr>
                  <th>S.No.</th>
                  <th>Project Region</th>
                  <th>Project No</th>
                  <th>Project Name</th>
                  <th>Client</th>
                  <th>Date Commenced</th>
                  <th>Project Manager</th>
                  <th>Project Engineer</th>
                  <th>Contract manager</th>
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

  @include('project_manager.flash_message.message')

@endsection