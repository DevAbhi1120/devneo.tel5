@extends('layouts.construction_manager.master.master',['layout'=>'permission'])
@section('title', 'NEO - Manage Permissions')
@section('content')
<!-- Main content -->
<section class="content permission">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title">Manage Permissions</h4>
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
            <a href="{{ route('construction.manager.permission.create') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger">Add Permission</a>
          </div>
          <div class="table-responsive mt-3">
            <table id="permission_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Category</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($permissions as $key => $permission)
                @php 
                  $name     = Str::replace('-', ' ', $permission->name);
                  $name     = Str::title($name);
                  $catName  = App\Models\PermissionCategories::find($permission->category_id);
                @endphp
                <tr>
                  <td>{{ ++$i }}</td>
                  <td>{{ $name }}</td>
                  <td>{{ Str::title($catName->name) }}</td>
                  <td>
                      <a class="btn btn-primary" href="{{ route('construction.manager.permission.edit',$permission->id) }}">Edit</a>
                      <a class="btn btn-primary" onclick="return confirm('Are you sure you want to remove this permission?');" href="{{ route('construction.manager.permission.delete',$permission->id) }}">Delete</a>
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