<div class="modal center-modal fade" id="edit_product_configuration" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Edit Product</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="product-form" id="add-product-forms" name="add-product-form"  method="post" action="{{ route('admin.product.configuration.update') }}"  autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row">
                        <input type="hidden" id="edit_product_id" name="edit_product_id">
						<div class="col-12">
							<div class="form-group">
								<label class="name">Product Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="product_name" id="product_name" placeholder="Category Name" value="{{old('name')}}" autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
                        <div class="col-12">
							<div class="form-group">

								<label class="name">Category<span class="danger">*</span></label>
                                <select name="product_category" class="form-control" id="edit_product_category">
                                    <option value="">Please Select Category</option>
                                    @if($productCategories)
                                        @foreach ($productCategories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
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
