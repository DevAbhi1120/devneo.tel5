<div class="modal center-modal fade" id="edit-contract-type-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Edit Contract Type</h5>
			 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="contract-type-form" id="edit-contract-type-form" name="edit-contract-type-form"  method="post" action="{{ route('admin.project.configuration.store') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="edit_server_error"></div>
					<div class="row">
					<div class="col-12">
						<div class="form-group">
							<label class="contract_type_name">Contract Type Name <span class="danger">*</span></label>
							<input type="text" class="form-control" name="project[contract_type_name]" id="edit_contract_type_name" placeholder="Contract Type Name" value="{{old('contract_type_name')}}" autocomplete="no" />
							@if ($errors->has('contract_type_name'))
							<span class="text-danger error">{{ $errors->first('contract_type_name') }}</span>
							@endif
						</div>
					</div>
					</div>
				</div>
				<div class="modal-footer d-flex">
				   <button type="submit" class="btn btn-primary" data-delaction="{{ route('admin.project.configuration.delete') }}" >Update</button>
				   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
		  </form>
		</div>
	</div>
</div>