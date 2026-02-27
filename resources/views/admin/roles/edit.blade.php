@extends('layouts.admin.master.master',['layout'=>'role'])
@section('title', 'NEO - Edit Role')
@section('content')
<section class="content">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-header with-border">
          <h4 class="box-title">Edit Role</h4>
        </div>
        <!-- /.box-header -->
        <form class="form" name="add-role" method="post" action="{{ route('admin.role.update',$role->id) }}">
          @csrf
          <div class="box-body">
             @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                    </ul>
                </div>
            @endif
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label">Name</label>
                  <input type="text" class="form-control" name="role_name" id="role_name" placeholder="Name" value="{{ $role->name }}" />
                  @if ($errors->has('role_name'))
                      <span class="text-danger error">{{ $errors->first('role_name') }}</span>
                  @endif
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label">Permission</label>
                  <table class="table">
                    <thead>
                      <th></th>
                       @if($role)
                          <th>Action</th>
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
                                  <td>
                                    <input type="checkbox" name ="permission[{{ $role->id }}][{{$permission->id}}]" value="{{ $permission->id }}" @if(App\Http\Traits\PermissionTrait::getPermissionRole($role->id,$permission->id)) checked @endif id="checkbox_{{ $role->id.'_'.$permission->id }}"  aria-invalid="false">
                                    <label for="checkbox_{{ $role->id.'_'.$permission->id }}"></label>
                                  </td>
                              </tr>
                            @endforeach
                          @endif
                      </tbody>
                  </table>
                  @if ($errors->has('permission'))
                      <span class="text-danger error">{{ $errors->first('permission') }}</span>
                  @endif

                  <label id="permission[]-error" class="error" for="permission[]"></label>
                </div>
              </div>
            </div>

          </div>
          <!-- /.box-body -->

          <div class="box-footer">
            <button type="submit" class="btn btn-primary">
              <i class="ti-save-alt"></i> Update
            </button>
          </div>

        </form>
      </div>
      <!-- /.box -->
    </div>
  </div>


  <!-- /.row -->

</section>
@endsection