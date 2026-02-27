@extends('layouts.hseq.master.master',['layout'=>'permission'])

@section('title', 'NEO - Edit Permission')

@section('content')

<section class="content">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-header with-border">

          <h4 class="box-title">Edit Permission</h4>

        </div>

        <!-- /.box-header -->

        <form class="form" method="post" action="{{ route('hseq.permission.update',$permission->id) }}">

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

                    <input type="text" class="form-control" name="permission_name" id="permission_name" placeholder="Name" value="{{ $permission->name }}" autocomplete="no" />

                    @if ($errors->has('permission_name'))

                        <span class="text-danger error">{{ $errors->first('permission_name') }}</span>

                    @endif

                  </div>

                </div>

                @if($permission_cateories)

                  <div class="col-md-12">

                    <div class="form-group">

                      <label class="form-label">Permission Category</label>

                        <select  name="permission_category" id="permission_category" class="form-control select2 select2-hidden-accessible"  data-placeholder="Select Category" style="width: 100%;" tabindex="-1" aria-hidden="true">

                          @foreach ($permission_cateories as $cat)

                            <option value="{{ $cat->id }}" @if($permission->category_id == $cat->id) selected @endif>{{ Str::title($cat->name) }}</option>

                          @endforeach

                      </select>

                      @if ($errors->has('permission_category'))

                          <span class="text-danger error">{{ $errors->first('permission_category') }}</span>

                      @endif

                    </div>

                  </div>

              @endif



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