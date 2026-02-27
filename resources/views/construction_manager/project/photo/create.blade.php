@extends('layouts.construction_manager.master.master',['layout'=>'photo'])

@section('title', 'NEO Add Photo')

@section('content')

<section class="content photo">

   <div class="content-header create photo">

      <div class="d-block">

        <div class="float-start pb-2">

          <h3 class="page-title">Create Photo</h3>

        </div>

      </div>

    </div>

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <form name="photo_create" method="post" class="dropzone" id="photoDropzone" action="{{ route('construction.manager.photo.project.store',[$project_id]) }}" enctype="multipart/form-data">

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

