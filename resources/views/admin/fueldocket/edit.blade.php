<?php
   use Illuminate\Support\Carbon;
?>
@extends('layouts.admin.master.master',['layout'=>'fueldocket'])
@section('title', 'NEO - Edit Fuel Docket')
@section('content')
<style>
   #second-purchase-section {
      transition: all 0.3s ease-in-out;
   },
   .is-invalid {
		border-color: #dc3545; /* Bootstrap danger red */
	}
   #fuel_type_1 + .select2-container {
      display: block !important;
   }
</style>
<div class="content-header edit docket">
   <div class="d-flex justify-content-between align-items-center">
      <div class="float-start pb-2">
         <h3 class="page-title"> Edit Fuel Docket</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.docket.index') }}"><i class="fa fa-file-text"></i> Fuel Docket List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> Edit Fuel Docket</li>
               </ol>
            </nav>
         </div>
      </div>
      <div class="add-direct-debit-section">
         <div class="form-group">
            <a class="btn btn-primary" href="{{route('admin.fueldocket.index')}}" alt="Back"> <i class="fa fa-arrow-left text-white"></i> Back</a>
         </div>
      </div>
   </div>
</div>
<section class="content">
   <div class="row">
      <div class="col-12">
         @if ($errors->any())
            <div class="alert alert-danger">
               <ul style="margin:0; padding-left: 20px;">
                  @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                  @endforeach
               </ul>
            </div>
         @endif
         <div class="box">
            <form class="form" name="docket-edit" method="post" action="{{ route('fueldocket.admin.update',[$docket->id]) }}" enctype="multipart/form-data" autocomplete="off">
               @csrf
               @method('PUT')
               <div class="box-body">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="name">Name<span class="danger">*</span></label>
                           <input type="text" name="name" id="name" placeholder="Enter Name" class="form-control" value="{{ old('name', $docket->name) }}">
                           @if ($errors->has('name'))
                              <span class="text-danger">{{ $errors->first('name') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="email">Email<span class="danger">*</span></label>
                           <input type="email" name="email" id="email" placeholder="Enter Email" class="form-control" value="{{ old('email', $docket->email) }}">
                           @if ($errors->has('email'))
                              <span class="text-danger">{{ $errors->first('email') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="date_of_purchase">Date of Purchase<span class="danger">*</span></label>
                           <input type="text" name="date_of_purchase" id="date_of_purchase_edit" class="form-control" placeholder="Date of Purchase" value="{{ old('date_of_purchase', Carbon::parse($docket->date_of_purchase)->format('d-m-Y'),) }}">
                           @if ($errors->has('date_of_purchase'))
                              <span class="text-danger">{{ $errors->first('date_of_purchase') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="time_of_purchase">Time of Purchase</label>
                           <input type="time" name="time_of_purchase" placeholder="Time of Purchase" id="time_of_purchase" class="form-control" value="{{ old('time_of_purchase', $docket->time_of_purchase) }}">
                           @if ($errors->has('time_of_purchase'))
                              <span class="text-danger">{{ $errors->first('time_of_purchase') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="name_on_card">Name on Card<span class="danger">*</span></label>
                           <input type="text" name="name_on_card" placeholder="Name on Card" id="name_on_card" class="form-control" value="{{ old('name_on_card', $docket->name_on_card) }}">
                           @if ($errors->has('name_on_card'))
                              <span class="text-danger">{{ $errors->first('name_on_card') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="card_last_digit">Last 4 digits of Card<span class="danger">*</span></label>
                           <input type="text" name="card_last_digit" placeholder="****" id="card_last_digit" class="form-control" maxlength="4" value="{{ old('card_last_digit', $docket->card_last_digit) }}">
                           @if ($errors->has('card_last_digit'))
                              <span class="text-danger">{{ $errors->first('card_last_digit') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="supplier_distributor">Supplier/Distributor<span class="danger">*</span></label>
                           <select name="supplier_distributor" id="supplier_distributor" class="form-select select2">
                              <option value="">Select</option>
                              @foreach ($suppliers as $supplier)
                                 <option value="{{ $supplier['id'] }}" {{ old('supplier_distributor', $docket['supplier_id']) == $supplier['id'] ? 'selected' : '' }}>
                                    {{ $supplier['supplier_name'] }}</option>
                              @endforeach
                           </select>
                           @if ($errors->has('supplier_distributor'))
                              <span class="text-danger">{{ $errors->first('supplier_distributor') }}</span>
                           @endif
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="service_station_location">Service Station Location<span class="danger">*</span></label>
                           <input type="text" name="service_station_location" id="service_station_location" class="form-control" placeholder="Enter Service Station Location" value="{{ old('service_station_location', $docket->service_station_location) }}">
                           @if ($errors->has('service_station_location'))
                              <span class="text-danger">{{ $errors->first('service_station_location') }}</span>
                           @endif
                        </div>
                     </div>
                  </div>
                  <div class="row mt-3">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="notes">Notes</label>
                           <textarea name="notes" id="notes" placeholder="Notes" class="form-control" rows="4">{{ old('notes', $docket->notes) }}</textarea>
                        </div>
                     </div>
                  </div>
                  <hr>
                  <div id="purchase_container">
                     @php
                        $purchaseDetails = isset($docket->purchase_details) && $docket->purchase_details
                              ? json_decode($docket->purchase_details, true)
                              : [];

                        $count = count($purchaseDetails) > 0 ? count($purchaseDetails) : 1;
                     @endphp

                     @for ($i = 0; $i < $count; $i++)
                        @php
                              $detail = $purchaseDetails[$i] ?? [];
                        @endphp

                        <div class="purchase-block border p-3 mb-3 rounded shadow-sm">
                              <div class="row">
                                 <div class="col-md-6">
                                    <label for="project_number_{{ $i }}">Project Number<span class="danger">*</span></label>
                                    <select name="project_number[]" id="project_number_{{ $i }}" class="form-select select2" required>
                                          <option value="">Select Project Number</option>
                                          @foreach ($projects as $project)
                                             <option value="{{ $project['id'] }}"
                                                {{ ($detail['project_number'] ?? '') == $project['id'] ? 'selected' : '' }}>
                                                {{ $project['project_number'] ?? '' }}
                                             </option>
                                          @endforeach
                                    </select>
                                 </div>

                                 <div class="col-md-6">
                                    <label for="asset_filled_{{ $i }}">Asset Filled<span class="danger">*</span></label>
                                    <input type="text" name="asset_filled[]" id="asset_filled_{{ $i }}" class="form-control"
                                          placeholder="Enter Asset Filled" value="{{ $detail['asset_filled'] ?? '' }}" required>
                                 </div>
                              </div>

                              <div class="row mt-2">
                                 <div class="col-md-6">
                                    <label for="asset_number_{{ $i }}">Asset Number<span class="danger">*</span></label>
                                    <input type="text" name="asset_number[]" id="asset_number_{{ $i }}" class="form-control"
                                          placeholder="Enter Asset Number" value="{{ $detail['asset_number'] ?? '' }}" required>
                                 </div>
                                 <div class="col-md-6">
                                    <label for="registration_number_{{ $i }}">Registration Number<span class="danger">*</span></label>
                                    <input type="text" name="registration_number[]" id="registration_number_{{ $i }}" class="form-control"
                                          placeholder="Enter Registration Number" value="{{ $detail['registration_number'] ?? '' }}" required>
                                 </div>
                              </div>

                              <div class="row mt-2">
                                 <div class="col-md-4">
                                    <label>Fuel Type<span class="danger">*</span></label>
                                    <select name="fuel_type[]" class="form-control select2" required>
                                          <option value="">Select Fuel Type</option>
                                          <option value="petrol" {{ ($detail['fuel_type'] ?? '') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                          <option value="diesel" {{ ($detail['fuel_type'] ?? '') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                          <option value="cng" {{ ($detail['fuel_type'] ?? '') == 'cng' ? 'selected' : '' }}>CNG</option>
                                          <option value="lpg" {{ ($detail['fuel_type'] ?? '') == 'lpg' ? 'selected' : '' }}>LPG</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label>Litres<span class="danger">*</span></label>
                                    <input type="number" step="0.01" name="litres[]" placeholder="Litres"
                                          value="{{ $detail['litres'] ?? '' }}" class="form-control" required>
                                 </div>
                                 <div class="col-md-4">
                                    <label>Cost<span class="danger">*</span></label>
                                    <input type="number" step="0.01" name="cost[]" placeholder="Cost"
                                          value="{{ $detail['cost'] ?? '' }}" class="form-control" required>
                                 </div>
                              </div>

                              <div class="row mt-2">
                                 <div class="col-md-6">
                                    <label>Odometer Reading<span class="danger">*</span></label>
                                    <input type="number" name="odometer_reading[]" placeholder="Odometer Reading"
                                          value="{{ $detail['odometer_reading'] ?? '' }}" class="form-control" required>
                                 </div>
                                 <div class="col-md-6">
                                    <label>Upload Photo Of Receipt<span class="danger">*</span></label>
                                    <input type="file" name="upload_photo_of_receipt[]" class="form-control dropify"
                                          data-default-file="{{ !empty($detail['upload_photo_of_receipt']) 
                                             ? asset('storage/fuel_dockets/' . $docket->id . '/purchase_' . $i . '/' . $detail['upload_photo_of_receipt']) 
                                             : '' }}"
                                          {{ empty($detail['upload_photo_of_receipt']) ? 'required' : '' }}>
                                 </div>
                              </div>

                              <div class="text-end mt-3">
                                 <button type="button" class="btn btn-danger remove-purchase"><i class="fa fa-trash"></i> Remove</button>
                              </div>
                        </div>
                     @endfor
                  </div>
                  <div class="mb-3">
                     <button type="button" class="btn btn-success" id="add_more_purchase"><i class="fa fa-plus"></i> Add Multiple Purchase</button>
                  </div>
               </div>
               <div class="box-footer text-center">
                  <input type="submit" class="btn btn-primary" name="update" value="Update" />
               </div>
            </form>
         </div>
      </div>
   </div>
</section>
@endsection