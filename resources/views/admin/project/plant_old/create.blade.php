@extends('layouts.admin.master.master',['layout'=>'project'])

@section('title', 'NEO - Add Plant')

@section('content')

<!-- Main content -->

<div class="content-header project">

  <div class="d-flex align-items-center">

    <div class="me-auto">

      <h3 class="page-title">Add Plant</h3>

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

            <form name="plant" id="plant_frm" method="post" action="{{ route('admin.project.plants.store',[$project->id]) }}" enctype="multipart/form-data">

               @csrf

               <div class="row">

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="belong_to">Supplier <span class="danger">*</span></label>

                        <select name="belong_to" id="belong_to" class="form-select">

                           <option value="">Select</option>

                           @if(isset($suppliers) && $suppliers)

                             @foreach ($suppliers as $supplier)

                               <option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>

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

                        <input type="text" id="plant_id" name="plant_id" class="form-control" placeholder="TYPE" />

                     </div>

                     @if ($errors->has('plant_id'))

                        <span class="text-danger error">{{ $errors->first('plant_id') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_name">Plant Name <span class="danger">*</span></label>

                        <input type="text" id="plant_name" name="plant_name" class="form-control" placeholder="TYPE" />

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

                        <input type="text" id="plant_make" name="plant_make" class="form-control" placeholder="TYPE" />

                     </div>

                     @if ($errors->has('plant_make'))

                        <span class="text-danger error">{{ $errors->first('plant_make') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="plant_model">Model <span class="danger">*</span></label>

                        <input type="text" id="plant_model" name="plant_model" class="form-control" placeholder="TYPE" />

                     </div>

                     @if ($errors->has('plant_model'))

                        <span class="text-danger error">{{ $errors->first('plant_model') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-4">

                     <div class="form-group">

                        <label for="date_commenced">Date Use Commenced <span class="danger">*</span></label>

                        <input type="text" id="date_commenced" name="date_commenced" class="form-select" placeholder="SELECT" />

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

                        <input type="text" id="rate_inc_gst" name="rate_inc_gst" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  placeholder="TYPE" />

                     </div>

                     @if ($errors->has('rate_inc_gst'))

                        <span class="text-danger error">{{ $errors->first('rate_inc_gst') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="rate_exc_gst">Rate (Exc. Gst) <span class="danger">*</span></label>

                        <input type="text" id="rate_exc_gst" name="rate_exc_gst" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  placeholder="TYPE" />

                     </div>

                     @if ($errors->has('rate_exc_gst'))

                        <span class="text-danger error">{{ $errors->first('rate_exc_gst') }}</span>

                     @endif

                  </div>

                  

               </div>



               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="photo">Upload Photo <span class="danger">*</span></label>

                        <input type="file" id="photo" name="photo" class="form-control"  />

                     </div>

                     <label id="photo-error" class="error" for="photo"></label>

                     @if ($errors->has('photo'))

                        <span class="text-danger error">{{ $errors->first('photo') }}</span>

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

                  </div>

                  

               </div>

               <div class="row">

                  <div class="col-12">

                     <div class="form-group">

                        <label for="notes">Notes</label>

                        <textarea class="form-control" name="notes" id="notes" role="10"></textarea>

                     </div>

                  </div>

               </div>

               <div class="row mt-3">

                  <div class="col-12">

                     <div class="form-group submit-btn text-center">

                        <input type="submit" name="submit" id="submit" class="btn btn-primary" value="Add to register" />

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