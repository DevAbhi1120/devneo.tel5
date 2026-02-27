<div class="modal center-modal fade" id="edit-unit-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Edit Unit</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="unit-form" id="edit-unit-form" name="edit-unit-form"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-6">
							<div class="form-group">
								<label class="name text-uppercase">Unit  Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="edit_name" placeholder="Unit Name" value="" autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>							
						</div>
						<div class="col-6">
							<div class="form-group">
								<label class="unit_type"> Unit Type <span class="danger">*</span></label>					
								<select name="unit_type" id="edit_unit_type" class="form-select">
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
				   <button type="submit" class="btn btn-primary">Update</button>
				   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
		  </form>
		</div>
	</div>
</div>