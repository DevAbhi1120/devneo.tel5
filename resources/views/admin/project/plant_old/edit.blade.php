@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Edit Plant')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Edit Plant</h3>

    </div>

  </div>

</div>

<section class="content project plant">

  <div class="row">

    <div class="col-12">

      <div class="box">

        <div class="box-body">

            <div class="row">

               @include('admin.project.my_project_register_inner_calculation',['nav'=>'plant_register','id'=>$project->id])

               @include('admin.project.my_project_register_nav',['nav'=>'plant_register','id'=>$project->id])

            </div>

            <form name="edit_plant" id="edit_plant_frm" method="post" action="{{ route('admin.project.plants.update',[$plant->id,$project->id]) }}" enctype="multipart/form-data">

               @csrf

               <div class="row">

                  {{-- <div class="col-lg-4">

                     <div class="form-group">

                        <label for="belong_to">Supplier <span class="danger">*</span></label>

                        <select name="belong_to" id="belong_to" class="form-select">

                           <option value="">Select</option>

                           <option value="1" @if($plant->belong_to == 1) selected @endif>Neo</option>

                           <option value="2" @if($plant->belong_to == 2) selected @endif>kennards</option>

                           <option value="3" @if($plant->belong_to == 3) selected @endif>Cat Rental</option>

                           <option value="4" @if($plant->belong_to == 4) selected @endif>Brooks Hire</option>

                        </select>

                     </div>

                     @if ($errors->has('belong_to'))

                        <span class="text-danger error">{{ $errors->first('belong_to') }}</span>

                     @endif

                  </div> --}}

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="belong_to">Supplier <span class="danger">*</span></label>

                        <select name="belong_to" id="belong_to" class="form-select">

                           <option value="">Select</option>

                           @if(isset($suppliers) && $suppliers)

                             @foreach ($suppliers as $supplier)

                               <option value="{{ $supplier['id'] }}" @if($plant->belong_to == $supplier['id']) selected @endif>{{ $supplier['name'] }}</option>

                             @endforeach

                           @endif

                        </select>

                     </div>

                     @if ($errors->has('belong_to'))

                        <span class="text-danger error">{{ $errors->first('belong_to') }}</span>

                     @endif

                  </div>


                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_id">Plant Id No. <span class="danger">*</span></label>

                        <input type="text" id="plant_id" name="plant_id" class="form-control" placeholder="TYPE"  value="{{ $plant->plant_id }}"/>

                     </div>

                     @if ($errors->has('plant_id'))

                        <span class="text-danger error">{{ $errors->first('plant_id') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_name">Plant Name <span class="danger">*</span></label>

                        <input type="text" id="plant_name" name="plant_name" class="form-control" placeholder="TYPE" value="{{ $plant->plant_name }}" />

                     </div>

                     @if ($errors->has('plant_name'))

                        <span class="text-danger error">{{ $errors->first('plant_name') }}</span>

                     @endif

                  </div>

               </div>

               <div class="row">

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_make">Make <span class="danger">*</span></label>

                        <input type="text" id="plant_make" name="plant_make" class="form-control" placeholder="TYPE" value="{{ $plant->plant_make }}" />

                     </div>

                     @if ($errors->has('plant_make'))

                        <span class="text-danger error">{{ $errors->first('plant_make') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_model">Model <span class="danger">*</span></label>

                        <input type="text" id="plant_model" name="plant_model" class="form-control" placeholder="TYPE" value="{{ $plant->plant_model }}" />

                     </div>

                     @if ($errors->has('plant_model'))

                        <span class="text-danger error">{{ $errors->first('plant_model') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="date_commenced">Date Use Commenced <span class="danger">*</span></label>

                        <input type="text" id="date_commenced" name="date_commenced" class="form-select" placeholder="SELECT" value="{{ \Carbon\Carbon::parse($plant->date_commenced)->format('d-m-Y') }}" />

                     </div>

                     @if ($errors->has('date_commenced'))

                        <span class="text-danger error">{{ $errors->first('date_commenced') }}</span>

                     @endif

                  </div>

               </div>

               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="rate_inc_gst">Daily Rate (Inc. Gst) <span class="danger">*</span></label>

                        <input type="text" id="rate_inc_gst" name="rate_inc_gst" class="form-control" value="{{ $plant->rate_inc_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  placeholder="TYPE" />

                     </div>

                     @if ($errors->has('rate_inc_gst'))

                        <span class="text-danger error">{{ $errors->first('rate_inc_gst') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="rate_exc_gst">Rate (Exc. Gst) <span class="danger">*</span></label>

                        <input type="text" id="rate_exc_gst" name="rate_exc_gst" class="form-control" value="{{ $plant->rate_exc_gst }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  placeholder="TYPE" />

                     </div>

                     @if ($errors->has('rate_exc_gst'))

                        <span class="text-danger error">{{ $errors->first('rate_exc_gst') }}</span>

                     @endif

                  </div>

                  

               </div>



               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="photo">Upload Photo</label>

                        <input type="file" id="photo" name="photo" class="form-control"  />

                     </div>

                     <label id="photo-error" class="error" for="photo"></label>

                     @if ($errors->has('photo'))

                        <span class="text-danger error">{{ $errors->first('photo') }}</span>

                     @endif



                     @if(!empty($plant->photo) && $plant->photo)

                        <div class="row mt-3 mb-3">

                           @php 
                           
                              $fileName   = 'plant/'.$project->id.'/'.$plant->photo;
                              // $fileName   = 'plant/12/'.$plant->photo;

                              $url        = Storage::url($fileName); 

                           @endphp

                           <div class="col-lg-12">

                              <label for="photo_1" class="float-start"><strong>Photo</strong></label>

                              <div class="photo_src">

                                 <img src="{{ url($url) }}" alt="photo" height="40%" width="40%" />

                              </div>

                           </div>

                        </div>

                     @endif

                  </div>



                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="add_attachment">Add Attachments</label>

                        <input type="file" id="add_attachment" name="attachment[]" multiple="multiple" class="form-control"  />

                     </div>

                     <label id="attachment[]-error" class="error" for="attachment[]"></label>



                     @if ($errors->has('attachment'))

                        <span class="text-danger error">{{ $errors->first('attachment') }}</span>

                     @endif



                     @if($plant->attachments->count() > 0)

                        <div class="row mt-3 mb-3">

                           <ul class="list list-inline heading">

                              <li class="list-inline-item">File Name</li>

                              <li class="list-inline-item">View</li>

                              <li class="list-inline-item">Action</li>

                           </ul>

                              @foreach ($plant->attachments as $attachment)

                              @php 

                                 $fileName   = 'plant/attachments/'.$project->id.'/'.$attachment->file_path;

                                 $url        = Storage::url($fileName); 

                              @endphp

                              <ul class="list list-inline" id="attachment_{{ $attachment->id }}">

                                 <li class="file_name list-inline-item">

                                    <span> {{ getFileNameWithoutExtension($attachment->name) }} </span>

                                 </li>

                                 <li class="file_download list-inline-item">

                                    <a class="btn btn-primary" href="{{ $url }}" target="_blank"> <i class="fa fa-eye"></i> View </a>

                                 </li>

                                 <li class="file_delete list-inline-item">

                                    <a class="btn btn-danger delete-plant-attachment" data-route="{{ route('admin.project.plants.delete.attachment',[$project->id]) }}" href="javascript:void(0)" data-attachmentID="{{ $attachment->id }}"> <i class="fa fa-trash"></i> Delete </a>

                                 </li>

                              </ul>

                              @endforeach

                              

                            

                        </div>

                     @endif

                  </div>

                  

               </div>

               <div class="row">

                  <div class="col-12">

                     <div class="form-group">

                        <label for="notes">Notes</label>

                        <textarea class="form-control" name="notes" id="notes" role="10">{{ $plant->notes ?? '' }}</textarea>

                     </div>

                  </div>

               </div>

               <div class="row mt-3">

                  <div class="col-12">

                     <div class="form-group submit-btn text-center">

                        <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Update" />

                     </div>

                  </div>

               </div>

            </form>

         </div>

      </div>

    </div>



    <!-- /.col -->

  </div>

  <!-- /.row -->

</section>

<!-- /.content -->

@endsection



@section('flash')

  @include('admin.flash_message.message')

@endsection