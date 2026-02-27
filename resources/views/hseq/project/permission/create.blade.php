@extends('layouts.hseq.master.master',['layout'=>'permission'])

@section('title', 'NEO - Add Permission')

@section('content')

<section class="content">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-header with-border">

          <h4 class="box-title">Create Permission</h4>

        </div>

        <!-- /.box-header -->

    

        <form class="form" name="permission-add" method="post" action="{{ route('hseq.permission.store') }}" autocomplete="off">

          @csrf

          <div class="box-body">

            <div class="row">

              <div class="col-md-12">

                <div class="form-group">

                  <label class="form-label">Name</label>

                  <input type="text" class="form-control" name="permission_name" id="permission_name" placeholder="Name" autocomplete="no" />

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

                    <option value="">Select Category</option>

                   @foreach ($permission_cateories as $cat)

                    <option value="{{ $cat->id }}">{{ Str::title($cat->name) }}</option>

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