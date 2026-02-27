@extends('layouts.admin.master.master',['layout'=>'role'])
@section('title', 'NEO - Manage Roles')
@section('content')
<!-- Main content -->
<section class="content role">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title">Manage Roles</h4>
        </div>
        <div class="box-body">
          @if ($message = Session::get('success'))
              <div class="alert alert-success d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                <div>
                  {{ $message }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
          @endif
          <div class="box-header">
            <a href="{{ route('admin.role.create') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger">Add Role</a>
            <a href="{{ route('admin.role.permissions') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger">Manage Role/Permission </a>
            
          </div>
          <div class="table-responsive mt-3">
            <table id="role_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Role Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($roles as $key => $role)
                <tr>
                  <td>{{ ++$i }}</td>
                  <td>{{ $role->name }}</td>
                  <td>
                    @can('role-edit')
                        <a class="btn btn-primary" href="{{ route('admin.role.edit',$role->id) }}">Edit</a>
                        <?php /*<a class="btn btn-primary" onclick="return confirm('Are you sure you want to remove this role?');" href="{{ route('admin.role.delete',$role->id) }}">Delete</a> */ ?>
                    @endcan
                  </td>
                </tr>
              @endforeach
             
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection