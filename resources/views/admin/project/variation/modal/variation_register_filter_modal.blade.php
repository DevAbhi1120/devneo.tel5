<div class="modal center-modal fade" id="variation-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

	<div class="modal-dialog modal-lg">

	   <div class="modal-content">

		  <div class="modal-header">

			 <h5 class="modal-title text-uppercase">Filter</h5>

			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

		  </div>

			<div class="modal-body">

				<div id="variation_loader" class="filter_loader"></div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="variation_number" id="variation_number" class="form-control" placeholder="VARIATION NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="variation_description" id="variation_description" class="form-control" placeholder="DESCRIPTION" />

						</div>

					</div>

				</div>

				<div class="row">

					<div class="col-lg-5">

						<div class="form-group">

							<input type="text" name="variation_date_notified" id="variation_date_notified" class="form-control" placeholder="DATE NOTIFIED" />

						</div>

					</div>

					<div class="col-lg-2">

						<div class="form-group text-center">

							<label for="OR">----OR----</label>

						</div>

					</div>

					<div class="col-lg-5">

						<div class="form-group">

							<input type="text" name="variation_range_date_notified" id="variation_range_date_notified" class="form-control" placeholder="DATE NOTIFIED RANGE" />

						</div>

					</div>

				</div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="variation_submitted_value" id="variation_submitted_value" class="form-control" placeholder="SUBMITTED VALUE" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

				</div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<select name="variation_status" id="variation_status" class="form-select">

								 <option value="">STATUS</option>

								 <option value="1">PENDING</option>

								 <option value="2">APPROVED</option>

								 {{-- <option value="3">PART-PAID</option> --}}

							</select>

						</div>

					</div>

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="variation_eot_no" id="variation_eot_no" class="form-control" placeholder="EOT NO." onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

				</div>



			</div>

			<div class="modal-footer d-flex">

				<button type="button" class="btn btn-primary" id="filter-variation">Filter</button>

				<button type="button" class="btn btn-danger clear-variation-filter">Clear Filter</button>

				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

			</div>

		</div>

	</div>

</div>