@extends('layouts.admin.master.master',['layout'=>'permission'])
@section('title', 'NEO - Manage Role Permissions')
@section('content')
<!-- Main content -->
<section class="content permission">
  <div class="row">

    <div class="col-12">
      <div class="box">
        <div class="box-header">
          <h4 class="box-title">Manage Role Permissions</h4>
        </div>
        <div class="box-body">
          @if ($message = Session::get('success'))
          <div class="alert alert-success d-flex align-items-center" role="alert">
            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
              <use xlink:href="#check-circle-fill" />
            </svg>
            <div>
              {{ $message }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          <div class="box-header mb-3">
            <a href="{{ route('admin.role.create') }}"
              class="waves-effect waves-light btn mb-3 bg-gradient-danger">Add Role</a>
          </div>

          
          <form class="form" method="post" action="{{ route('admin.update.permissions') }}">
            @csrf
          <div class="col-md-12 ">
            <div class="form-group">
              <label class="form-label">Permission</label>
              <table class="table">
                <thead>
                  <th></th>
                  @if($roles)
                    @foreach ($roles as $role)
                      <th>{{ Str::title($role->name) }}</th>
                    @endforeach
                  @endif
                </thead>
                <tbody>
                  @if($permissions)
                  @foreach($permissions as $permission)
                  <tr>
                    <td>
                      @php
                      $name = Str::replace('-', ' ', $permission->name);
                      $name = Str::title($name);
                      @endphp
                      {{ $name }}
                    </td>
                    @if($roles)
                    @foreach ($roles as $role)
                    <td>
                      <input type="checkbox" name="permission[{{ $role->id }}][{{$permission->id}}]"
                        value="{{ $permission->id }}"
                        @if(App\Http\Traits\PermissionTrait::getPermissionRole($role->id,$permission->id)) checked
                      @endif id="checkbox_{{ $role->id.'_'.$permission->id }}" aria-invalid="false">
                      <label for="checkbox_{{ $role->id.'_'.$permission->id }}"></label>
                    </td>
                    @endforeach
                    @endif
                  </tr>
                  @endforeach
                  @endif
                </tbody>
              </table>

            </div>
          </div>
          <div class="box-footer">
            <button type="submit" class="btn btn-primary">
              <i class="ti-save-alt"></i> Update Permission
            </button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
@endsection