<div class="modal center-modal fade" id="edit-plant-capacity-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Edit Plant Capacity</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="edit-plant-capacity-form" id="edit-plant-capacity-form" name="edit-plant-capacity-form"  method="post" action="{{ route('admin.project.configuration.plant.capacity.store') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="server_error"></div>
					<div class="row">
						<div class="col-md-6">
							<label class="capacity">Capacity <span class="danger">*</span></label>
							<input type="text" class="form-control" name="name" id="edit_plant_capacity_name" placeholder="Name" value="{{old('name')}}" autocomplete="no" />
							@if ($errors->has('name'))
								<span class="text-danger error">{{ $errors->first('name') }}</span>
							@endif
						</div>
						<div class="col-md-6">
							<label class="plant_type">Plant Type <span class="danger">*</span></label>
							<select name="plant_type" id="edit_plant_type" class="form-select">
								<option value="">Select Plant Type</option>
								@if($asset_types)
									@foreach ($asset_types as $type)
										<option value="{{ $type->id }}">{{  $type->name }}</option>
									@endforeach
								@endif
							</select>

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