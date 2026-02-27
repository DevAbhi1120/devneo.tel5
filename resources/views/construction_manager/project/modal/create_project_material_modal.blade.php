	<div class="modal center-modal fade" id="add-project-material-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

		<div class="modal-dialog modal-xl modal-dialog-scrollable">

			<div class="modal-content">

				<div class="modal-header">

					<h5 class="modal-title">ADD NEW MATERIALS</h5>

					<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

				</div>

				<form class="material-form" id="material-add" name="material-add"  method="post" action="{{ route('construction.manager.project.material.store') }}" enctype="multipart/form-data" autocomplete="off" >

					@csrf

					<div class="modal-body">

						<div class="row">

							<div class="col-12">

								<div class="row">

									<div class="col-md-3">

										<div class="form-group">

										<label class="category">CATEGORY <span class="danger">*</span></label>

										<select name="material_category" id="categorySelect" class="form-select">

											<option value="">SELECT CATEGORY</option>

											@if($product_categories)

												@foreach ($product_categories as $category)

													<option value="{{ $category['id'] }}">{{ $category['name'] }}</option>

												@endforeach

											@endif

										</select>

										@if ($errors->has('material_category'))

										<span class="text-danger error">{{ $errors->first('material_category') }}</span>

										@endif

										</div>

									</div>

									<div class="col-md-3">

										<div class="form-group">

										<label class="material_item">PRODUCT <span class="danger">*</span></label>
										<select name="material_item" class="form-select" id="productSelect" required>
                                             <option value="">SELECT</option>
                                                     
                                        </select>
										

										@if ($errors->has('material_item'))

										<span class="text-danger error">{{ $errors->first('material_item') }}</span>

										@endif

										</div>

										<input type="text" name="product_name" id="product_name" class="form-control" placeholder="Type product name" style="display:none">

									</div>
									

									<div class="col-md-3">

										<div class="form-group">

										<label class="material_supplier">SUPPLIER <span class="danger">*</span></label>

										<select name="material_supplier" id="material_supplier" class="form-select">

											<option value="">SELECT SUPPLIER</option>

											@if($suppliers)

												@foreach ($suppliers as $supplier)

													<option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>

												@endforeach

											@endif

										</select>

										@if ($errors->has('material_supplier'))

										<span class="text-danger error">{{ $errors->first('material_supplier') }}</span>

										@endif

										</div>

									</div>

									<div class="col-md-3">

										<div class="form-group">

										<label class="material_unit">UNIT <span class="danger">*</span></label>

										<select name="material_unit" id="material_unit" class="form-select">

											<option value="">Select UNIT</option>

											@if($material_units)

												@foreach ($material_units as $unit)

													<option value="{{ $unit->id }}">{{ $unit->name }}</option>

												@endforeach

											@endif

										</select>

										@if ($errors->has('material_unit'))

										<span class="text-danger error">{{ $errors->first('material_unit') }}</span>

										@endif

										</div>

									</div>

								</div>

								<div class="row">

									<div class="col-md-4">

										<div class="form-group">

										<label class="material_rate">RATE <span class="danger">*</span></label>

										<input type="text" class="form-control" name="material_rate" id="material_rate" value="{{old('material_rate')}}" placeholder="TYPE..." autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

										@if ($errors->has('material_rate'))

										<span class="text-danger error">{{ $errors->first('material_rate') }}</span>

										@endif

										</div>

									</div>

									<div class="col-md-6 d-flex">

										<div class="form-group mt-17">

											<label class="material_docket">DOCKETS TO BE PROVIDED BY SUPPLIER? <span class="danger">*</span></label>

											<div class="docket_yes">

												<input type="checkbox" id="docket_yes" name="is_docket_required" value="1" />

												<label for="docket_yes" class="form-label">Yes</label>

											</div>

											<div class="docket_no">

												<input type="checkbox" id="docket_no" name="is_docket_required" value="0" />

												<label for="docket_no" class="form-label">No</label>

											</div>

											<label id="is_docket_required-error" class="error" for="is_docket_required"></label>

										</div>

									</div>

								</div>

							</div>

						</div>

					</div>

					<div class="modal-footer d-flex">

						<button type="submit" class="btn btn-primary save-material">Submit</button>

						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

					</div>

				</form>

			</div>

		</div>

	</div>