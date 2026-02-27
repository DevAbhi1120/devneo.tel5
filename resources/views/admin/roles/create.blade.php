@extends('layouts.admin.master.master',['layout'=>'role'])
@section('title', 'NEO - Add Role')
@section('content')
<section class="content">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-header with-border">
          <h4 class="box-title">Create New Role</h4>
        </div>
        <!-- /.box-header -->
        <form class="form" name="add-role" method="post" action="{{ route('admin.role.store') }}">
          @csrf
          <div class="box-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label">Name</label>
                  <input type="text" class="form-control" name="role_name" id="role_name" placeholder="Name" />
                  @if ($errors->has('role_name'))
                      <span class="text-danger error">{{ $errors->first('role_name') }}</span>
                  @endif
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label">Permission</label>
                  {{-- @if($permissions)
                  <div class="row">
                    @foreach($permissions as $permission)
                      @php 
                        $name = Str::replace('-', ' ', $permission->name);
                        $name = Str::title($name);

                       @endphp
                      <div class="col-md-3 mb-3">
                          <input type="checkbox" name ="permission[]" value="{{ $permission->id }}" id="checkbox_{{ $permission->id }}"  aria-invalid="false">
                          <label for="checkbox_{{ $permission->id }}">{{ $name }}</label>
                      </div>
                    @endforeach
                  </div>
                  @endif --}}

                  <table class="table">
                    <thead>
                      <th></th>
                       @if($roles)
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
                                  <input type="checkbox" name ="permission[]" value="{{ $permission->id }}" id="checkbox_{{ $permission->id }}"  aria-invalid="false">
                                  <label for="checkbox_{{ $permission->id }}"></label>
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
              <i class="ti-save-alt"></i> Submit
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