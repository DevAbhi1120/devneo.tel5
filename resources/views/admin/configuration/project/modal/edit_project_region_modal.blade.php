<div class="modal center-modal fade" id="edit-project-region-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   	<div class="modal-content">
		  	<div class="modal-header">
			 	<h5 class="modal-title">Edit Project Region</h5>
			 	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  	</div>
		  	<form class="project-region-form" id="edit-project-region-form" name="edit-project-region-form"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >
				@csrf
				<div class="modal-body">
					<div class="row" id="server_error"></div>
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="name">Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="edit-project-region-name" placeholder="Name" value="{{old('name')}}" autocomplete="no" />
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