<div class="modal center-modal fade" id="certificates-qualifications-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
    <h5 class="modal-title">Add Certificates/Qualifications</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <form class="certificates-form" id="certificates-add"  method="POST" action="{{ route('hr.user.add.certificate') }}" enctype="multipart/form-data" autocomplete="off" >
      @csrf
    <div class="modal-body">
      <div class="server_error" id="server_error"></div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="title" class="form-label">Title<span class="danger">*</span> </label>
              @if($usercertificatetitles)
                <select name="title"  id="title" class="form-select required">
                  <option value="">Select Title</option>
                    @foreach ($usercertificatetitles as $item)
                      <option value="{{ $item->id }}">{{ $item->title }}</option>
                    @endforeach
                </select>
              @endif
              {{-- <input type="text" class="form-control required" name ="title" id="title" placeholder="Title" /> --}}
            </div>
          </div>
			{{-- <div class="col-md-6">
				<div class="form-group">
				<label for="title" class="form-label">Expiry<span class="danger">*</span> </label>
				<input class="form-control required" type="date" name ="expiry_date" id="expiry_date" placeholder="Expiry"  />
				</div>
			</div> --}}
			<div class="col-md-6">
				<div class="form-group">
					<label for="title" class="form-label">Expiry<span class="danger">*</span></label>
					{{-- <input class="form-control required" type="date" name="expiry_date" id="expiry_date" placeholder="Expiry" /> --}}
					<input class="form-control required" type="date" name="expiry_date" id="expiry_date" placeholder="Expiry" min="">
					<small id="error-message" class="text-danger" style="display:none;">Please select a date after today.</small>
				</div>
			</div>
        
			<div class="col-md-6 other_title d-none">
				<div class="form-group">
					<label for="title" class="form-label">Other Title<span class="danger">*</span> </label>
					<input class="form-control required" type="text" name ="other_title" id="other_title" placeholder="Other Title"  />
				</div>
			</div>
        </div>
        <div class="row">
          <div class="form-group">
            <input type="file" class="form-control dropify required"  name ="attachment" id="attachment"  />
          </div>
          <label id="attachment-error" class="error" for="attachment"></label>
          <div id="attachment_file_error"></div>
        </div>
      </div>
      <div class="modal-footer modal-footer-uniform text-align">
        <button type="submit" class="btn btn-primary add_certificates">Submit</button>
      </div>
    </form>
  </div>
  </div>
</div>
