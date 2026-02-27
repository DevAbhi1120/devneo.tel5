@extends('layouts.field.master.master',['layout'=>'photo'])
@section('title', 'NEO Add Photo')
@section('content')
<section class="content photo">
   <div class="content-header create photo">
      <div class="d-block">
        <div class="float-start pb-2">
          <h3 class="page-title">Create Photo</h3>
          <div class="d-inline-block align-items-center">
            <nav>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                <li class="breadcrumb-item" aria-current="page"><a href="{{ route('profile.dashboard.index') }}"><i
                      class="mdi mdi-view-dashboard"></i> Profile Dashboard</a></li>
                <li class="breadcrumb-item" aria-current="page"><a href="{{ route('photo.user.list') }}"><i
                        class="fa fa-file-text"></i> Photo List </a></li>
                <li class="breadcrumb-item active" aria-current="page"></i> Create Photo</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
   <div class="row">
      <div class="col-xl-12 col-12">
         <div class="row align-items-start">
            <div class="col-12">
               <div class="box">
                  <form name="photo_create" method="post" class="dropzone" id="photoDropzone" action="{{ route('photo.user.store') }}" enctype="multipart/form-data">
                     @csrf
                     <div class="box-body d-flex px-0">
                        <div class="col-lg-12">
                          <div class="row">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="name">Name <span class="danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control required" placeholder="Name" />
                                 </div>
                                 @if ($errors->has('name'))
                                    <span class="text-danger error">{{ $errors->first('name') }}</span>
                                 @endif
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="photos">Add Photos <span class="danger">*</span></label>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
                  
                  <div class="row mt-2">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <input type="button" class="btn btn-primary" id="save-photo" name="submit" value="SUBMIT" />
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection