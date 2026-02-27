<div class="modal center-modal fade" id="edit-supplier-category-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Edit Supplier Category</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="supplier-category-form" id="edit-supplier-category-form" name="edit-supplier-category-form"  method="post" action="" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="category_name text-uppercase">Category Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="category_name" id="edit_category_name" placeholder="Category Name" value="" autocomplete="no" />
								@if ($errors->has('category_name'))
									<span class="text-danger error">{{ $errors->first('category_name') }}</span>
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