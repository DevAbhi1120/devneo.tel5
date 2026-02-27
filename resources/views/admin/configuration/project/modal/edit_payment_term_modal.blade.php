<div class="modal center-modal fade" id="edit-payment-term-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title">Edit Payment Term</h5>
			 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  <form class="payment-term-form" id="edit-payment-term-form" name="edit-payment-term-form"  method="post" action="{{ route('admin.project.configuration.store') }}" enctype="multipart/form-data" autocomplete="off" >
			 @csrf
				<div class="modal-body">
					<div class="row" id="edit_server_error"></div>
					<div class="row">
						<div class="col-12">
							<div class="form-group">
								<label class="payment_term_day">Day <span class="danger">*</span></label>
								<input type="text" class="form-control"  name="project[payment_term_day]" id="edit_payment_term_day" onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="Payment Term Day" value="{{old('payment_term_day')}}" autocomplete="no" />
								@if ($errors->has('payment_term_day'))
									<span class="text-danger error">{{ $errors->first('payment_term_day') }}</span>
								@endif
							</div>
							<div class="form-group">
								<input type="checkbox" id="md_checkbox_3" name="project[payment_eom]" value="1"  />
								<label for="md_checkbox_3"  class="form-label">EOM </label> 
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