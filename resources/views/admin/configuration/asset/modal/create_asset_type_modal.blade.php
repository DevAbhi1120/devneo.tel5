<div class="modal center-modal fade" id="add-asset-type-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Add Asset Type</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="asset-type-form" id="add-asset-type-form" name="add-asset-type-form"  method="post" action="{{ route('admin.asset.type.configuration.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="name">Type Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="name" placeholder="Type Name" value="{{old('name')}}" autocomplete="no" />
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