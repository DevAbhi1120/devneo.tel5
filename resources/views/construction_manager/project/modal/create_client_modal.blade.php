<div class="modal center-modal fade" id="add-client-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

	<div class="modal-dialog modal-xl modal-dialog-scrollable">

		<div class="modal-content">

		<div class="modal-header">

			<h5 class="modal-title">Add Client</h5>

			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

		</div>

			<form class="client-form" id="client-add" name="client-add"  method="post" action="{{ route('construction.manager.project.client.store') }}" enctype="multipart/form-data" autocomplete="off" >

				@csrf

					<div class="modal-body">

						<div class="row" id="server_error"></div>

						<div class="row">

							<div class="col-9">

							<div class="row">

								<div class="col-md-4">

									<div class="form-group">

										<label class="client_name">Client Name <span class="danger">*</span></label>

										<input type="text" class="form-control" name="client_name" id="client_name" placeholder="Client Name" value="{{old('client_name')}}" autocomplete="no" />

										@if ($errors->has('client_name'))

										<span class="text-danger error">{{ $errors->first('client_name') }}</span>

										@endif

									</div>

								</div>

								<div class="col-md-4">

									<div class="form-group">

										<label class="client_abn">ABN <span class="danger">*</span></label>

										<input type="text" class="form-control" name="client_abn" id="client_abn" placeholder="ABN" value="{{old('client_abn')}}" autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

										@if ($errors->has('client_abn'))

										<span class="text-danger error">{{ $errors->first('client_abn') }}</span>

										@endif

									</div>

								</div>

								<div class="col-md-4">

									<div class="form-group m-0">

										<label class="client_phone">Phone <span class="danger">*</span></label>

									</div>

									<div class="input-group">

										<span class="input-group-text"><i class="fa-solid fa-0"></i></span>

										<input type="text" class="form-control" name="client_phone" id="client_phone" value="{{old('client_phone')}}"  placeholder="Phone" autocomplete="no" onkeypress="return event.charCode >= 8 && event.charCode <= 57" />

									</div>

									@if ($errors->has('client_phone'))

										<span class="text-danger error">{{ $errors->first('client_phone') }}</span>

									@endif

								</div>

							</div>

							<div class="row">

								<div class="col-md-4">

									<div class="form-group">

										<label class="client_representative">Representative <span class="danger">*</span></label>

										<input type="text" class="form-control" name="client_representative" id="client_representative" value="{{old('client_representative')}}" placeholder="Representative" autocomplete="no" />

										@if ($errors->has('client_representative'))

										<span class="text-danger error">{{ $errors->first('client_representative') }}</span>

										@endif

									</div>

								</div>

								<div class="col-md-4">

									<div class="form-group">

										<label class="client_rep_email">Rep Email <span class="danger">*</span></label>

										<input type="email" class="form-control" name="client_rep_email" id="client_rep_email"  value="{{old('client_rep_email')}}"  placeholder="Rep Email" autocomplete="no" />

										@if ($errors->has('client_rep_email'))

										<span class="text-danger error">{{ $errors->first('client_rep_email') }}</span>

										@endif

									</div>

								</div>
								

							</div>

							<div class="row">
								

								<div class="col-md-12">

									<div class="form-group">

									<label class="client_address">Address <span class="danger">*</span></label>

									<textarea name="client_address" class="form-control" rows="2" id="client_address" placeholder="Type Address">{{old('client_address')}}</textarea>

									@if ($errors->has('client_address'))

										<span class="text-danger error">{{ $errors->first('client_address') }}</span>

									@endif

									</div>

								</div>

							</div>

							

							<div class="row">

								<div class="col-md-12">

									<div class="form-group">

										<label class="internal_note">Internal Notes</label>

										<textarea name="internal_note" class="form-control textarea" rows="7" id="internal_note" placeholder="Type Note">{{old('internal_note') ?? ''}}</textarea>

										@if ($errors->has('internal_note'))

										<span class="text-danger error">{{ $errors->first('internal_note') }}</span>

										@endif

									</div>

								</div>

							</div>

							</div>

							<div class="col-3 client_logo">

							<div class="form-group">

								<label for="client_logo" class="mb-2">Logo</label>

								<input type="file" name="client_logo"  id="client_logo" class="form-control" value="" />

								<label id="client_logo-error" class="error" for="client_logo"></label>

							</div>

							@if ($errors->has('client_logo'))

							<span class="text-danger error">{{ $errors->first('client_logo') }}</span>

							@endif

							</div>

						</div>

					</div>

					<div class="modal-footer">

						<button type="submit" class="btn btn-primary save-client">Submit</button>

						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

					</div>

			</form>

		</div>

	</div>

</div>