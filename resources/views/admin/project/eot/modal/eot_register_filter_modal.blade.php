<div class="modal center-modal fade" id="eot-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">

	<div class="modal-dialog modal-lg">

	   <div class="modal-content">

		  <div class="modal-header">

			 <h5 class="modal-title text-uppercase">Filter</h5>

			 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>

		  </div>

			<div class="modal-body">

				<div id="eot_loader" class="filter_loader"></div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="eot_number" id="eot_number" class="form-control" placeholder="EOT NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="eot_description" id="eot_description" class="form-control" placeholder="DESCRIPTION" />

						</div>

					</div>

				</div>

				<div class="row">

					<div class="col-lg-5">

						<div class="form-group">

							<input type="text" name="eot_date_notified" id="eot_date_notified" class="form-control" placeholder="DATE NOTIFIED" />

						</div>

					</div>

					{{-- <div class="col-lg-2">

						<div class="form-group text-center">

							<label for="OR">----OR----</label>

						</div>

					</div> --}}

					<div class="col-lg-5">

						<div class="form-group">

							<input type="text" name="eot_date_notified_range" id="eot_date_notified_range" class="form-control" placeholder="DATE NOTIFIED RANGE" />

						</div>

					</div>

				</div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="eot_day_requested" id="eot_day_requested" class="form-control" placeholder="DAYS REQUESTED" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="eot_approved_day" id="eot_approved_day" class="form-control" placeholder="APPROVED DAYS" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

				</div>



				<div class="row">

					<div class="col-lg-6">

						<div class="form-group">

							<select name="eot_status" id="eot_status" class="form-select">

								 <option value="">STATUS</option>

								 <option value="1">PENDING APPROVAL</option>

								 <option value="2">APPROVED WITH AMENDMENT</option>

								 <option value="3">APPROVED</option>

								 <option value="4">NOT APPROVED</option>

							</select>

						</div>

					</div>

					<div class="col-lg-6">

						<div class="form-group">

							<input type="text" name="eot_variation_no" id="eot_variation_no" class="form-control" placeholder="VARIATION No." onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />

						</div>

					</div>

				</div>



			</div>

			<div class="modal-footer d-flex">

				<button type="button" class="btn btn-primary" id="filter-eot">Filter</button>

				<button type="button" class="btn btn-danger clear-eot-filter">Clear Filter</button>

				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

			</div>

		</div>

	</div>

</div>