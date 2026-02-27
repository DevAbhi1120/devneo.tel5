<div class="modal center-modal fade" id="add-user-certificate-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Add Title</h5>
			 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="user-certificate-form" id="user-certificate-form" name="user-certificate-form"  method="post" action="{{ route('admin.user.title.certificate.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="server_error"></div>
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="title">Title <span class="danger">*</span></label>
								<input type="text" class="form-control" name="title" id="certificate_title" placeholder="Title" value="{{old('title')}}" autocomplete="no" />
								@if ($errors->has('title'))
									<span class="text-danger error">{{ $errors->first('title') }}</span>
								@endif
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
				   <button type="submit" class="btn btn-primary">Submit</button>
				   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			 
		  </form>
		</div>
	</div>
</div>