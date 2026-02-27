@extends('layouts.admin.master.master',['layout'=>'asset'])
@section('title', 'NEO - Edit Asset')
@section('content')
<div class="content-header asset">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Edit Asset</h3>
      </div>
      <div class="add-direct-debit-section">
         <div class="form-group">
            <a class="btn btn-primary" href="{{route('admin.asset.list')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content asset">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-body">
            <form name="edit_asset" id="edit_asset_frm" method="post" action="{{ route('admin.asset.update',[$asset->id]) }}" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-6">
                     <div class="form-group">
                        <label for="asset_type">Asset Type <span class="danger">*</span></label>
                        <select name="asset_type" id="asset_type" data-route="{{ route('admin.plant.capacity.list') }}" class="form-select">

                           <option value="">Select</option>

                           @if($asset_types)

                              @foreach ($asset_types as $type)

                                  <option value="{{ $type->id }}" @if($asset->asset_type == $type->id) selected @endif>{{ $type->name }}</option>

                              @endforeach

                           @endif

                        </select>

                     </div>

                     @if ($errors->has('asset_type'))

                        <span class="text-danger error">{{ $errors->first('asset_type') }}</span>

                     @endif

                  </div>



                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="asset_capacity">Asset Capacity <span class="danger">*</span></label>

                        <select name="asset_capacity" id="asset_capacity" class="form-select">

                           <option value="">Select</option>

                           @if($asset_types)

                              @foreach ($asset_capacities as $type)

                                 <option value="{{ $type->id }}" @if($asset->asset_capacity == $type->id) selected @endif>{{ $type->name }}</option>

                              @endforeach

                           @endif

                        </select>

                     </div>

                     @if ($errors->has('asset_capacity'))

                        <span class="text-danger error">{{ $errors->first('asset_capacity') }}</span>

                     @endif

                  </div>
               </div>

               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="asset_code">Asset Description <span class="danger">*</span></label>

                        <input type="text" id="asset_name" name="asset_name" value="{{ $asset->asset_name }}" class="form-control" placeholder="Enter asset description" />

                     </div>

                     @if ($errors->has('asset_name'))

                        <span class="text-danger error">{{ $errors->first('asset_name') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="asset_code">Asset Code <span class="danger">*</span></label>

                        <input type="text" id="asset_code" name="asset_code" class="form-control" value="{{ $asset->asset_code }}" placeholder="Enter asset code" />

                     </div>

                     @if ($errors->has('asset_code'))

                        <span class="text-danger error">{{ $errors->first('asset_code') }}</span>

                     @endif

                  </div>
               </div>

               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="registration_number">Registration Number <span class="danger">*</span></label>

                        <input type="text" id="registration_number" name="registration_number" value="{{ $asset->registration_number }}" class="form-control" placeholder="Enter registration number" />

                     </div>

                     @if ($errors->has('registration_number'))

                        <span class="text-danger error">{{ $errors->first('registration_number') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for=" registration_expiry_date"> Registration Expiry Date <span class="danger">*</span></label>

                        <input type="text" id="registration_expiry_date" name="registration_expiry_date" value="{{ \Carbon\Carbon::parse($asset->registration_expiry_date)->format('d-m-Y') }}"  class="form-control" placeholder="dd-mm-yyyy" />

                     </div>

                     @if ($errors->has('registration_expiry_date'))

                        <span class="text-danger error">{{ $errors->first('registration_expiry_date') }}</span>

                     @endif

                  </div>

               </div>

               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="make_of_asset">Make of Asset <span class="danger">*</span></label>

                        <input type="text" id="make_of_asset" name="make_of_asset" value ="{{ $asset->make_of_asset }}" class="form-control" placeholder="Enter make of asset" />

                     </div>

                     @if ($errors->has('make_of_asset'))

                        <span class="text-danger error">{{ $errors->first('make_of_asset') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="model_of_asset"> Model of Asset <span class="danger">*</span></label>

                        <input type="text" id="model_of_asset" name="model_of_asset" value="{{ $asset->model_of_asset }}" class="form-control" placeholder="Enter model of asset" />

                     </div>

                     @if ($errors->has('model_of_asset'))

                        <span class="text-danger error">{{ $errors->first('model_of_asset') }}</span>

                     @endif

                  </div>

               </div>



               <div class="row">

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="unit">Unit </label>

                        <select name="unit" id="unit" class="form-select">

                           <option value="">Select</option>

                            @if($units)

                              @foreach ($units as $unit)

                                 <option value="{{ $unit->id }}" @if($asset->unit == $unit->id) selected @endif>{{ $unit->name }}</option>

                              @endforeach

                            @endif

                        </select>

                     </div>

                     @if ($errors->has('unit'))

                        <span class="text-danger error">{{ $errors->first('unit') }}</span>

                     @endif

                  </div>

                  <div class="col-lg-6">

                     <div class="form-group">

                        <label for="rate"> Rate </label>

                        <input type="number" id="rate" name="rate" step="0.01" value="{{ $asset->rate }}" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  class="form-control" placeholder="Enter rate" />

                     </div>

                     @if ($errors->has('rate'))

                        <span class="text-danger error">{{ $errors->first('rate') }}</span>

                     @endif

                  </div>

               </div>
               <div class="col-lg-6">
                  <div class="form-group">
                     <label for="year_of_manufacture">Year of Manufacture <span class="danger">*</span></label>
                     <select id="year_of_manufacture" name="year_of_manufacture" class="form-control select2" data-default="{{ $asset->year_of_manufacture ?? '' }}">
                        @php
                           $selectedYear = $asset->year_of_manufacture ?? date('Y');
                        @endphp
                        @for ($year = date('Y'); $year >= 1900; $year--)
                           <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                 {{ $year }}
                           </option>
                        @endfor
                     </select>
                  </div>
                  @if ($errors->has('year_of_manufacture'))
                     <span class="text-danger error">{{ $errors->first('year_of_manufacture') }}</span>
                  @endif
               </div>

               <div class="row">

                  <div class="col-lg-12">

                     <div class="form-group">

                        <label for="asset_description">Asset Notes</label>

                        <textarea class="form-control" id="asset_description" placeholder="Enter notes about the asset" name="asset_description" rows="10">{{ $asset->asset_description ?? '' }}</textarea>

                     </div>

                     <label id="asset_description-error" class="error" for="asset_description"></label>

                     @if ($errors->has('asset_description'))

                        <span class="text-danger error">{{ $errors->first('asset_description') }}</span>

                     @endif

                  </div>

               </div>

               @if($asset->documents->count() > 0)

                  <div class="row mt-3 mb-3">

                     <ul class="list list-inline heading">

                        <li class="list-inline-item">File Name</li>

                        <li class="list-inline-item">View</li>

                        <li class="list-inline-item">Action</li>

                     </ul>

                        @foreach ($asset->documents as $document)

                        @php 

                           $fileName   = 'asset/documents/'.$document->file_path;

                           $url        = Storage::url($fileName); 

                        @endphp

                        <ul class="list list-inline" id="document_{{ $document->id }}">

                           <li class="file_name list-inline-item">

                              <span> {{ getFileNameWithoutExtension($document->name) }} </span>

                           </li>

                           <li class="file_download list-inline-item">

                              <a class="btn btn-primary" href="{{ $url }}" target="_blank"> <i class="fa fa-eye"></i> View </a>

                           </li>

                           <li class="file_delete list-inline-item">

                              <a class="btn btn-danger delete-asset-document" data-route="{{ route('manager.asset.document',[$document->id]) }}" href="javascript:void(0)" data-documentID="{{ $document->id }}"> <i class="fa fa-trash"></i> Delete </a>

                           </li>

                        </ul>

                        @endforeach
                  </div>

               @endif

               <div class="row">

                  <div class="col-lg-12">

                     <div class="form-group">

                        <label for="supporting_document">Upload Supporting Documents<span class="danger">*</span></label>

                        <input type="file" id="supporting_document" name="supporting_document[]" class="form-control" multiple @if($asset->documents->count() < 1) required  @endif/>

                     </div>

                     @if ($errors->has('supporting_document'))

                        <span class="text-danger error">{{ $errors->first('supporting_document') }}</span>

                     @endif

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
<!-- <script>
  var selectManufYear = {{ $asset->year_of_manufacture ? json_encode((int)$asset->year_of_manufacture) : '' }};
</script> -->
</section>

<!-- /.content -->

@endsection



@section('flash')

  @include('admin.flash_message.message')

@endsection