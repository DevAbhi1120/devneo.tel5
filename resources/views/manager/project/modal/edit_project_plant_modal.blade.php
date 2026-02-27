	<div class="modal center-modal fade" id="edit-project-plant-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">EDIT PLANT</h5>
					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form class="plant-form" id="plant-edit" name="plant-edit"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >
					@csrf
					<div class="modal-body">
						<div class="row">
							<div class="col-12">
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_id">PLANT ID <span class="danger">*</span></label>
											<input type="text" name="plant_id" id="edit_plant_id" class="form-control plant_id" placeholder="Type" />
											@if ($errors->has('plant_id'))
												<span class="text-danger error">{{ $errors->first('plant_id') }}</span>
											@endif
											@if ($errors->has('plant_id'))
												<span class="text-danger error">{{ $errors->first('plant_id') }}</span>
											@endif
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_type">PLANT TYPE <span class="danger">*</span></label>
											<select name="plant_type" id="edit_plant_type" class="form-select">
												<option value="">SELECT TYPE</option>
												@if($asset_types)
													@foreach ($asset_types as $type)
													 <option value="{{ $type->id }}">{{ $type->name }}</option>
													@endforeach
												@endif
											</select>
											@if ($errors->has('plant_type'))
												<span class="text-danger error">{{ $errors->first('plant_type') }}</span>
											@endif
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_capacity">PLANT CAPACITY <span class="danger">*</span></label>
											<select name="plant_capacity" id="edit_plant_capacity" disabled class="form-select">
												<option value="">SELECT CAPACITY</option>
											</select>
											@if ($errors->has('plant_capacity'))
												<span class="text-danger error">{{ $errors->first('plant_capacity') }}</span>
											@endif
										</div>
									</div>

									
								</div>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_code">PLANT CODE <span class="danger">*</span></label>
											<input type="text" class="form-control" name="plant_code" id="edit_plant_code" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('plant_code'))
												<span class="text-danger error">{{ $errors->first('plant_code') }}</span>
											@endif
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_name">PLANT NAME <span class="danger">*</span></label>
											<input type="text" class="form-control" name="plant_name" id="edit_plant_name" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('plant_name'))
												<span class="text-danger error">{{ $errors->first('plant_name') }}</span>
											@endif
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_supplier">SUPPLIER <span class="danger">*</span></label>
											<select name="plant_supplier" id="edit_plant_supplier" class="form-select">
												<option value="">SELECT SUPPLIER</option>
												@if($suppliers)
													@foreach ($suppliers as $supplier)
														<option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>
													@endforeach
												@endif
											</select>
											@if ($errors->has('plant_supplier'))
												<span class="text-danger error">{{ $errors->first('plant_supplier') }}</span>
											@endif
										</div>
									</div>
									
									
								</div>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_registration_number">Registration Number <span class="danger">*</span></label>
											<input type="text" class="form-control" name="plant_registration_number" id="edit_plant_registration_number" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('plant_registration_number'))
												<span class="text-danger error">{{ $errors->first('plant_registration_number') }}</span>
											@endif
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_registration_expiry_date">Registration Expiry Date</label>
											<input type="text" class="form-control" name="registration_expiry_date" id="edit_registration_expiry_date" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('registration_expiry_date'))
												<span class="text-danger error">{{ $errors->first('registration_expiry_date') }}</span>
											@endif
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_make_of_asset">Make of Asset</label>
											<input type="text" class="form-control" name="plant_make_of_asset" id="edit_plant_make_of_asset" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('plant_make_of_asset'))
												<span class="text-danger error">{{ $errors->first('plant_make_of_asset') }}</span>
											@endif
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_model_of_asset">Model of Asset</label>
											<input type="text" class="form-control" name="plant_model_of_asset" id="edit_plant_model_of_asset" value=""  placeholder="TYPE..." autocomplete="no"  />
											@if ($errors->has('plant_model_of_asset'))
												<span class="text-danger error">{{ $errors->first('plant_model_of_asset') }}</span>
											@endif
										</div>
									</div>

									
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_unit">UNIT <span class="danger">*</span></label>
											<select name="plant_unit" id="edit_plant_unit" class="form-select">
												<option value="">Select UNIT</option>
												@if($plant_units)
													@foreach ($plant_units as $unit)
														<option value="{{ $unit->id }}">{{ $unit->name }}</option>
													@endforeach
												@endif
											</select>
											@if ($errors->has('plant_unit'))
												<span class="text-danger error">{{ $errors->first('plant_unit') }}</span>
											@endif
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label class="plant_rate">RATE <span class="danger">*</span></label>
											<input type="text" class="form-control" name="plant_rate" id="edit_plant_rate" value="" placeholder="TYPE..." autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />
											@if ($errors->has('plant_rate'))
												<span class="text-danger error">{{ $errors->first('plant_rate') }}</span>
											@endif
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 d-flex">
										<div class="form-group mt-17">
											<label class="plant_docket">DOCKETS TO BE PROVIDED BY SUPPLIER? <span class="danger">*</span></label>
											<div class="docket_yes">
												<input type="checkbox" id="edit_plant_docket_yes" name="is_plant_docket_required" value="1" />
												<label for="edit_plant_docket_yes" class="form-label">Yes</label>
											</div>
											<div class="docket_no">
												<input type="checkbox" id="edit_plant_docket_no" name="is_plant_docket_required" value="0" />
												<label for="edit_plant_docket_no" class="form-label">No</label>
											</div>
											<label id="is_plant_docket_required-error" class="error" for="is_plant_docket_required"></label>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer d-flex">
						<button type="submit" class="btn btn-primary save-plant">Update</button>
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					</div>
				</form>
			</div>
		</div>
	</div>