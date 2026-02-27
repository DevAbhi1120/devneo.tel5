@extends('layouts.admin.master.master',['layout'=>'fueldocket'])
@section('title', 'NEO - Add Fuel Docket')
@section('content')
<style>
	.is-invalid {
		border-color: #dc3545; 
	}

	.dropify-wrapper + label.error {
		position: relative;
		top: 10px;
		display: block;
		margin-top: 5px;
		color: #ff562f;
	}

	.select2-container {
		width: 100% !important;
		display: block;
	}

	.select2-selection--single {
		height: 38px; 
		padding: 6px 12px;
		line-height: 1.42857143;
	}
	label {
		display: block;
		margin-bottom: 5px;
	}
</style>
<div class="content-header create docket">
	<div class="d-flex justify-content-between align-items-center">
		<div class="float-start pb-2">
			<h3 class="page-title"> Add Fuel Docket</h3>
			<div class="d-inline-block align-items-center">
				<nav>
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
						<li class="breadcrumb-item" aria-current="page"><a href="{{ route('admin.fueldocket.index') }}"><i class="fa fa-file-text"></i> Docket List </a></li>
						<li class="breadcrumb-item active" aria-current="page"></i> Add Fuel Docket</li>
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
				<form class="form" name="docket-add" method="post" action="{{ route('fueldocket.admin.store') }}" enctype="multipart/form-data" autocomplete="off">
				@csrf
				<div class="box-body">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="name">Name<span class="danger">*</span></label>
								<input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}">
								@if ($errors->has('name'))
									<span class="text-danger">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="email">Email<span class="danger">*</span></label>
								<input type="email" name="email" id="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}">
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
								<input type="date" name="date_of_purchase" placeholder="Date of Purchase" id="date_of_purchase" class="form-control" value="{{ old('date_of_purchase') }}">
								@if ($errors->has('date_of_purchase'))
									<span class="text-danger">{{ $errors->first('date_of_purchase') }}</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="time_of_purchase">Time of Purchase</label>
								<input type="time" name="time_of_purchase" id="time_of_purchase" class="form-control" placeholder="Time of Purchase" value="{{ old('time_of_purchase') }}">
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
								<input type="text" name="name_on_card" id="name_on_card" class="form-control" placeholder="Enter Name on Card" value="{{ old('name_on_card') }}">
								@if ($errors->has('name_on_card'))
									<span class="text-danger">{{ $errors->first('name_on_card') }}</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="card_last_digit">Last 4 digits of Card<span class="danger">*</span></label>
								<input type="text" name="card_last_digit" id="card_last_digit" class="form-control" maxlength="4" placeholder="****" value="{{ old('card_last_digit') }}" pattern="\d{4}" inputmode="numeric" title="Please enter exactly 4 digits"/>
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
									<option value="">Select Supplier/Distributor</option>
									@if($suppliers)
										@foreach ($suppliers as $supplier)
											<option value="{{ $supplier['id'] }}" {{ old('supplier_distributor') == $supplier['id'] ? 'selected' : '' }}>
												{{ $supplier['supplier_name'] ?? '' }}
											</option>
										@endforeach
									@endif
								</select>
								@if ($errors->has('supplier_distributor'))
									<span class="text-danger d-block mt-1">
										{{ $errors->first('supplier_distributor') }}
									</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="service_station_location">Service Station Location<span class="danger">*</span></label>
								<input type="text" name="service_station_location" id="service_station_location" class="form-control" placeholder="Enter Location" value="{{ old('service_station_location') }}">
								@if ($errors->has('service_station_location'))
									<span class="text-danger">{{ $errors->first('service_station_location') }}</span>
								@endif
							</div>
						</div>
					</div>
					{{-- <div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="project_number">Project Number<span class="danger">*</span></label>
								<select name="project_number" id="project_number" class="form-select select2">
									<option value="">Select Project Number</option>
									@if($projects)
										@foreach ($projects as $project)
											<option value="{{ $project['id'] }}" {{ old('project_number') == $project['id'] ? 'selected' : '' }}>
												{{ $project['project_number'] ?? '' }}
											</option>
										@endforeach
									@endif
								</select>
								@if ($errors->has('project_number'))
									<span class="text-danger">{{ $errors->first('project_number') }}</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="asset_filled">Asset Filled<span class="danger">*</span></label>
								<input type="text" name="asset_filled" id="asset_filled" class="form-control" placeholder="Enter Asset Filled" value="{{ old('asset_filled') }}">
								@if ($errors->has('asset_filled'))
									<span class="text-danger">{{ $errors->first('asset_filled') }}</span>
								@endif
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="asset_number">Asset Number<span class="danger">*</span></label>
								<input type="text" name="asset_number" id="asset_number" class="form-control" placeholder="Enter Asset Number" value="{{ old('asset_number') }}">
								@if ($errors->has('asset_number'))
									<span class="text-danger">{{ $errors->first('asset_number') }}</span>
								@endif
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="registration_number">Registration Number<span class="danger">*</span></label>
								<input type="text" name="registration_number" id="registration_number" class="form-control" placeholder="Enter Registration Number" value="{{ old('registration_number') }}">
								@if ($errors->has('registration_number'))
									<span class="text-danger">{{ $errors->first('registration_number') }}</span>
								@endif
							</div>
						</div>
					</div> --}}
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label for="notes">Notes</label>
								<textarea name="notes" id="notes" rows="4" class="form-control" placeholder="Enter any notes">{{ old('notes') }}</textarea>
							</div>
						</div>
					</div>
					<hr>
					<div id="purchase_container">
						@php
							$oldProjectNumbers = old('project_number', []);
							$oldAssetFilleds = old('asset_filled', []);
							$oldAssetNumbers = old('asset_number', []);
							$oldRegistrationNumbers = old('registration_number', []);
							$oldFuelTypes = old('fuel_type', []);
							$oldLitres = old('litres', []);
							$oldCosts = old('cost', []);
							$oldOdometers = old('odometer_reading', []);
							$oldReceipts = old('upload_photo_of_receipt', []);

							$count = max(
								count($oldProjectNumbers),
								count($oldAssetFilleds),
								count($oldAssetNumbers),
								count($oldRegistrationNumbers),
								count($oldFuelTypes),
								count($oldLitres),
								count($oldCosts),
								count($oldOdometers)
							);
							$count = $count > 0 ? $count : 1;
						@endphp

						@for ($i = 0; $i < $count; $i++)
						<div class="purchase-block border p-3 mb-3 rounded shadow-sm">

							<div class="row">
								<div class="col-md-6">
									<label for="project_number_{{ $i }}">Project Number<span class="danger">*</span></label>
									<select name="project_number[]" id="project_number_{{ $i }}" class="form-select select2" required>
										<option value="">Select Project Number</option>
										@if($projects)
											@foreach ($projects as $project)
												<option value="{{ $project['id'] }}" {{ old('project_number.'.$i) == $project['id'] ? 'selected' : '' }}>
													{{ $project['project_number'] ?? '' }}
												</option>
											@endforeach
										@endif
									</select>
								</div>
								<div class="col-md-6">
									<label for="asset_filled_{{ $i }}">Asset Filled<span class="danger">*</span></label>
									<input type="text" name="asset_filled[]" id="asset_filled_{{ $i }}" class="form-control" placeholder="Enter Asset Filled" value="{{ old('asset_filled.'.$i) }}" required>
								</div>
							</div>

							<div class="row mt-2">
								<div class="col-md-6">
									<label for="asset_number_{{ $i }}">Asset Number<span class="danger">*</span></label>
									<input type="text" name="asset_number[]" id="asset_number_{{ $i }}" class="form-control" placeholder="Enter Asset Number" value="{{ old('asset_number.'.$i) }}" required>
								</div>
								<div class="col-md-6">
									<label for="registration_number_{{ $i }}">Registration Number<span class="danger">*</span></label>
									<input type="text" name="registration_number[]" id="registration_number_{{ $i }}" class="form-control" placeholder="Enter Registration Number" value="{{ old('registration_number.'.$i) }}" required>
								</div>
							</div>

							<div class="row mt-2">
								<div class="col-md-4">
									<label>Fuel Type<span class="danger">*</span></label>
									<select name="fuel_type[]" class="form-control select2" required>
										<option value="">Select Fuel Type</option>
										<option value="petrol" {{ old('fuel_type.'.$i) == 'petrol' ? 'selected' : '' }}>Petrol</option>
										<option value="diesel" {{ old('fuel_type.'.$i) == 'diesel' ? 'selected' : '' }}>Diesel</option>
										<option value="cng" {{ old('fuel_type.'.$i) == 'cng' ? 'selected' : '' }}>CNG</option>
										<option value="lpg" {{ old('fuel_type.'.$i) == 'lpg' ? 'selected' : '' }}>LPG</option>
									</select>
								</div>
								<div class="col-md-4">
									<label>Litres<span class="danger">*</span></label>
									<input type="number" step="0.01" name="litres[]" placeholder="Litres" value="{{ old('litres.'.$i) }}" class="form-control" required>
								</div>
								<div class="col-md-4">
									<label>Cost<span class="danger">*</span></label>
									<input type="number" step="0.01" value="{{ old('cost.'.$i) }}" name="cost[]" placeholder="Cost" class="form-control" required>
								</div>
							</div>

							<div class="row mt-2">
								<div class="col-md-6">
									<label>Odometer Reading<span class="danger">*</span></label>
									<input type="number" name="odometer_reading[]" value="{{ old('odometer_reading.'.$i) }}" placeholder="Odometer Reading" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>Upload Photo Of Receipt<span class="danger">*</span></label>
									<input type="file" name="upload_photo_of_receipt[]" class="form-control dropify" required>
								</div>
							</div>

							<div class="text-end mt-3">
								<button type="button" class="btn btn-danger remove-purchase"><i class="fa fa-trash"></i> Remove</button>
							</div>
						</div>
						@endfor
					</div>

					{{-- <div id="purchase_container">
						@php
							$oldFuelTypes = old('fuel_type', []);
							$oldLitres = old('litres', []);
							$oldCosts = old('cost', []);
							$oldOdometers = old('odometer_reading', []);
							$oldReceipts = old('upload_photo_of_receipt', []);
							$count = max(
								count($oldFuelTypes),
								count($oldLitres),
								count($oldCosts),
								count($oldOdometers)
							);
							$count = $count > 0 ? $count : 1;
						@endphp
						@for ($i = 0; $i < $count; $i++)
						<div class="purchase-block">
							<div class="row">
								<div class="col-md-4">
									<label for="fuel_type">Fuel Type<span class="danger">*</span></label>
									<select name="fuel_type[]" class="form-control select2" required>
										<option value="">Select Fuel Type</option>
										<option value="petrol" {{ old('fuel_type.'.$i) == 'petrol' ? 'selected' : '' }}>Petrol</option>
										<option value="diesel" {{ old('fuel_type.'.$i) == 'diesel' ? 'selected' : '' }}>Diesel</option>
										<option value="cng" {{ old('fuel_type.'.$i) == 'cng' ? 'selected' : '' }}>CNG</option>
										<option value="lpg" {{ old('fuel_type.'.$i) == 'lpg' ? 'selected' : '' }}>LPG</option>>
									</select>
								</div>
								<div class="col-md-4">
									<label>Litres<span class="danger">*</span></label>
									<input type="number" step="0.01" name="litres[]" placeholder="Litres" value="{{ old('litres.'.$i) }}" class="form-control" required>
								</div>
								<div class="col-md-4">
									<label>Cost<span class="danger">*</span></label>
									<input type="number" step="0.01" value="{{ old('cost.'.$i) }}" name="cost[]" placeholder="Cost" class="form-control" required>
								</div>
							</div>
							<div class="row mt-2">
								<div class="col-md-6">
									<label>Odometer Reading<span class="danger">*</span></label>
									<input type="number" name="odometer_reading[]" value="{{ old('odometer_reading.'.$i) }}" placeholder="Odometer Reading" class="form-control" required>
								</div>
								<div class="col-md-6">
									<label>Upload Photo Of Receipt<span class="danger">*</span></label>
									<input type="file" name="upload_photo_of_receipt[]" class="form-control dropify" required>
								</div>
							</div>
							<hr>
							<div class="text-end mt-2">
								<button type="button" class="btn btn-danger remove-purchase"><i class="fa fa-trash"></i> Remove</button>
							</div>
						</div>
						@endfor
					</div> --}}
					<div class="mb-3">
						<button type="button" class="btn btn-success" id="add_more_purchase"><i class="fa fa-plus"></i> Add Multiple Purchase</button>
					</div>
               	</div>
                <div class="box-footer text-center">
					<input type="submit" class="btn btn-primary" name="submit" value="Submit" />
				</div>
            </form>
        </div>
    </div>
</div>
</section>
@endsection