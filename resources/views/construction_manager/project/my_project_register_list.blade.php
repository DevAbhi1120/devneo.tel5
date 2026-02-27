@extends('layouts.construction_manager.master.master',['layout'=>'project'])
@section('title', 'NEO - Project Register List')
@section('content')
<!-- Main content -->
<div class="content-header project">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h3 class="page-title">Manage Project Register </h3>
    </div>
  </div>
</div>
<section class="content project list">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <table id="my_project_register_list_table" class="table  table-striped table-bordered" data-count="{{ $count }}" data-action="{{ route('construction.manager.my.project.register.datatable.list') }}">
              <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Project Code</th>
                    <th>Invoice Summary</th>
                    <th>Claim Progress Schedule</th>
                    <th>Claim Payment Summary</th>
                    <th>Variations Register</th>
                    <th>Eot Register</th>
                    <th class="action">Action</th>
                </tr>
              </thead>
              <tbody></tbody>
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
  @include('construction_manager.flash_message.message')
@endsection
