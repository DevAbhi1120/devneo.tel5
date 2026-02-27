<div class="modal center-modal fade" id="invoice-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
	   <div class="modal-content">
		  <div class="modal-header">
			 <h5 class="modal-title text-uppercase">Filter</h5>
			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
			<div class="modal-body">
				<div id="invoice_loader" class="filter_loader"></div>

				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="invoice_number" id="invoice_number" class="form-control" placeholder="INVOICE NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
                    <div class="col-lg-6">
						<div class="form-group">
							<select name="invoice_status" id="invoice_status" class="form-select">
								 <option value="">STATUS</option>
								 <option value="1">PENDING APPROVAL</option>
								 <option value="2">APPROVED WITH AMENDMENT</option>
								 <option value="approved">APPROVED</option>
								 <option value="4">NOT APPROVED</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-5">
						<div class="form-group">
							<input type="text" name="invoice_date_notified" id="filter_start_date" class="form-control" placeholder="DATE NOTIFIED" />
						</div>
					</div>
					<div class="col-lg-2">
						<div class="form-group text-center">
							<label for="OR">----OR----</label>
						</div>
					</div>
					<div class="col-lg-5">
						<div class="form-group">
							<input type="text" name="invoice_range_date_notified" id="filter_end_date" class="form-control" placeholder="DATE NOTIFIED RANGE" />
						</div>
					</div>
				</div>

			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-invoice">Filter</button>
				<button type="button" class="btn btn-danger clear-invoice-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
