@extends('layouts.project_manager.master.master',['layout'=>'user'])
@section('title', 'NEO - Manage Users')
@section('content')
<!-- Main content -->
<section class="content user list">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title text-uppercase">Manage Users</h4>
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
          <!-- <div class="box-header">
            <a href="{{ route('project.manager.user.create') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger text-uppercase">Add New User</a>
          </div> -->
          <div class="box-header d-flex justify-content-end">
						<a href="{{ route('project.manager.user.create') }}" class="waves-effect waves-light btn mb-3 bg-gradient-danger text-uppercase">Add New User</a>
					</div>
          <div class="table-responsive mt-3">
            <table id="user_list_table" class="table table-striped table-bordered display">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($users as $key => $user)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ ucfirst($user->name) }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                      {{ $user->roles->pluck('name')[0] ?? '' }}
                  </td>
                  <td>
                      <a class="btn btn-primary" href="{{ route('project.manager.user.edit',$user->id) }}" title="Edit User">Edit</a>
                      <a class="btn btn-primary" onclick="return confirm('Are you sure you want to remove this user?');" href="{{ route('project.manager.user.delete',$user->id) }}" title="Delete User">Delete</a>
                  </td>
                </tr>
              @endforeach

            </table>

            @if($users->count() > 0)
              {!! $users->withQueryString()->links('pagination::bootstrap-5') !!}
            @endif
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
