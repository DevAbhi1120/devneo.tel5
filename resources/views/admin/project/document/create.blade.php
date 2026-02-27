@extends('layouts.admin.master.master',['layout'=>'document'])

@section('title', 'NEO Add Document')

@section('content')

<section class="content document">

   <div class="content-header document">

      <div class="d-block">

         <div class="float-start pb-2">
            <h3 class="page-title">Create Project Document</h3>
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

                  <form name="document_create" id="document_create" method="post" action="{{ route('admin.document.project.store',[$project_id]) }}" enctype="multipart/form-data">

                     @csrf

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                          <div class="row">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="document_title">Document Title <span class="danger">*</span></label>

                                    <input type="text" name="document_title" id="document_title" class="form-control" placeholder="Document Title" />

                                 </div>

                                 @if ($errors->has('document_title'))

                                    <span class="text-danger error">{{ $errors->first('document_title') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="document_type">Document Type <span class="danger">*</span></label>

                                     <select name="document_type" id="document_type" class="form-select">

                                         <option value="">Select</option>

                                         <option value="1">Safe Work Method Statement (SWMS)</option>

                                         <option value="2">Job Safety Analysis (JSA)</option>

                                         <option value="3">Personal Protective Equipment (PPE) Register</option>

                                         <option value="4">Site Safety Inspection Checklist</option>

                                         <option value="5">Hazard Report Form</option>

                                         <option value="6">Incident Report Form</option>

                                         <option value="7">Risk Assessment Form</option>

                                         <option value="8">Emergency Response Plan</option>

                                         <option value="9">Work Health and Safety (WHS) Management Plan</option>

                                         <option value="10">Site Induction Checklist</option>

                                         <option value="11">Toolbox Meeting Record</option>

                                         <option value="12">Plant and Equipment Register</option>

                                         <option value="13">Chemical Register</option>

                                         <option value="14">First Aid Register</option>

                                     </select>

                                 </div>

                                 @if ($errors->has('document_type'))

                                    <span class="text-danger error">{{ $errors->first('document_type') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="date_submitted">Date Submitted <span class="danger">*</span></label>

                                    <input type="text" name="date_submitted" id="date_submitted" class="form-control" placeholder="Date Submitted" />

                                 </div>

                                 @if ($errors->has('date_submitted'))

                                    <span class="text-danger error">{{ $errors->first('date_submitted') }}</span>

                                 @endif

                              </div>



                           </div>

                           <div class="row">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="submitted_by">Submitted By <span class="danger">*</span></label>

                                    <select class="form-select" name="submitted_by" id="submitted_by">

                                       <option value="">Select</option>

                                       <option value="{{ Auth::user()->id }}">{{ Auth::user()->name }}</option>

                                    </select>

                                 </div>

                                 @if ($errors->has('submitted_by'))

                                    <span class="text-danger error">{{ $errors->first('submitted_by') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="job_number">Project No. <span class="danger">*</span></label>
                                    <input type="hidden" name="job_number" value="{{ isset($project_id) && $project_id ? $project_id : '' }}" class="form-control" />
                                    <select class="form-select" name="job_number" @if(isset($project_id) && $project_id) disabled @endif id="job_number">
                                       @if(isset($projects) && $projects)
                                       <option value="">Select Project No.</option>
                                          @foreach($projects as $project)
                                             <option value="{{isset($project->id) && $project->id ? $project->id : ''}}" {{ isset($project_id) && $project_id == $project->id ? 'selected' : '' }} >{{isset($project->project_number) && $project->project_number ? $project->project_number : ''}}</option>
                                          @endforeach 
                                       @endif
                                       <!-- <option value="">Select</option>

                                       <option value="1">PSV001</option>

                                       <option value="2">PSV002</option>

                                       <option value="3">PSV003</option>

                                       <option value="4">PSV004</option> -->

                                    </select>

                                 </div>

                                 @if ($errors->has('job_number'))

                                    <span class="text-danger error">{{ $errors->first('job_number') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="category_id">Document Category </label>

                                    <select class="form-select" name="category_id" id="category_id">
                                       <option value="">Select Category</option>
                                       @if(isset($documentCategories) && $documentCategories)
                                          @foreach($documentCategories as $documentCategory)
                                             <option value="{{isset($documentCategory->id) && $documentCategory->id ? $documentCategory->id : ''}}">{{isset($documentCategory->title) && $documentCategory->title ? $documentCategory->title : ''}}</option>
                                          @endforeach
                                       @endif

                                    </select>

                                 </div>

                                 @if ($errors->has('category_id'))

                                    <span class="text-danger error">{{ $errors->first('category_id') }}</span>

                                 @endif

                              </div>



                           </div>



                           <div class="row">

                              <div class="col-lg-12 document_upload" id="document_upload">

                                 <div class="document_file_list">

                                    <div class="doc-file">

                                       <div class="form-group">

                                          <label for="document_upload">Document Upload(JPG, JPEG, PNG, WEBP, PDF) <span class="danger">*</span></label>

                                          <input type="file" name="document_upload[]" required id="document_upload_0"  class="form-control document_file" />

                                       </div>

                                       <label id="document_upload_0-error" class="error" for="document_upload_0"></label>

                                    </div>

                                    <div class="doc-add">

                                        <a class="btn btn-primary add-new-doc" href="javascript:void(0)"><i class="fa fa-plus"></i> New Document</a>

                                    </div>

                                 </div>

                              </div>

                           </div>



                           <div class="row">

                              <div class="col-lg-12">

                                 <div class="form-group">

                                    <label for="notes">Notes </label>

                                    <textarea class="form-control textarea" name="notes" id="notes" rows="13"></textarea>

                                 </div>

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

