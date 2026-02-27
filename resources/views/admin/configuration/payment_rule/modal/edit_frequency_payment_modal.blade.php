<div class="modal center-modal fade" id="edit-frequency-payment-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Edit Asset Type</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="frequency-payment-form" id="edit-frequency-payment-form" name="edit-frequency-payment-form"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="name text-uppercase">Frequency Payment Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="edit_name" placeholder="Type Name" value="" autocomplete="no" />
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