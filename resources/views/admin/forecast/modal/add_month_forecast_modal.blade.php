<div class="modal center-modal fade" id="certificates-qualifications-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
      <h5 class="modal-title">Add Montly Revenue Forecast</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="certificates-form" id="add-month-revenue"  method="POST" action="" enctype="multipart/form-data" autocomplete="off" >
        @csrf
      <div class="modal-body">
        <div class="server_error" id="server_error"></div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="title" class="form-label">Month<span class="danger">*</span> </label>
                        <select name="title"  id="month" class="form-select required">
                            <option value="">Select Title</option>
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="title" class="form-label">Claim<span class="danger">*</span> </label>
                        <input class="form-control required" type="text" name ="claim" id="claim" placeholder="Claim"  />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="title" class="form-label">Value<span class="danger">*</span> </label>
                        <input class="form-control required" type="text" name ="selected_val" id="selected_val" placeholder="value"  />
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
