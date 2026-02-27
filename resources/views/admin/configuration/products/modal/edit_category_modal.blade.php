<div class="modal center-modal fade" id="edit_category_modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Add Category</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="category-form" id="add-category-forms" name="add-category-form"  method="post" action="{{ route('admin.product.category.update') }}"  autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
                            <input type="hidden" id="category_id" name="category_id">
							<div class="form-group">
								<label class="name"> Category Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="category_name" id="category_name" placeholder="Category Name" value="{{old('name')}}" required autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('category_name') }}</span>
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
