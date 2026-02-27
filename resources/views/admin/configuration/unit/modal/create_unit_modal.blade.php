<div class="modal center-modal fade" id="add-unit-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Add Unit</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="unit-form" id="add-unit-form" name="add-unit-form"  method="post" action="{{ route('admin.unit.configuration.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-6">
							<div class="form-group">
								<label class="name"> Unit  Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="name" placeholder="Unit Name" value="{{old('name')}}" autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
						<div class="col-6">
							<div class="form-group">
								<label class="unit_type"> Unit Type <span class="danger">*</span></label>					
								<select name="unit_type" id="unit_type" class="form-select">
									<option value="">Select Unit Type</option>
									<option value="1">Material</option>
									<option value="2">Plant</option>									
								</select>
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer d-flex">
				   <button type="submit" class="btn btn-primary">Submit</button>
				   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
		  </form>
		</div>
	</div>
</div>