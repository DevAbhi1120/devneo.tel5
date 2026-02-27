<div class="modal center-modal fade" id="plant-type-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Add Plant Type</h5>
			 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="plant-type-form" id="plant-type-form" name="plant-type-form"  method="post" action="{{ route('admin.project.configuration.plant.type.store') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="server_error"></div>
					<div class="row">
						<div class="col-12">
							<label class="name">Name <span class="danger">*</span></label>
							<input type="text" class="form-control" name="name" id="plant_type_name" placeholder="Name" value="{{old('name')}}" autocomplete="no" />
							@if ($errors->has('name'))
								<span class="text-danger error">{{ $errors->first('name') }}</span>
							@endif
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