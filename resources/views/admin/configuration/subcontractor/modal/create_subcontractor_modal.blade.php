<div class="modal center-modal fade" id="add-subcontractor-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Add Subcontractor</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="subcontractor-form" id="add-subcontractor-form" name="add-subcontractor-form"  method="post" action="{{ route('admin.subcontractor.name.configuration.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-6">
							<div class="form-group">
								<label class="name"> Subcontractor  Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="name" placeholder="Subcontractor Name" value="{{old('name')}}" autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
						<div class="col-6">
							<div class="form-group">
								<label class="representative_name">Representative Name <span class="danger">*</span></label>					
								<input type="text" class="form-control" name="representative_name" id="add_representative_name" placeholder="Representative Name" value="{{old('representative_name')}}" autocomplete="no" />

								@if ($errors->has('representative_name'))
									<span class="text-danger error">{{ $errors->first('representative_name') }}</span>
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