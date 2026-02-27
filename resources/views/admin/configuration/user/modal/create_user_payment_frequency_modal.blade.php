<div class="modal center-modal fade" id="add-user-payment-frequency-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Add Payment Frequency</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="user-payment-frequency-frm" id="user-payment-frequency-frm" name="user-payment-frequency-frm"  method="post" action="{{ route('admin.user.payment.frequency.create') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="server_error"></div>
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="name">Name <span class="danger">*</span></label>
								<input type="text" class="form-control" name="name" id="name" placeholder="Name" value="{{old('name')}}" autocomplete="no" />
								@if ($errors->has('name'))
									<span class="text-danger error">{{ $errors->first('name') }}</span>
								@endif
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer float-end">
				   <button type="submit" class="btn btn-primary">Submit</button>
				   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
				</div>
			 
		  </form>
		</div>
	</div>
</div>