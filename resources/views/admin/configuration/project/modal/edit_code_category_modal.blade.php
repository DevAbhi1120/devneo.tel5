<div class="modal center-modal fade" id="edit-code-category-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Edit Code Category</h5>
			 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="code-category-form" id="edit-code-category-form" name="edit-code-category-form"  method="post" action="{{ route('admin.project.configuration.code.category.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="category_name">Category Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="category_name" id="edit_category_name" placeholder="Category Name" value="" autocomplete="no" />
								@if ($errors->has('category_name'))
									<span class="text-danger error">{{ $errors->first('category_name') }}</span>
								@endif
							</div>
							<div class="form-group">
								<label class="code_name">Code Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="code_name" id="edit_code_name" placeholder="Code Name" value="" autocomplete="no" />
								@if ($errors->has('code_name'))
									<span class="text-danger error">{{ $errors->first('code_name') }}</span>
								@endif
							</div>
							<div class="form-group">
								<label class="assign_margin">Assign Margin (%)</label>
								<input type="text" class="form-control float"  name="assign_margin" id="edit_assign_margin" placeholder="Assign Margin" value="" autocomplete="no" max="100" />
								@if ($errors->has('assign_margin'))
									<span class="text-danger error">{{ $errors->first('assign_margin') }}</span>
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