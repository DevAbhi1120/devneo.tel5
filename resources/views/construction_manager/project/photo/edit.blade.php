@extends('layouts.construction_manager.master.master',['layout'=>'photo'])

@section('title', 'NEO Edit Photo')

@section('content')

<section class="content photo">

   <div class="content-header create photo">

      <div class="d-block">

        <div class="float-start pb-2">

          <h3 class="page-title">Edit Photo</h3>

        </div>

      </div>

    </div>

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <form name="photo_edit" method="post" class="dropzone" id="photoDropzone" action="{{ route('construction.manager.photo.project.update',[$photo->id,$project_id]) }}" enctype="multipart/form-data">

                     @csrf

                     <input type="hidden" id="route_url" value="{{ route('construction.manager.photo.project.list',[$project_id]) }}" />

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                          <div class="row">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="name">Name <span class="danger">*</span></label>

                                    <input type="text" name="name" id="name" value="{{ $photo->name }}" class="form-control required" placeholder="Name" />

                                 </div>

                                 @if ($errors->has('name'))

                                    <span class="text-danger error">{{ $errors->first('name') }}</span>

                                 @endif

                              </div>

                           </div>



                           @if( $photo->attachment->count() > 0)



                           <div class="row">

                                <div class="document_list">

                                    <div class="form-group">

                                       <ul class="list-inline">



                                          @foreach($photo->attachment as $key=>$doc)

                                             @php

                                                $fileName            = 'photo/'.$photo->user_id.'/'.$doc->photo_path;

                                                $photo_url           = Storage::url($fileName);

                                             @endphp

                                             <li>

                                                <div class="thumbnail">

                                                   <img src="{{ $photo_url }}" alt="Photo {{ $key }}">

                                                   <a href="{{ $photo_url }}" download target="_blank" class="download-file" title="Download File"><i class="fa fa-download"></i></a>

                                                   <a href="javascript:void(0)" data-url="{{ route('construction.manager.photo.project.file.delete',[$doc->id,$project_id]) }}" class="remove-file"><i class="fa fa-times"></i></a>

                                                </div>

                                             </li>

                                           @endforeach

                                       </ul>

                                    </div>

                                 </div>

                              </div>

                         @endif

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

