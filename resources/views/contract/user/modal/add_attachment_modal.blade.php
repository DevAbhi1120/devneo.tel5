<div class="modal center-modal fade" id="add-attachment-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

  <div class="modal-dialog modal-lg">

  <div class="modal-content">

    <div class="modal-header">

    <h5 class="modal-title">Add More Attachments</h5>

    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

    </div>

    <form class="attachments-form" id="attachments-add"  method="post" action="{{ route('contract.user.store.attachment') }}" enctype="multipart/form-data" autocomplete="off" >

      @csrf

      <div class="modal-body">

        <div class="row">

           <div class="col-md-12">

              <input type="file" class="form-control dropify required"  name ="attachment[]" id="attachment" multiple="multiple"  />

           </div>

           <label id="attachment[]-error" class="error" for="attachment[]"></label>

        </div>

      </div>

      <div class="modal-footer modal-footer-uniform text-align">

        <input type="hidden" name="cid" id="cid" value="" />

        <button type="submit" class="btn btn-primary add_attachments">Upload</button>

      </div>

    </form>

  </div>

  </div>

</div>