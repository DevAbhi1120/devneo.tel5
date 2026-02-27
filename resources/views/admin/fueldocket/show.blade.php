<?php
   use Illuminate\Support\Carbon;
?>

@extends('layouts.admin.master.master',['layout'=>'fueldocket'])
@section('title', 'NEO - View Fuel Docket')
@section('content')
<div class="content-header view docket">
   <div class="d-block">
      <div class="float-start pb-2">
         <h3 class="page-title">View Fuel Docket</h3>
         <div class="d-inline-block align-items-center">
            <nav>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                  <li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.fueldocket.index') }}"><i class="fa fa-file-text"></i> Fuel Docket List </a></li>
                  <li class="breadcrumb-item active" aria-current="page"></i> View Fuel Docket</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center mt-4">
            <div class="col-lg-12">
                <div class="card shadow rounded-3 border-0">
                    <div class="card-header text-white" style="background-color: #616362">
                        <h4 class="mb-0"> Fuel Docket Details</h4>
                        <div class="mt-4 text-end" style="background-color: #799B3E !important">
                            <a href="{{ route('admin.fueldocket.index') }}" class="btn btn-outline-primary" style="color: white"> <i class="fa fa-arrow-left text-white"></i> Back</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="text-secondary mb-3">Basic Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Name</label>
                                <input type="text" class="form-control" value="{{ $docket->name }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="text" class="form-control" value="{{ $docket->email }}" disabled>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Date of Purchase</label>
                                <input type="text" class="form-control" value="{{ Carbon::parse($docket->date_of_purchase)->format('d-m-Y') }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label>Time of Purchase</label>
                                <input type="text" class="form-control" value="{{ Carbon::parse($docket->time_of_purchase)->format('h:i A') }}" disabled>
                            </div>
                        </div>
                        <h5 class="text-secondary mb-3 mt-4">Card Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Name on Card</label>
                                <input type="text" class="form-control" value="{{ $docket->name_on_card }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label>Card Last 4 Digits</label>
                                <input type="text" class="form-control" value="{{ $docket->card_last_digit }}" disabled>
                            </div>
                        </div>
                        <h5 class="text-secondary mb-3 mt-4">Supplier & Location</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Supplier/Distributor</label>
                                <input type="text" class="form-control" value="{{ optional($docket->supplier_name)->supplier_name }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label>Service Station Location</label>
                                <input type="text" class="form-control" value="{{ $docket->service_station_location }}" disabled>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Multiple Purchase</label>
                                <input type="text" class="form-control" value="{{ $docket->multiple_purchase ? 'Yes' : 'No' }}" disabled>
                            </div>
                        </div>
                        <hr>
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
                            <div class="row">
                                <div class="col-md-6">
                                <label for="project_number_{{ $i }}">Project Number<span class="danger">*</span></label>
                                <select disabled id="project_number_{{ $i }}" class="form-select select2" required>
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
                                <input type="text" disabled id="asset_filled_{{ $i }}" class="form-control"
                                        placeholder="Enter Asset Filled" value="{{ $detail['asset_filled'] ?? '' }}" required>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                <label for="asset_number_{{ $i }}">Asset Number<span class="danger">*</span></label>
                                <input type="text" disabled id="asset_number_{{ $i }}" class="form-control"
                                        placeholder="Enter Asset Number" value="{{ $detail['asset_number'] ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                <label for="registration_number_{{ $i }}">Registration Number<span class="danger">*</span></label>
                                <input type="text" disabled id="registration_number_{{ $i }}" class="form-control"
                                        placeholder="Enter Registration Number" value="{{ $detail['registration_number'] ?? '' }}" required>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-4">
                                <label>Fuel Type<span class="danger">*</span></label>
                                <select disabled class="form-control select2" required>
                                    <option value="">Select Fuel Type</option>
                                    <option value="petrol" {{ ($detail['fuel_type'] ?? '') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ ($detail['fuel_type'] ?? '') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="cng" {{ ($detail['fuel_type'] ?? '') == 'cng' ? 'selected' : '' }}>CNG</option>
                                    <option value="lpg" {{ ($detail['fuel_type'] ?? '') == 'lpg' ? 'selected' : '' }}>LPG</option>
                                </select>
                                </div>
                                <div class="col-md-4">
                                <label>Litres<span class="danger">*</span></label>
                                <input type="number" step="0.01" disabled placeholder="Litres"
                                        value="{{ $detail['litres'] ?? '' }}" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                <label>Cost<span class="danger">*</span></label>
                                <input type="number" step="0.01" disabled placeholder="Cost"
                                        value="{{ $detail['cost'] ?? '' }}" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                <label>Odometer Reading<span class="danger">*</span></label>
                                <input type="number" disabled placeholder="Odometer Reading"
                                        value="{{ $detail['odometer_reading'] ?? '' }}" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                <label>Upload Photo Of Receipt</label><br>
                                    @if(!empty($detail['upload_photo_of_receipt']))
                                        <a href="{{ asset('storage/fuel_dockets/'.$docket->id.'/purchase_'.$i.'/'.$detail['upload_photo_of_receipt']) }}" target="_blank" class="btn btn-sm btn-secondary">View Receipt</a>
                                    @else
                                        <input type="text" class="form-control" value="-" disabled>
                                    @endif
                                </div>
                            </div>
                            <hr>
                        @endfor

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <label>Additional Notes</label>
                                <textarea class="form-control" rows="3" disabled>{{ $docket->notes ?? 'N/A' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection