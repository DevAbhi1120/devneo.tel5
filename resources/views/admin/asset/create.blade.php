@extends('layouts.admin.master.master',['layout'=>'asset'])
@section('title', 'NEO - Add Asset')
@section('content')
<div class="content-header asset">
   <div class="d-flex align-items-center">
      <div class="me-auto">
         <h3 class="page-title">Add Asset</h3>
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
               <form name="asset" id="asset_frm" method="post" action="{{ route('admin.asset.store') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                     <div class="col-lg-6">
                        <div class="form-group">
                           <label for="asset_type">Asset Type <span class="danger">*</span></label>
                           <select name="asset_type" id="asset_type" data-route="{{ route('admin.plant.capacity.list') }}" class="form-select">
                              <option value="">Select</option>
                              @if($asset_types)
                                 @foreach ($asset_types as $type)
                                    <option value="{{ $type['id'] }}">{{ $type['name'] }}</option>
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
                           <select name="asset_capacity" id="asset_capacity" class="form-select" disabled>
                              <option value="">Select</option>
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
                           <label for="asset_name">Asset Description <span class="danger">*</span></label>
                           <input type="text" id="asset_name" name="asset_name" class="form-control" placeholder="Enter asset description" />
                        </div>
                        @if ($errors->has('asset_name'))
                           <span class="text-danger error">{{ $errors->first('asset_name') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-6">
                        <div class="form-group">
                           <label for="asset_code">Asset Code <span class="danger">*</span></label>
                           <input type="text" id="asset_code" name="asset_code" class="form-control" placeholder="Enter asset code" />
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
                              <input type="text" id="registration_number" name="registration_number" class="form-control" placeholder="Enter registration number" />
                           </div>
                           @if ($errors->has('registration_number'))
                              <span class="text-danger error">{{ $errors->first('registration_number') }}</span>
                           @endif
                     </div>
                     <div class="col-lg-6">
                        <div class="form-group">
                           <label for="registration_expiry_date">Registration Expiry Date <span class="danger">*</span></label>
                           <input type="text" id="registration_expiry_date" name="registration_expiry_date" required class="form-control" placeholder="dd-mm-yyyy" />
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
                           <input type="text" id="make_of_asset" name="make_of_asset" class="form-control" placeholder="Enter make of asset" />
                        </div>
                        @if ($errors->has('make_of_asset'))
                           <span class="text-danger error">{{ $errors->first('make_of_asset') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-6">
                        <div class="form-group">
                           <label for="model_of_asset">Model of Asset <span class="danger">*</span></label>
                           <input type="text" id="model_of_asset" name="model_of_asset" class="form-control" placeholder="Enter model of asset" />
                        </div>
                        @if ($errors->has('model_of_asset'))
                           <span class="text-danger error">{{ $errors->first('model_of_asset') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-6">
                        <div class="form-group">
                           <label for="unit">Unit</label>
                           <select name="unit" id="unit" class="form-select">
                              <option value="">Select</option>
                              @if($units)
                                    @foreach ($units as $unit)
                                       <option value="{{ $unit->id }}">{{ $unit->name }}</option>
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
                           <label for="rate">Rate</label>
                           <input type="text" step="0.01" id="rate" name="rate" class="form-control" onkeypress="return event.charCode >= 8 && event.charCode <= 57" placeholder="Enter rate" />
                        </div>
                        @if ($errors->has('rate'))
                           <span class="text-danger error">{{ $errors->first('rate') }}</span>
                        @endif
                     </div>
                     <div class="col-lg-6">
                        <!-- <div class="form-group">
                           <label for="year_of_manufacture">Year of Manufacture <span class="danger">*</span></label>
                           <input type="text" id="year_of_manufacture" name="year_of_manufacture" class="form-control" placeholder="Enter year (YYYY)" maxlength="4" pattern="^[0-9]{4}$" title="Please enter a 4-digit year" />
                        </div> -->
                        <!-- <div class="form-group">
                           <label for="year_of_manufacture">Year of Manufacture <span class="danger">*</span></label>
                           <select name="year_of_manufacture" id="year_of_manufacture" class="form-control">
                              <option value="">Select year</option>
                              @php $currentYear = date('Y'); @endphp
                              @for ($year = 3000; $year >= 1980; $year--)
                                 <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                                    {{ $year }}
                                 </option>
                              @endfor
                           </select>
                        </div> -->
                        <div class="form-group">
                           <label for="year_of_manufacture">Year of Manufacture <span class="danger">*</span></label>
                           <select id="year_of_manufacture" name="year_of_manufacture" class="form-control select2"> </select>
                           <!-- <input type="text" id="year_of_manufacture" name="year_of_manufacture" class="form-control" placeholder="Select year" /> -->
                        </div>
                        @if ($errors->has('year_of_manufacture'))
                           <span class="text-danger error">{{ $errors->first('year_of_manufacture') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label for="asset_description">Asset Notes</label>
                           <textarea class="form-control" id="asset_description" name="asset_description" rows="10" placeholder="Enter notes about the asset"></textarea>
                        </div>
                        <label id="asset_description-error" class="error" for="asset_description"></label>
                        @if ($errors->has('asset_description'))
                           <span class="text-danger error">{{ $errors->first('asset_description') }}</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="form-group">
                           <label for="supporting_document">Upload Supporting Documents <span class="danger">*</span></label>
                           <input type="file" id="supporting_document" required name="supporting_document[]" class="form-control" multiple />
                        </div>
                        @if ($errors->has('supporting_document'))
                           <span class="text-danger error">{{ $errors->first('supporting_document') }}</span>
                        @endif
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
   </div>
</section>
@endsection
@section('flash')
  @include('admin.flash_message.message')
@endsection

