@extends('layouts.admin.master.master',['layout'=>'document'])

@section('title', 'NEO Add Document')

@section('content')

<section class="content document">

   <div class="content-header create document">

      <div class="d-block">

        <div class="float-start pb-2">

          <h3 class="page-title">Create Project Document Category</h3>

        </div>
        <div class="float-end">
            <button type="submit" class="btn btn-primary" onclick="window.history.back();"> <i class="fa fa-arrow-left text-white"></i> Back </button>
         </div>

      </div>

    </div>

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <form name="document_create" id="document_category_create" method="post" action="{{ route('admin.documentCategories.project.store') }}" enctype="multipart/form-data">

                     @csrf

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                          <div class="row">

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="title">Title <span class="danger">*</span></label>

                                    <input type="text" name="title" id="title" class="form-control" placeholder="Title" />

                                 </div>

                                 @if ($errors->has('title'))

                                    <span class="text-danger error">{{ $errors->first('title') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-6">

                                 <div class="form-group">

                                    <label for="status">Status <span class="danger">*</span></label>

                                     <select name="status" id="status" class="form-select">

                                         <option value="">Select</option>

                                         <option value="1">Active</option>

                                         <option value="0">Inactive</option>

                                     </select>

                                 </div>

                                 @if ($errors->has('status'))
                                    <span class="text-danger error">{{ $errors->first('status') }}</span>
                                 @endif
                              </div>
                           </div>

                           <div class="row">

                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT" />

                                 </div>

                              </div>

                           </div>



                        </div>

                     </div>

                  </form>

               </div>

            </div>

         </div>

      </div>

   </div>

</section>

@endsection

