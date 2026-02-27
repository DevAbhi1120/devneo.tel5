<div class="modal center-modal fade" id="certificates-qualifications-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-lg">

  <div class="modal-content">

    <div class="modal-header">

    <h5 class="modal-title">Add Certificates/Qualifications</h5>

    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

    </div>

    <form class="certificates-form" id="certificates-add"  method="post" action="{{ route('profile.user.add.certificate',[$user->id]) }}" enctype="multipart/form-data" autocomplete="off" >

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
               <div id="title-error" class="error"></div>

              {{-- <input type="text" class="form-control required" name ="title" id="title" placeholder="Title" /> --}}

            </div>

          </div>

          <div class="col-md-6">

            <div class="form-group">

              <label for="title" class="form-label">Expiry</label>

              <input class="form-control" type="date" name="expiry_date" min="{{ date('Y-m-d') }}" id="expiry_date" placeholder="dd-mm-yyyy" />

              <div id="expiry_date-error" class="error"></div>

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
        <div class="row">
            <div class="col-md-12">

            <div class="form-group">

              <label for="title" class="form-label">Notes</label>

              <input class="form-control required" type="text" name ="notes" id="notes" placeholder="Notes"  />
              <div id="notes-error" class="error"></div>
            </div>

          </div>
          
        </div>

         <div class="row">

                           <div class="col-md-12">

                              <div class="form-group">

                                 <label for="is_docket">Status<span class="danger">*</span></label>

                                 <input  type="checkbox" class="form-control ps-2" name="status" id="is_docket" value="1" autocomplete="no" />

                                 <label for="is_docket" class="pe-1">Active</label>

                                 <input  type="checkbox" class="form-control" name="status" id="is_docket_2" value="0" autocomplete="no" />

                                 <label for="is_docket_2" class="pe-1">Inactive</label>

                              </div>

                           </div>

                        </div>

      </div>

      <div class="modal-footer modal-footer-uniform text-align">

        <button type="submit" class="btn btn-primary add_certificates">Submit</button>

      </div>

    </form>

  </div>

  </div>

</div>

<script>
  const today = new Date();
  today.setDate(today.getDate() + 1);
  const minDate = today.toISOString().split('T')[0];
  document.querySelector(".expiry_date").setAttribute("min", minDate);
</script>