<div class="modal center-modal fade" id="edit-project-labour-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

	<div class="modal-dialog modal-xl modal-dialog-scrollable">

		<div class="modal-content">

			<div class="modal-header">

				<h5 class="modal-title">EDIT LABOUR</h5>

				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

			</div>

			<form class="labour-form" id="labour-edit" name="labour-edit"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >

				@csrf

				<div class="modal-body">

					<div class="row">

						<div class="col-12">

							<div class="row">

								<div class="col-md-4">

									<div class="form-group">

										<label class="name">NAME <span class="danger">*</span></label>

										<input type="text" class="form-control findLabour" data-route="{{ route('admin.project.labour.autocomplete') }}" name="name" id="edit_name" placeholder="TYPE..." value="{{old('name')}}" autocomplete="off" />

										@if ($errors->has('name'))

											<span class="text-danger error">{{ $errors->first('name') }}</span>

										@endif

									</div>

								</div>


							<!-- 	
								<div class="col-md-4">

									<div class="form-group">

										<label class="employer_type">TYPE <span class="danger">*</span></label>

										{{-- <input type="text" class="form-control" name="employer_type" id="edit_employer_type"  value="{{old('employer_type')}}" autocomplete="off" readonly  /> --}}

										<select name="employer_type" class="form-select" id="edit_employer_type" disabled>

											<option value="">Select Type</option>

											<option value="1">Office Staff</option>

											<option value="2">Field Staff</option>

										</select>

										@if ($errors->has('employer_type'))

											<span class="text-danger error">{{ $errors->first('employer_type') }}</span>

										@endif

									</div>

								</div> -->

								<div class="col-md-4">
									<div class="form-group">
										<label class="region">REGION <span class="danger">*</span></label>
										<select name="region" id="region" class="form-select region_select">
											<option value="">Select Region</option>
											@if($project_regions)
												@foreach ($project_regions as $region)
													<option value="{{ $region['id'] }}">{{ $region['name'] }}</option>
												@endforeach
											@endif
										</select>
										@if ($errors->has('region'))
											<span class="text-danger error">{{ $errors->first('region') }}</span>
										@endif

									</div>
									<input type="text" name="region_name" id="edit_region_name" class="form-control" placeholder="Type region name" style="display:none">

								</div>

								<div class="col-md-4">

									<div class="form-group">

										<label class="employment_type">EMPLOYMENT TYPE <span class="danger">*</span></label>

										<select name="employment_type" id="edit_employment_type" class="form-select">

											<option value="">Select Type</option>

											 @if($employment_types)

												 @foreach($employment_types as $type)

													<option value="{{ $type->id }}">{{ $type->name }}</option>

												@endforeach

											 @endif

										</select>

										@if ($errors->has('employment_type'))

											<span class="text-danger error">{{ $errors->first('employment_type') }}</span>

										@endif

									</div>

								</div>

							</div>

							<div class="row">

								<div class="col-md-4">

									<div class="form-group">

										<label class="employer_position">TITLE <span class="danger">*</span></label>

										<select name="employer_position" id="edit_employer_position" class="form-select" readonly>

											<option value="">Select Title</option>

											 @if($labour_positions)

												@foreach($labour_positions as $position)

													<option value="{{ $position->id }}">{{ $position->name }}</option>

												@endforeach

											 @endif

										</select>

										@if ($errors->has('employer_position'))

											<span class="text-danger error">{{ $errors->first('employer_position') }}</span>

										@endif

									</div>

								</div>

								<div class="col-md-4">

									<div class="form-group">

										<label class="employer_supplier">EMPLOYER <span class="danger">*</span></label>

										<select name="employer_supplier" id="edit_employer_supplier" class="form-select">

											<option value="">Select Employer</option>

											@if($suppliers)

												@foreach ($suppliers as $supplier)

													<option value="{{ $supplier['id'] }}">{{ $supplier['name'] }}</option>

												@endforeach

											@endif

										</select>



										@if ($errors->has('employer_supplier'))

											<span class="text-danger error">{{ $errors->first('employer_supplier') }}</span>

										@endif

									</div>

								</div>

								<div class="col-md-4">

									<div class="form-group">

										<label class="employer_rate">RATE <span class="danger">*</span></label>

										<input type="text" class="form-control" name="employer_rate" id="edit_employer_rate" value="{{old('employer_rate')}}" autocomplete="off" />

										@if ($errors->has('employer_rate'))

											<span class="text-danger error">{{ $errors->first('employer_rate') }}</span>

										@endif

									</div>

								</div>

							</div>

						</div>

					</div>

				</div>

				<div class="modal-footer d-flex">

					<button type="submit" class="btn btn-primary save-labour">Update</button>

					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

				</div>

			</form>

		</div>

	</div>

</div>