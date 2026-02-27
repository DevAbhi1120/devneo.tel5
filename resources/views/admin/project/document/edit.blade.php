@extends('layouts.admin.master.master',['layout'=>'document'])

@section('title', 'NEO  Edit Document')

@section('content')

<section class="content document">

   <div class="content-header create document">

      <div class="d-block">

        <div class="float-start pb-2">
          <h3 class="page-title">Edit Document</h3>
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

                  <form name="document_edit" id="document_edit" method="post" action="{{ route('admin.document.project.update',[$document->id,$project_id]) }}" enctype="multipart/form-data">

                     @csrf

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                          <div class="row">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="document_title">Document Title <span class="danger">*</span></label>

                                    <input type="text" name="document_title" id="document_title" class="form-control" value="{{ $document->document_title ?? '' }}" placeholder="Document Title" />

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

                                         <option value="1" @if($document->document_type == 1) selected @endif>Safe Work Method Statement (SWMS)</option>

                                         <option value="2" @if($document->document_type == 2) selected @endif>Job Safety Analysis (JSA)</option>

                                         <option value="3" @if($document->document_type == 3) selected @endif>Personal Protective Equipment (PPE) Register</option>

                                         <option value="4" @if($document->document_type == 4) selected @endif>Site Safety Inspection Checklist</option>

                                         <option value="5" @if($document->document_type == 5) selected @endif>Hazard Report Form</option>

                                         <option value="6" @if($document->document_type == 6) selected @endif>Incident Report Form</option>

                                         <option value="7" @if($document->document_type == 7) selected @endif>Risk Assessment Form</option>

                                         <option value="8" @if($document->document_type == 8) selected @endif>Emergency Response Plan</option>

                                         <option value="9" @if($document->document_type == 9) selected @endif>Work Health and Safety (WHS) Management Plan</option>

                                         <option value="10" @if($document->document_type == 10) selected @endif>Site Induction Checklist</option>

                                         <option value="11" @if($document->document_type == 11) selected @endif>Toolbox Meeting Record</option>

                                         <option value="12" @if($document->document_type == 12) selected @endif>Plant and Equipment Register</option>

                                         <option value="13" @if($document->document_type == 13) selected @endif>Chemical Register</option>

                                         <option value="14" @if($document->document_type == 14) selected @endif>First Aid Register</option>

                                     </select>

                                 </div>

                                 @if ($errors->has('document_type'))

                                    <span class="text-danger error">{{ $errors->first('document_type') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="date_submitted">Date Submitted <span class="danger">*</span></label>

                                    <input type="text" name="date_submitted" id="date_submitted" class="form-control" value="{{ \Carbon\Carbon::parse($document->date_submitted)->format('d-m-Y') ?? ''}}" placeholder="Date Submitted" />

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

                                       <option value="{{ Auth::user()->id }}" selected>{{ Auth::user()->name }}</option>

                                    </select>

                                 </div>

                                 @if ($errors->has('submitted_by'))

                                    <span class="text-danger error">{{ $errors->first('submitted_by') }}</span>

                                 @endif

                              </div>
                              
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="job_number">Project No. <span class="danger">*</span></label>
                                    @if(isset($project_id) && $project_id)
                                       <input type="hidden" name="job_number" value="{{ $document->job_number ?? '' }}">
                                    @endif

                                    <select class="form-select" id="job_number" name="job_number" @if(isset($project_id) && $project_id) disabled @endif>
                                          <option value="">Select</option>
                                          @if(!empty($projects))
                                             @foreach($projects as $project)
                                                <option value="{{ $project->id }}" {{ isset($document->job_number) && $document->job_number == $project->id ? 'selected' : '' }}> {{ $project->project_number ?? '' }} </option>
                                             @endforeach
                                          @endif
                                    </select>
                                 </div>

                                 @if ($errors->has('job_number'))
                                    <span class="text-danger error">{{ $errors->first('job_number') }}</span>
                                 @endif
                              </div>


                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="category_id">Document Category</label>
                                    <select class="form-select" name="category_id" id="category_id">
                                        <option value="">Select Category</option>
                                        @if(isset($documentCategories) && $documentCategories)
                                            @foreach($documentCategories as $documentCategory)
                                                <option value="{{ $documentCategory->id ?? '' }}" 
                                                    {{ (isset($document->id) && $documentCategory->id == $document->category_id) ? 'selected' : '' }}>
                                                    {{ $documentCategory->title ?? '' }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        @if( $document->documents->count() > 0)



                           <div class="row">

                                <div class="document_list">

                                    <div class="form-group">

                                       <ul class="list-inline">

                                          @foreach($document->documents as $key=>$doc)

                                             @if($doc->type == 3)

                                                @php

                                                   $document_url            = asset('assets/images/doc_icon.png');

                                                @endphp

                                                @elseif($doc->type == 4)

                                                @php

                                                   $document_url            = asset('assets/images/pdf_icon.png');

                                                @endphp

                                                @else

                                                @php

                                                   $fileName            = 'document/'.$document->user_id.'/'.$doc->document_path;

                                                   $document_url        = Storage::url($fileName);

                                                @endphp

                                             @endif





                                             <li>

                                                <div class="thumbnail">

                                                   <img src="{{ $document_url }}" alt="Document {{ $key }}">

                                                   <a href="{{ $document_url }}" download target="_blank" class="download-file" title="Download File"><i class="fa fa-download"></i></a>

                                                   <a href="javascript:void(0)" data-url="{{ route('admin.document.project.file.delete',[$doc->id,$project_id]) }}" class="remove-file"><i class="fa fa-times"></i></a>

                                                </div>

                                             </li>

                                           @endforeach

                                       </ul>

                                    </div>

                                 </div>

                              </div>

                         @endif



                           <div class="row">

                              <div class="col-lg-12 document_upload" id="document_upload">

                                 <div class="document_file_list">

                                    <div class="doc-file">

                                       <div class="form-group">

                                          <label for="document_upload">Document Upload</label>

                                          <input type="file" name="document_upload[]" id="document_upload_0"  class="form-control document_file" />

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

                                    <textarea class="form-control textarea" name="notes" id="notes" rows="13">{!! $document->notes !!}</textarea>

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

