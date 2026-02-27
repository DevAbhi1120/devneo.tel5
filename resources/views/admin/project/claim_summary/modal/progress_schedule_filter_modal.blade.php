<div class="modal center-modal fade" id="progress-schedule-filter-modal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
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
							<input type="text" name="item_number" id="item_number" class="form-control" placeholder="ITEM NUMBER" onkeypress="return event.charCode >= 8 && event.charCode <= 57"  />
						</div>
					</div>
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="schedule_description" id="schedule_description" class="form-control" placeholder="DESCRIPTION" />
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="unit" id="unit" class="form-control" placeholder="UNIT" />
						</div>
					</div>
					{{-- <div class="col-lg-6">
						<div class="form-group">
							<input type="text" name="code" id="code" class="form-control" placeholder="CODE" />
						</div>
					</div> --}}
				</div>

			</div>
			<div class="modal-footer d-flex">
				<button type="button" class="btn btn-primary" id="filter-progress-schedule">Filter</button>
				<button type="button" class="btn btn-danger" id="clear-claim-progress-filter">Clear Filter</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
