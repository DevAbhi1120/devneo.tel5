@extends('layouts.construction_manager.master.master',['layout'=>'document'])

@section('title', 'NEO  View Document Details')

@section('content')

<section class="content document">

   <div class="content-header create document">

      <div class="d-block">

        <div class="float-start pb-2">

          <h3 class="page-title">View Document Details</h3>



        </div>

      </div>

    </div>

   <div class="row">

      <div class="col-xl-12 col-12">

         <div class="row align-items-start">

            <div class="col-12">

               <div class="box">

                  <form name="document_edit" id="document_edit" method="post" action="#" enctype="multipart/form-data">

                     @csrf

                     <div class="box-body d-flex px-0">

                        <div class="col-lg-12">

                          <div class="row">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="document_title">Document Title <span class="danger">*</span></label>

                                    <input type="text" name="" disabled id="document_title" class="form-control" value="{{ $document->document_title ?? '' }}" placeholder="Document Title" />

                                 </div>

                                 @if ($errors->has('document_title'))

                                    <span class="text-danger error">{{ $errors->first('document_title') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="document_type">Document Type <span class="danger">*</span></label>

                                     <select name="" id="document_type" class="form-select" disabled>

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

                                    <input type="text" name="" disabled id="date_submitted" class="form-control" value="{{ \Carbon\Carbon::parse($document->date_submitted)->format('d-m-Y') ?? ''}}" placeholder="Date Submitted" />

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

                                    <select class="form-select" name="" disabled id="submitted_by">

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

                                    <label for="job_number">Project No <span class="danger">*</span></label>

                                    <select class="form-select" name="" disabled id="job_number">

                                       <option value="">Select</option>

                                       <option value="1" @if($document->job_number == 1) selected @endif>PSV001</option>

                                       <option value="2" @if($document->job_number == 2) selected @endif>PSV002</option>

                                       <option value="3" @if($document->job_number == 3) selected @endif>PSV003</option>

                                       <option value="4" @if($document->job_number == 4) selected @endif>PSV004</option>

                                    </select>

                                 </div>

                                 @if ($errors->has('job_number'))

                                    <span class="text-danger error">{{ $errors->first('job_number') }}</span>

                                 @endif

                              </div>

                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="category_id">Document Categories</label>
                                    <select class="form-select" name="" disabled id="category_id">
                                        <option value="">Select</option>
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

                                    <label for="notes">Notes </label>

                                    <textarea class="form-control" name="" disabled id="notes" rows="13">{{ strip_tags($document->notes) }}</textarea>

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

